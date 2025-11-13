<?php

use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::middleware('guest')->group(function (){

    /***************************************************************
     * Auth
     */

    Route::get('/login' , [ AuthController::class , 'loginView' ])->name('login');
    Route::post('/login' , [ AuthController::class , 'login']);
    Route::post('/otp' , [ AuthController::class , 'otp']);

    Route::get('/register' , [ AuthController::class , 'registerView' ])->name('register');
    Route::post('/register' , [ AuthController::class , 'register']);

    /***************************************************************
     * Reset Password
     */


    Route::get('/password/reset' , [ AuthController::class , 'resetView' ]);
    Route::post('/password/reset' , [AuthController::class , 'reset']);
    Route::post('/reset' , [AuthController::class , 'resetPassword']);

});

/***************************************************************
 * Public Portfolio Viewing (No Auth Required)
 */

// Public routes for browsing artisan portfolios
Route::prefix('/api/public')->group(function () {
    // Discover artisans
    Route::get('/artisans', [App\Http\Controllers\ArtisanController::class, 'getPublicArtisans']);
    
    // View artisan profile and portfolio (increments views)
    Route::get('/artisans/{id}', [App\Http\Controllers\ArtisanController::class, 'viewArtisanProfile']);
    Route::get('/artisans/{id}/portfolio', [App\Http\Controllers\ArtisanController::class, 'viewArtisanPortfolio']);
    
    // View specific portfolio item (increments views)
    Route::get('/portfolio/{id}', [App\Http\Controllers\ArtisanController::class, 'viewPortfolioItem']);
    
    // Browse all portfolio items with advanced filtering
    Route::get('/portfolio/browse', [App\Http\Controllers\ArtisanController::class, 'browsePortfolio']);
});

// Public landing page routes - accessible without authentication
Route::get('/landing', function () {
    return view('public');
});

Route::get('/public', function () {
    return view('public');
});

// Discover page - shows artisan discovery interface
Route::get('/discover', function () {
    if (auth()->check()) {
        $user = auth()->user();
        return view('application', compact('user'));
    }
    return view('application');
});

// Make landing page the default for the root route - always public
Route::get('/', function () {
    return view('public');
});

/***************************************************************
 * Middle for authenticated users only
 */

