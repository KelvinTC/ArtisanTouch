<?php

namespace App\Http\Controllers;

use App\filters\UserFilter;
use App\Jobs\WelcomeUser;
use App\Models\Role;
use App\Models\User;
use App\Models\Order;
use App\Models\Message;
use App\Models\PortfolioItem;
use App\Models\Project;
use App\Models\Review;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\JsonResponse;

class UserController extends Controller
{
    /**
     * @param UserFilter $filter
     * @return JsonResponse
     */
    public function index(UserFilter $filter)
    {
        $list = User::filter($filter, [
        ])->paginate(
            request()->get('size')
                ? request()->get('size')
                : 30
        );

        return api()
            ->data('list' , $list)
            ->build();
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required'],
            'phone' => ['required'],
            'last_name' => ['required'],
            'email' => ['required', 'unique:users,email'],
            'password' => ['required'],
            'role' => ['required', 'in:artisan,client,admin'],
        ]);

        /** @var User $model */
        $model = User::query()->create([
            'name' => $request->get('name'),
            'phone' => $request->get('phone'),
            'last_name' => $request->get('last_name'),
            'email' => $request->get('email'),
            'two_factor' => $request->get('two_factor'),
            'password' => Hash::make($request->get('password')),
            'password_reset' => now(),
            'role' => $request->get('role'),
        ]);

        $model->roles()->sync($request->get('roles'));

        dispatch(new WelcomeUser($model , $request->get('password')));

        return api()->data('model', $model)->build('User was created successfully');

    }

    public function update(Request $request , User $model)
    {

        $request->validate([
            'name' => ['required'],
            'phone' => ['required'],
            'last_name' => ['required'],
            'email' => ['required',  'unique:users,email,'.$model->id],
        ]);

        $model->update([
            'name' => $request->get('name'),
            'phone' => $request->get('phone'),
            'last_name' => $request->get('last_name'),
            'email' => $request->get('email'),
            'two_factor' => $request->get('two_factor'),
        ]);


        $model->roles()->sync($request->get('roles'));

        return api()->data('model', $model)->build('User was updated successfully');

    }


    public function view(User $model)
    {
        $model->load(['roles']);
        return api()->data('model' , $model)->build();
    }

    public function activate(User $model)
    {
        $model->update([
            'status' =>  true
        ]);

        return api()->data('model' , $model)->build("User was successfully activated");
    }


    public function deactivate(User $model)
    {
        $model->update([
            'status' =>  false
        ]);

        return api()->data('model' , $model)->build("User was successfully de-activated");
    }

    public function reset(User $model)
    {
        $phrase = Str::random(8);
        $password = Hash::make($phrase);

        $model->update([
            'password_reset' => now(),
            'password' => $password
        ]);

        dispatch(new WelcomeUser($model , $phrase));
        return api()->data('model' , $model)->build("User reset was successful");
    }

    public function profile()
    {
        /** @var User $model */
        $model = auth()->user();
        $model->load(['roles']);
        return api()->data('model' , $model)->build();
    }

    public function profileUpdate(Request $request)
    {
        /** @var User $model */
        $model = auth()->user();

        $request->validate([
            'name' => ['required'],
            'phone' => ['required'],
            'last_name' => ['required'],
            'email' => ['required',  'unique:users,email,'.$model->id],


        ]);

        $model->update([
            'name' => $request->get('name'),
            'phone' => $request->get('phone'),
            'last_name' => $request->get('last_name'),
            'email' => $request->get('email'),
            'two_factor' => $request->get('two_factor'),
        ]);

        return api()->data('model' , $model)->build("Profile was successfully updated");

    }

    /**
     * Get dashboard statistics based on user role
     */
    public function dashboardStats(Request $request)
    {
        /** @var User $user */
        $user = auth()->user();
        $role = $request->get('role', $user->role);
        
        // Verify user can access requested role stats
        if ($user->role !== 'admin' && $role !== $user->role) {
            return api()->build('Unauthorized to access this data', 403);
        }

        $stats = [];

        switch ($role) {
            case 'admin':
                $stats = [
                    'totalUsers' => User::count(),
                    'artisans' => User::where('role', 'artisan')->count(),
                    'clients' => User::where('role', 'client')->count(),
                    'revenue' => $this->calculateTotalRevenue(),
                    'completedOrders' => Order::where('status', 'completed')->count(),
                    'pendingApprovals' => User::where('role', 'artisan')
                        ->whereDoesntHave('artisanProfile')
                        ->count(),
                ];
                break;

            case 'artisan':
                // Get real counts from database with detailed logging
                $activeOrders = Order::where('artisan_id', $user->id)
                    ->whereIn('status', ['pending', 'confirmed', 'paid'])
                    ->count();
                    
                $unreadMessages = Message::where('receiver_id', $user->id)
                    ->where('is_read', false)
                    ->count();
                    
                $portfolioViews = $this->getPortfolioViews($user->id);
                $totalEarnings = $this->calculateUserEarnings($user->id);
                $rating = $this->getArtisanRating($user->id);
                
                $totalReviews = Review::where('artisan_id', $user->id)->count();
                $completedOrders = Order::where('artisan_id', $user->id)
                    ->where('status', 'completed')
                    ->count();
                $completionRate = $this->getCompletionRate($user->id);
                
                // Log the calculated values for debugging
                \Log::info('Artisan Dashboard Stats', [
                    'user_id' => $user->id,
                    'activeOrders' => $activeOrders,
                    'unreadMessages' => $unreadMessages,
                    'portfolioViews' => $portfolioViews,
                    'totalEarnings' => $totalEarnings,
                    'rating' => $rating,
                    'totalReviews' => $totalReviews,
                    'completedOrders' => $completedOrders,
                    'completionRate' => $completionRate
                ]);

                $stats = [
                    'activeOrders' => $activeOrders,
                    'messages' => $unreadMessages,
                    'portfolioViews' => $portfolioViews,
                    'earnings' => $totalEarnings,
                    'rating' => $rating,
                    'totalReviews' => $totalReviews,
                    'completedOrders' => $completedOrders,
                    'completedOrdersPercent' => $completionRate,
                    // Additional useful stats for dashboard
                    'totalOrders' => Order::where('artisan_id', $user->id)->count(),
                    'pendingOrders' => Order::where('artisan_id', $user->id)->where('status', 'pending')->count(),
                    'portfolioItems' => PortfolioItem::where('artisan_id', $user->id)->count(),
                ];
                break;

            case 'client':
                $stats = [
                    'activeProjects' => Order::where('client_id', $user->id)
                        ->whereIn('status', ['pending', 'confirmed', 'paid'])
                        ->count(),
                    'savedArtisans' => $this->getSavedArtisansCount($user->id),
                    'messages' => Message::where('receiver_id', $user->id)
                        ->where('is_read', false)
                        ->count(),
                    'totalSpent' => $this->calculateUserSpending($user->id),
                    'completedProjects' => Order::where('client_id', $user->id)
                        ->where('status', 'completed')
                        ->count(),
                    'satisfactionRate' => $this->getClientSatisfactionRate($user->id),
                    'pendingReviews' => Order::where('client_id', $user->id)
                        ->where('status', 'completed')
                        ->whereDoesntHave('reviews')
                        ->count(),
                ];
                break;

            default:
                return api()->build('Invalid role specified', 400);
        }

        return api()->data('stats', $stats)->build();
    }

    private function calculateTotalRevenue()
    {
        // Calculate total platform revenue from completed orders
        return Order::where('status', 'completed')->sum('price');
    }

    private function getPortfolioViews($userId)
    {
        // Get total portfolio views for artisan
        return PortfolioItem::where('artisan_id', $userId)->sum('views');
    }

    private function calculateUserEarnings($userId)
    {
        // Calculate artisan earnings from all completed orders (total lifetime earnings)
        return (float) Order::where('artisan_id', $userId)
            ->where('status', 'completed')
            ->sum('price');
    }

    private function getSavedArtisansCount($userId)
    {
        // For now, return 0 since we don't have a favorites table yet
        // This would require a favorites/saved_artisans table
        return 0;
    }

    private function calculateUserSpending($userId)
    {
        // Calculate total client spending on completed orders
        return Order::where('client_id', $userId)
            ->where('status', 'completed')
            ->sum('price');
    }

    private function getArtisanRating($userId)
    {
        // Get average rating for artisan
        $avgRating = Review::where('artisan_id', $userId)->avg('rating');
        return $avgRating ? round($avgRating, 1) : 0;
    }

    private function getCompletionRate($userId)
    {
        // Calculate completion rate percentage for artisan
        $totalOrders = Order::where('artisan_id', $userId)->count();
        if ($totalOrders == 0) return 0;
        
        $completedOrders = Order::where('artisan_id', $userId)
            ->where('status', 'completed')
            ->count();
            
        return round(($completedOrders / $totalOrders) * 100);
    }

    private function getClientSatisfactionRate($userId)
    {
        // Calculate client satisfaction based on reviews they've given
        $avgRating = Review::where('reviewer_id', $userId)->avg('rating');
        return $avgRating ? round($avgRating * 20) : 95; // Convert 5-star to percentage
    }

}
