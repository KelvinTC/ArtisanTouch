<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Message;
use App\Models\PortfolioItem;
use App\Models\ArtisanProfile;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ArtisanController extends Controller
{
    /**
     * Get artisan's portfolio items
     */
    public function getPortfolioItems(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role !== 'artisan') {
            return api()->fail()->build('Unauthorized access', 403);
        }

        $portfolioItems = PortfolioItem::where('artisan_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return api()->data('portfolio', $portfolioItems)->build();
    }

    /**
     * Create new portfolio item
     */
    public function createPortfolioItem(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role !== 'artisan') {
            return api()->fail()->build('Unauthorized access', 403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'media_url' => 'required|url',
            'type' => 'required|in:image,video'
        ]);

        $portfolioItem = PortfolioItem::create([
            'artisan_id' => $user->id,
            'title' => $request->title,
            'description' => $request->description,
            'media_url' => $request->media_url,
            'type' => $request->type,
            'views' => 0
        ]);

        return api()->data('item', $portfolioItem)->build('Portfolio item created successfully');
    }

    /**
     * Update portfolio item
     */
    public function updatePortfolioItem(Request $request, $id)
    {
        $user = auth()->user();
        
        $portfolioItem = PortfolioItem::where('id', $id)
            ->where('artisan_id', $user->id)
            ->first();

        if (!$portfolioItem) {
            return api()->fail()->build('Portfolio item not found', 404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'media_url' => 'required|url',
            'type' => 'required|in:image,video'
        ]);

        $portfolioItem->update([
            'title' => $request->title,
            'description' => $request->description,
            'media_url' => $request->media_url,
            'type' => $request->type
        ]);

        return api()->data('item', $portfolioItem)->build('Portfolio item updated successfully');
    }

    /**
     * Delete portfolio item
     */
    public function deletePortfolioItem($id)
    {
        $user = auth()->user();
        
        $portfolioItem = PortfolioItem::where('id', $id)
            ->where('artisan_id', $user->id)
            ->first();

        if (!$portfolioItem) {
            return api()->fail()->build('Portfolio item not found', 404);
        }

        $portfolioItem->delete();

        return api()->build('Portfolio item deleted successfully');
    }

    /**
     * Get artisan's orders
     */
    public function getOrders(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role !== 'artisan') {
            return api()->fail()->build('Unauthorized access', 403);
        }

        $query = Order::where('artisan_id', $user->id)
            ->with(['client:id,name,email,phone', 'project:id,title,description,budget']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        return api()->data('orders', $orders)->build();
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $user = auth()->user();
        
        $order = Order::where('id', $id)
            ->where('artisan_id', $user->id)
            ->first();

        if (!$order) {
            return api()->fail()->build('Order not found', 404);
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,paid,completed'
        ]);

        $order->update(['status' => $request->status]);

        return api()->data('order', $order->load(['client', 'project']))
            ->build('Order status updated successfully');
    }

    /**
     * Get conversations for artisan
     */
    public function getConversations(Request $request)
    {
        $user = auth()->user();
        
        // Get unique conversations by finding messages where user is sender or receiver
        $messages = Message::where(function ($query) use ($user) {
            $query->where('sender_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
        })
        ->with(['sender:id,name,email', 'receiver:id,name,email'])
        ->orderBy('created_at', 'desc')
        ->get();

        $conversationUsers = [];
        
        foreach ($messages as $message) {
            $otherUserId = $message->sender_id === $user->id 
                ? $message->receiver_id 
                : $message->sender_id;
                
            if (!isset($conversationUsers[$otherUserId])) {
                $otherUser = $message->sender_id === $user->id 
                    ? $message->receiver 
                    : $message->sender;
                    
                $unreadCount = Message::where('sender_id', $otherUserId)
                    ->where('receiver_id', $user->id)
                    ->where('is_read', false)
                    ->count();

                $conversationUsers[$otherUserId] = [
                    'id' => $otherUserId,
                    'other_user' => $otherUser,
                    'last_message' => $message,
                    'unread_count' => $unreadCount
                ];
            }
        }

        return api()->data('conversations', array_values($conversationUsers))->build();
    }

    /**
     * Get messages for a conversation
     */
    public function getMessages(Request $request, $conversationId)
    {
        $user = auth()->user();
        
        // For simplicity, conversationId is the other user's ID
        $messages = Message::where(function ($query) use ($user, $conversationId) {
            $query->where('sender_id', $user->id)
                  ->where('receiver_id', $conversationId);
        })
        ->orWhere(function ($query) use ($user, $conversationId) {
            $query->where('sender_id', $conversationId)
                  ->where('receiver_id', $user->id);
        })
        ->orderBy('created_at', 'asc')
        ->get();

        return api()->data('messages', $messages)->build();
    }

    /**
     * Send a message
     */
    public function sendMessage(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string|max:1000'
        ]);

        $message = Message::create([
            'sender_id' => $user->id,
            'receiver_id' => $request->receiver_id,
            'content' => $request->content,
            'is_read' => false
        ]);

        return api()->data('message', $message)->build('Message sent successfully');
    }

    /**
     * Mark conversation as read
     */
    public function markConversationAsRead(Request $request, $conversationId)
    {
        $user = auth()->user();
        
        Message::where('sender_id', $conversationId)
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return api()->build('Messages marked as read');
    }

    /**
     * Get analytics data for artisan
     */
    public function getAnalytics(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role !== 'artisan') {
            return api()->fail()->build('Unauthorized access', 403);
        }

        $period = $request->get('period', 30);
        $startDate = now()->subDays($period);
        
        // Calculate total earnings
        $totalEarnings = Order::where('artisan_id', $user->id)
            ->where('status', 'completed')
            ->where('created_at', '>=', $startDate)
            ->sum('price');
            
        // Previous period earnings for comparison
        $previousStartDate = now()->subDays($period * 2);
        $previousEarnings = Order::where('artisan_id', $user->id)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$previousStartDate, $startDate])
            ->sum('price');
            
        $earningsChange = $previousEarnings > 0 
            ? (($totalEarnings - $previousEarnings) / $previousEarnings) * 100 
            : 0;

        // Order statistics
        $totalOrders = Order::where('artisan_id', $user->id)
            ->where('created_at', '>=', $startDate)
            ->count();
            
        $completedOrders = Order::where('artisan_id', $user->id)
            ->where('status', 'completed')
            ->where('created_at', '>=', $startDate)
            ->count();
            
        $pendingOrders = Order::where('artisan_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('created_at', '>=', $startDate)
            ->count();

        // Portfolio views - get total current views (views are cumulative)
        $portfolioViews = PortfolioItem::where('artisan_id', $user->id)
            ->sum('views');
            
        // For trend comparison, get portfolio items created in previous period
        // This gives us an estimate of growth in portfolio visibility
        $currentPeriodItems = PortfolioItem::where('artisan_id', $user->id)
            ->where('created_at', '>=', $startDate)
            ->count();
            
        $previousPeriodItems = PortfolioItem::where('artisan_id', $user->id)
            ->whereBetween('created_at', [$previousStartDate, $startDate])
            ->count();
            
        // Estimate previous views based on item creation (rough approximation)
        $totalItems = PortfolioItem::where('artisan_id', $user->id)->count();
        $previousViews = $totalItems > 0 ? ($portfolioViews * $previousPeriodItems / max($totalItems, 1)) : 0;
            
        $viewsChange = $previousViews > 0 
            ? (($portfolioViews - $previousViews) / $previousViews) * 100 
            : 0;

        // Average rating (assuming Review model exists)
        $averageRating = 0;
        if (class_exists('App\Models\Review')) {
            $averageRating = \App\Models\Review::where('artisan_id', $user->id)
                ->where('created_at', '>=', $startDate)
                ->avg('rating') ?: 0;
        }

        // Recent activity
        $recentActivity = [];
        
        // Get recent orders
        $recentOrders = Order::where('artisan_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function($order) {
                return [
                    'id' => $order->id,
                    'type' => 'order',
                    'description' => "New order #{$order->id} received",
                    'created_at' => $order->created_at
                ];
            });
            
        // Get recent messages
        $recentMessages = Message::where('receiver_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get()
            ->map(function($message) {
                return [
                    'id' => $message->id,
                    'type' => 'message',
                    'description' => "New message received",
                    'created_at' => $message->created_at
                ];
            });

        $recentActivity = $recentOrders->concat($recentMessages)
            ->sortByDesc('created_at')
            ->take(8)
            ->values()
            ->all();

        // Earnings data for chart (simplified)
        $earningsData = [];
        for ($i = $period - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dayEarnings = Order::where('artisan_id', $user->id)
                ->where('status', 'completed')
                ->whereDate('created_at', $date)
                ->sum('price');
                
            $earningsData[] = [
                'date' => $date->format('Y-m-d'),
                'value' => (float) $dayEarnings
            ];
        }

        // Log detailed analytics data for debugging
        \Log::info('Analytics Dashboard Data', [
            'user_id' => $user->id,
            'period' => $period,
            'start_date' => $startDate->toDateString(),
            'total_earnings' => $totalEarnings,
            'previous_earnings' => $previousEarnings,
            'earnings_change' => $earningsChange,
            'total_orders' => $totalOrders,
            'completed_orders' => $completedOrders,
            'pending_orders' => $pendingOrders,
            'portfolio_views' => $portfolioViews,
            'views_change' => $viewsChange,
            'average_rating' => $averageRating,
        ]);

        $analytics = [
            'totalEarnings' => (float) $totalEarnings,
            'earningsChange' => round($earningsChange, 1),
            'totalOrders' => $totalOrders,
            'completedOrders' => $completedOrders,
            'pendingOrders' => $pendingOrders,
            'portfolioViews' => (int) $portfolioViews,
            'viewsChange' => round($viewsChange, 1),
            'averageRating' => round($averageRating, 2),
            'recentActivity' => $recentActivity,
            'earningsData' => $earningsData,
            // Additional debug info
            'period_days' => $period,
            'date_range' => [
                'start' => $startDate->toDateString(),
                'end' => now()->toDateString()
            ]
        ];

        return api()->data('analytics', $analytics)->build();
    }

    /**
     * PUBLIC PORTFOLIO VIEWING METHODS
     * These methods allow public access to view artisan profiles and portfolios
     * and track view counts for real analytics
     */

    /**
     * Get list of public artisans for discovery
     */
    public function getPublicArtisans(Request $request)
    {
        try {
            \Log::info('getPublicArtisans called', ['params' => $request->all()]);
            
            $search = $request->get('search');
            $skills = $request->get('skills');
            $perPage = $request->get('per_page', 12);

            // Start with simple query first
            $query = User::where('role', 'artisan');
            
            \Log::info('Base query created, checking artisan count', [
                'artisan_count' => User::where('role', 'artisan')->count()
            ]);

            // Only add relationships if artisans exist
            $artisanCount = $query->count();
            if ($artisanCount > 0) {
                $query = $query->with(['artisanProfile', 'portfolioItems'])
                    ->withCount('portfolioItems');
                
                // Only show artisans with portfolio items if they exist
                $portfolioCount = PortfolioItem::count();
                \Log::info('Portfolio items count', ['count' => $portfolioCount]);
                
                if ($portfolioCount > 0) {
                    $query = $query->whereHas('portfolioItems');
                }
            }

            // Search by name or skills
            if ($search && $artisanCount > 0) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%");
                    
                    // Only add profile search if profiles exist
                    if (ArtisanProfile::count() > 0) {
                        $q->orWhereHas('artisanProfile', function ($ap) use ($search) {
                            $ap->where('skills', 'like', "%{$search}%");
                        });
                    }
                });
            }

            // Filter by specific skills
            if ($skills && $artisanCount > 0 && ArtisanProfile::count() > 0) {
                $skillsArray = is_array($skills) ? $skills : explode(',', $skills);
                $query->whereHas('artisanProfile', function ($ap) use ($skillsArray) {
                    foreach ($skillsArray as $skill) {
                        $ap->where('skills', 'like', "%{$skill}%");
                    }
                });
            }

            $artisans = $query->paginate($perPage);
            \Log::info('Query executed', ['results_count' => $artisans->count()]);

            // Add calculated fields only if we have results
            if ($artisans->count() > 0) {
                $artisans->getCollection()->transform(function ($artisan) {
                    $artisan->total_portfolio_views = $artisan->portfolioItems ? $artisan->portfolioItems->sum('views') : 0;
                    $artisan->average_rating = Review::where('artisan_id', $artisan->id)->avg('rating') ?: 0;
                    $artisan->total_reviews = Review::where('artisan_id', $artisan->id)->count();
                    $artisan->completed_orders = Order::where('artisan_id', $artisan->id)
                        ->where('status', 'completed')->count();
                    
                    // Don't expose sensitive information
                    unset($artisan->email_verified_at);
                    unset($artisan->two_factor);
                    unset($artisan->password_expiry_days);
                    
                    return $artisan;
                });
            }

            \Log::info('Public artisans discovery completed', [
                'search' => $search,
                'skills' => $skills,
                'results_count' => $artisans->count(),
                'total_artisans' => $artisanCount
            ]);

            return api()->data('artisans', $artisans)->build();
            
        } catch (\Exception $e) {
            \Log::error('getPublicArtisans error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return api()->fail()->build('Failed to load artisans: ' . $e->getMessage(), 500);
        }
    }

    /**
     * View artisan profile (increments profile views if ArtisanProfile has views field)
     */
    public function viewArtisanProfile(Request $request, $id)
    {
        $artisan = User::where('role', 'artisan')
            ->with(['artisanProfile', 'portfolioItems'])
            ->findOrFail($id);

        // Calculate stats for public viewing
        $stats = [
            'total_portfolio_items' => $artisan->portfolioItems->count(),
            'total_portfolio_views' => $artisan->portfolioItems->sum('views'),
            'average_rating' => Review::where('artisan_id', $artisan->id)->avg('rating') ?: 0,
            'total_reviews' => Review::where('artisan_id', $artisan->id)->count(),
            'completed_orders' => Order::where('artisan_id', $artisan->id)
                ->where('status', 'completed')->count(),
            'years_experience' => $artisan->artisanProfile->years_experience ?? 0,
        ];

        // Track profile view (if profile has views field)
        if ($artisan->artisanProfile && Schema::hasColumn('artisan_profiles', 'views')) {
            $artisan->artisanProfile->increment('views');
            \Log::info('Artisan profile view tracked', [
                'artisan_id' => $artisan->id,
                'artisan_name' => $artisan->name,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
        }

        // Don't expose sensitive information
        unset($artisan->email_verified_at);
        unset($artisan->two_factor);
        unset($artisan->password_expiry_days);

        $response = [
            'artisan' => $artisan,
            'stats' => $stats
        ];

        return api()->data('profile', $response)->build();
    }

    /**
     * View artisan portfolio (doesn't increment views - use viewPortfolioItem for individual items)
     */
    public function viewArtisanPortfolio(Request $request, $id)
    {
        $artisan = User::where('role', 'artisan')->findOrFail($id);
        
        $portfolioItems = PortfolioItem::where('artisan_id', $artisan->id)
            ->orderBy('created_at', 'desc')
            ->get();

        \Log::info('Artisan portfolio browsed', [
            'artisan_id' => $artisan->id,
            'portfolio_items_count' => $portfolioItems->count(),
            'ip_address' => $request->ip()
        ]);

        return api()->data('portfolio', $portfolioItems)->build();
    }

    /**
     * View specific portfolio item and INCREMENT VIEW COUNT
     */
    public function viewPortfolioItem(Request $request, $id)
    {
        $portfolioItem = PortfolioItem::with('artisan')->findOrFail($id);
        
        // Check if this is a session-repeat view (no increment requested)
        $noIncrement = $request->has('no_increment') && $request->get('no_increment') == '1';
        
        if (!$noIncrement) {
            // First view in session - increment view count
            $portfolioItem->increment('views');
            
            // Log the view for analytics
            \Log::info('Portfolio item viewed (NEW)', [
                'portfolio_item_id' => $portfolioItem->id,
                'artisan_id' => $portfolioItem->artisan_id,
                'artisan_name' => $portfolioItem->artisan->name,
                'item_title' => $portfolioItem->title,
                'new_view_count' => $portfolioItem->views,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'timestamp' => now()
            ]);
        } else {
            // Repeat view in same session - just fetch data
            \Log::info('Portfolio item viewed (REPEAT SESSION)', [
                'portfolio_item_id' => $portfolioItem->id,
                'artisan_id' => $portfolioItem->artisan_id,
                'artisan_name' => $portfolioItem->artisan->name,
                'item_title' => $portfolioItem->title,
                'current_view_count' => $portfolioItem->views,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'timestamp' => now()
            ]);
        }

        // Include artisan basic info
        $response = [
            'portfolio_item' => $portfolioItem,
            'artisan' => [
                'id' => $portfolioItem->artisan->id,
                'name' => $portfolioItem->artisan->name,
                'last_name' => $portfolioItem->artisan->last_name,
            ]
        ];

        return api()->data('item', $response)->build();
    }

    /**
     * Browse all portfolio items with advanced filtering (for Browse Portfolio page)
     */
    public function browsePortfolio(Request $request)
    {
        $search = $request->get('search');
        $category = $request->get('category');
        $priceRange = $request->get('priceRange');
        $sortBy = $request->get('sortBy', 'views_desc');
        $perPage = $request->get('per_page', 12);

        $query = PortfolioItem::with(['artisan' => function($q) {
            $q->select('id', 'name', 'last_name', 'email');
        }]);

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('artisan', function ($aq) use ($search) {
                      $aq->where('name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%");
                  });
            });
        }

        // Category filter (based on keywords in title/description)
        if ($category) {
            $keywords = [
                'woodworking' => ['wood', 'table', 'chair', 'cabinet', 'furniture'],
                'metalwork' => ['metal', 'iron', 'steel', 'forge', 'welding'],
                'pottery' => ['pottery', 'ceramic', 'clay', 'vase', 'bowl'],
                'textiles' => ['fabric', 'textile', 'sewing', 'cloth', 'embroidery'],
                'jewelry' => ['jewelry', 'ring', 'necklace', 'bracelet', 'pendant'],
                'leather' => ['leather', 'bag', 'belt', 'wallet', 'hide'],
                'art' => ['art', 'painting', 'drawing', 'sculpture', 'design']
            ];

            if (isset($keywords[$category])) {
                $categoryKeywords = $keywords[$category];
                $query->where(function ($q) use ($categoryKeywords) {
                    foreach ($categoryKeywords as $keyword) {
                        $q->orWhere('title', 'like', "%{$keyword}%")
                          ->orWhere('description', 'like', "%{$keyword}%");
                    }
                });
            }
        }

        // Price range filter
        if ($priceRange && $priceRange !== '') {
            switch ($priceRange) {
                case '0-50':
                    $query->whereBetween('price', [0, 50]);
                    break;
                case '50-100':
                    $query->whereBetween('price', [50, 100]);
                    break;
                case '100-250':
                    $query->whereBetween('price', [100, 250]);
                    break;
                case '250-500':
                    $query->whereBetween('price', [250, 500]);
                    break;
                case '500+':
                    $query->where('price', '>=', 500);
                    break;
            }
        }

        // Sorting
        switch ($sortBy) {
            case 'views_desc':
                $query->orderBy('views', 'desc');
                break;
            case 'created_desc':
                $query->orderBy('created_at', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'rating_desc':
                // This would require joining with reviews table
                $query->orderBy('views', 'desc'); // Fallback to views for now
                break;
        }

        $portfolioItems = $query->paginate($perPage);

        // Add calculated fields for each artisan
        $portfolioItems->getCollection()->transform(function ($item) {
            if ($item->artisan) {
                $item->artisan->average_rating = Review::where('artisan_id', $item->artisan->id)->avg('rating') ?: 0;
                $item->artisan->total_reviews = Review::where('artisan_id', $item->artisan->id)->count();
                $item->artisan->completed_projects = Order::where('artisan_id', $item->artisan->id)
                    ->where('status', 'completed')->count();
            }
            return $item;
        });

        \Log::info('Portfolio browse request', [
            'search' => $search,
            'category' => $category,
            'price_range' => $priceRange,
            'sort_by' => $sortBy,
            'results_count' => $portfolioItems->count(),
            'total' => $portfolioItems->total()
        ]);

        return api()->data([
            'items' => $portfolioItems->items(),
            'total' => $portfolioItems->total(),
            'pagination' => [
                'current_page' => $portfolioItems->currentPage(),
                'last_page' => $portfolioItems->lastPage(),
                'per_page' => $portfolioItems->perPage(),
                'total' => $portfolioItems->total()
            ]
        ])->build();
    }

    /**
     * ADMIN/TESTING: Reset all portfolio views to 0 (for testing the new tracking system)
     */
    public function resetPortfolioViews(Request $request)
    {
        $user = auth()->user();
        
        // Only allow artisans to reset their own views, or add admin check
        if ($user->role !== 'artisan') {
            return api()->fail()->build('Unauthorized access', 403);
        }

        // Reset all portfolio views for this artisan to 0
        $updated = PortfolioItem::where('artisan_id', $user->id)->update(['views' => 0]);
        
        \Log::info('Portfolio views reset', [
            'artisan_id' => $user->id,
            'artisan_name' => $user->name,
            'items_updated' => $updated,
            'timestamp' => now()
        ]);

        return api()->data('reset', [
            'items_updated' => $updated,
            'message' => "Reset {$updated} portfolio items to 0 views. You can now test the real tracking system!"
        ])->build();
    }

    /**
     * Get artisan profile
     */
    public function getProfile(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role !== 'artisan') {
            return api()->fail()->build('Unauthorized access', 403);
        }

        $artisanProfile = ArtisanProfile::where('user_id', $user->id)->first();
        
        if (!$artisanProfile) {
            // Create default profile if none exists
            $artisanProfile = ArtisanProfile::create([
                'user_id' => $user->id,
                'skills' => '',
                'portfolio_description' => '',
                'views' => 0,
                'availability' => 'available'
            ]);
        }

        $profile = [
            'user' => $user,
            'artisan_profile' => $artisanProfile,
            'portfolio_items_count' => PortfolioItem::where('artisan_id', $user->id)->count(),
            'completed_orders_count' => Order::where('artisan_id', $user->id)->where('status', 'completed')->count(),
            'total_earnings' => Order::where('artisan_id', $user->id)->where('status', 'completed')->sum('price')
        ];

        return api()->data('profile', $profile)->build();
    }

    /**
     * Update artisan profile
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role !== 'artisan') {
            return api()->fail()->build('Unauthorized access', 403);
        }

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'phone' => 'sometimes|string|max:20',
            'skills' => 'sometimes|string',
            'portfolio_description' => 'sometimes|string',
            'availability' => 'sometimes|in:available,busy,unavailable'
        ]);

        // Update user basic info
        $userUpdateData = [];
        if ($request->has('name')) $userUpdateData['name'] = $request->name;
        if ($request->has('email')) $userUpdateData['email'] = $request->email;
        if ($request->has('phone')) $userUpdateData['phone'] = $request->phone;
        
        if (!empty($userUpdateData)) {
            $user->update($userUpdateData);
        }

        // Update or create artisan profile
        $profileData = [];
        if ($request->has('skills')) $profileData['skills'] = $request->skills;
        if ($request->has('portfolio_description')) $profileData['portfolio_description'] = $request->portfolio_description;
        if ($request->has('availability')) $profileData['availability'] = $request->availability;

        if (!empty($profileData)) {
            ArtisanProfile::updateOrCreate(
                ['user_id' => $user->id],
                $profileData
            );
        }

        $updatedProfile = ArtisanProfile::where('user_id', $user->id)->first();
        
        return api()->data('profile', [
            'user' => $user->fresh(),
            'artisan_profile' => $updatedProfile
        ])->build('Profile updated successfully');
    }

    /**
     * Get profile statistics
     */
    public function getProfileStats(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role !== 'artisan') {
            return api()->fail()->build('Unauthorized access', 403);
        }

        $stats = [
            'total_portfolio_items' => PortfolioItem::where('artisan_id', $user->id)->count(),
            'total_views' => PortfolioItem::where('artisan_id', $user->id)->sum('views'),
            'total_orders' => Order::where('artisan_id', $user->id)->count(),
            'completed_orders' => Order::where('artisan_id', $user->id)->where('status', 'completed')->count(),
            'pending_orders' => Order::where('artisan_id', $user->id)->whereIn('status', ['pending', 'confirmed'])->count(),
            'total_earnings' => Order::where('artisan_id', $user->id)->where('status', 'completed')->sum('price'),
            'this_month_earnings' => Order::where('artisan_id', $user->id)
                ->where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('price'),
            'average_rating' => 0, // Will be calculated when Review model is available
            'total_reviews' => 0,   // Will be calculated when Review model is available
            'profile_completion' => $this->calculateProfileCompletion($user->id)
        ];

        if (class_exists('App\Models\Review')) {
            $stats['average_rating'] = \App\Models\Review::where('artisan_id', $user->id)->avg('rating') ?: 0;
            $stats['total_reviews'] = \App\Models\Review::where('artisan_id', $user->id)->count();
        }

        return api()->data('stats', $stats)->build();
    }

    /**
     * Calculate profile completion percentage
     */
    private function calculateProfileCompletion($userId)
    {
        $user = User::find($userId);
        $profile = ArtisanProfile::where('user_id', $userId)->first();
        
        $completionFields = [
            !empty($user->name),
            !empty($user->email),
            !empty($user->phone),
            $profile && !empty($profile->skills),
            $profile && !empty($profile->portfolio_description),
            PortfolioItem::where('artisan_id', $userId)->count() > 0
        ];
        
        $completedFields = array_sum($completionFields);
        $totalFields = count($completionFields);
        
        return round(($completedFields / $totalFields) * 100);
    }
}