Route::middleware('auth')->group(function (){

    Route::post('/logout' , [AuthController::class , 'logout'])->name('logout');

    // Simple dashboard route with minimal middleware
    Route::get('/dashboard' , function () {
        $user = auth()->user();
        return view('application', compact('user'));
    });
    
    // User API endpoint for session-based authentication
    Route::get('/api/user', function () {
        return auth()->user();
    });
    
    // Debug endpoint to check user authentication
    Route::get('/debug/user', function () {
        $user = auth()->user();
        return response()->json([
            'authenticated' => auth()->check(),
            'user' => $user,
            'user_id' => auth()->id(),
            'session_id' => session()->getId()
        ]);
    });
    
    // Dashboard stats API - moved outside complex middleware chain
    Route::get('/api/dashboard/stats', [UserController::class, 'dashboardStats']);
    
    // Simple test route to check dashboard access
    Route::get('/test-dashboard', function () {
        $user = auth()->user();
        if (!$user) {
            return redirect('/login');
        }
        return response()->json([
            'message' => 'User authenticated successfully',
            'user' => $user,
            'role' => $user->role,
            'redirect_to_dashboard' => '/dashboard'
        ]);
    });

    /***************************************************************
     * Middleware for authenticated active users
     */

    Route::middleware('activated')->group(function (){

        /***************************************************************
         * Password Change
         */

        Route::get('/password/change', [HomeController::class , 'passwordView']);
        Route::post('/password/change', [HomeController::class , 'password']);

        /***************************************************************
         * Middleware for users with changed password after password reset
         */

        Route::middleware('reset')->group(function (){

            /***************************************************************
             * Project Management API (Clients)
             */
            Route::prefix('/api/projects')->group(function () {
                Route::post('/create', [App\Http\Controllers\ProjectController::class, 'createProject']);
                Route::get('/my-projects', [App\Http\Controllers\ProjectController::class, 'getClientProjects']);
                Route::get('/{id}', [App\Http\Controllers\ProjectController::class, 'getProject']);
                Route::put('/{id}/status', [App\Http\Controllers\ProjectController::class, 'updateProjectStatus']);
            });

            /***************************************************************
             * Artisan API Routes
             */
            Route::prefix('/api/artisan')->group(function () {
                // Portfolio Management
                Route::get('/portfolio', [App\Http\Controllers\ArtisanController::class, 'getPortfolioItems']);
                Route::post('/portfolio', [App\Http\Controllers\ArtisanController::class, 'createPortfolioItem']);
                Route::put('/portfolio/{id}', [App\Http\Controllers\ArtisanController::class, 'updatePortfolioItem']);
                Route::delete('/portfolio/{id}', [App\Http\Controllers\ArtisanController::class, 'deletePortfolioItem']);
                
                // Order Management
                Route::get('/orders', [App\Http\Controllers\ArtisanController::class, 'getOrders']);
                Route::put('/orders/{id}/status', [App\Http\Controllers\ArtisanController::class, 'updateOrderStatus']);
                
                // Messaging System
                Route::get('/conversations', [App\Http\Controllers\ArtisanController::class, 'getConversations']);
                Route::get('/conversations/{id}/messages', [App\Http\Controllers\ArtisanController::class, 'getMessages']);
                Route::post('/messages', [App\Http\Controllers\ArtisanController::class, 'sendMessage']);
                Route::put('/conversations/{id}/mark-read', [App\Http\Controllers\ArtisanController::class, 'markConversationAsRead']);
                
                // Analytics
                Route::get('/analytics', [App\Http\Controllers\ArtisanController::class, 'getAnalytics']);
                
                // Profile Management
                Route::get('/profile', [App\Http\Controllers\ArtisanController::class, 'getProfile']);
                Route::put('/profile', [App\Http\Controllers\ArtisanController::class, 'updateProfile']);
                Route::get('/profile/stats', [App\Http\Controllers\ArtisanController::class, 'getProfileStats']);
                
                // Testing: Reset portfolio views to 0 
                Route::post('/portfolio/reset-views', [App\Http\Controllers\ArtisanController::class, 'resetPortfolioViews']);
            });


            /***************************************************************
             * Users
             */


            Route::prefix('users')->group(function (){
                Route::get('/' ,  [UserController::class , 'index']);

                Route::post('/create' ,  [UserController::class , 'store']);
                Route::post('/{model}/update' ,  [UserController::class , 'update']);

                Route::get('/{model}/view' ,  [UserController::class , 'view']);
                Route::get('/{model}/activate' ,  [UserController::class , 'activate']);
                Route::get('/{model}/reset' ,  [UserController::class , 'reset']);
                Route::get('/{model}/deactivate' ,  [UserController::class , 'deactivate']);

                Route::get('/profile' ,  [UserController::class , 'profile']);
                Route::post('/profile' ,  [UserController::class , 'profileUpdate']);
                Route::post('/password' ,  [HomeController::class , 'password']);

            });

            /***************************************************************
             * Roles
             */

            Route::prefix('roles')->group(function (){
                Route::get('/' ,  [RoleController::class , 'index']);
            });

            /***************************************************************
             * Audit
             */

            Route::prefix('audits')->group(function (){
                Route::get('/' ,  [AuditController::class , 'index']);

            });

            /***************************************************************
             * Reports
             */

            Route::prefix('reports')->group(function (){
                Route::get('/' ,  [ReportController::class , 'index']);
                Route::get('/{model}/view' ,  [ReportController::class , 'view']);
                Route::get('/{model}/data' ,  [ReportController::class , 'data']);
                Route::get('/{model}/generate' ,  [ReportController::class , 'generate']);
                Route::get('/{model}/download' ,  [ReportController::class , 'download']);

                Route::get('/queue' , [ReportController::class , 'queue']);
            });

            /***************************************************************
             * System
             */

            Route::prefix('system')->group(function (){
                Route::get('/' ,  [SystemController::class , 'index']);
                Route::post('/create' ,  [SystemController::class , 'store']);
                Route::get('/{model}/view' ,  [SystemController::class , 'view']);
                Route::post('/{model}/update' ,  [SystemController::class , 'update']);
            });

            /***************************************************************
             * Documents
             */

            Route::prefix('documents')->group(function (){
                Route::get("/{id}/{type}/list" , [DocumentController::class , 'index']);
                Route::post("/{id}/{type}/upload" , [DocumentController::class , 'upload']);
                Route::get("/{document}/download" , [DocumentController::class , 'download']);
                Route::get("/{document}/delete" , [DocumentController::class , 'delete']);
            });

            /***************************************************************
             * Images
             */

            Route::prefix('images')->group(function (){
                Route::get("/{id}/{type}/list" , [ImageController::class , 'index']);
                Route::post("/{id}/{type}/upload" , [ImageController::class , 'upload']);
                Route::get("/{image}/download" , [ImageController::class , 'download']);
                Route::get("/{image}/optimize" , [ImageController::class , 'optimize']);
                Route::get("/{image}/delete" , [ImageController::class , 'delete']);
            });
        });
    });


    Route::get('/home' , function (){
        return view('home');
    });
});


