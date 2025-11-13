<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @isset($user)
    <meta name="user" content="{{ json_encode($user) }}">
    @endisset
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f5f3ff;
        }
        
        /* Mobile responsiveness for header */
        @media (max-width: 768px) {
            header {
                padding: 15px 10px !important;
            }
            
            header h1 {
                font-size: 1.5rem !important;
                margin: 0 !important;
            }
            
            header p {
                font-size: 0.9rem !important;
                margin: 5px 0 0 0 !important;
            }
            
            .header-user-menu {
                position: static !important;
                display: flex !important;
                justify-content: center !important;
                margin-top: 15px !important;
            }
            
            .header-user-menu > div {
                padding: 6px 12px !important;
                font-size: 0.9rem !important;
            }
            
            .header-title-section {
                text-align: center !important;
                margin-bottom: 10px;
            }
        }
        
        @media (max-width: 480px) {
            header h1 {
                font-size: 1.3rem !important;
            }
            
            header h1 i {
                margin-right: 8px !important;
            }
            
            .header-user-menu > div {
                padding: 5px 10px !important;
                font-size: 0.8rem !important;
            }
        }
    </style>
</head>
<body>
    <div id="app">
        <!-- Header with user menu -->
        <header style="background: linear-gradient(180deg, #7e57c2 0%, #5e35b1 100%); color: white; padding: 20px; margin-bottom: 20px; position: relative;">
            <!-- User menu at top right -->
            <div class="header-user-menu" style="position: absolute; top: 20px; right: 20px;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    @isset($user)
                    <div style="display: flex; align-items: center; gap: 10px; background: rgba(255, 255, 255, 0.2); padding: 8px 15px; border-radius: 30px;">
                        <div style="width: 30px; height: 30px; border-radius: 50%; background: rgba(255, 255, 255, 0.3); display: flex; align-items: center; justify-content: center; font-weight: 600; color: white;">
                            {{ strtoupper(substr($user['name'], 0, 1) . substr($user['last_name'] ?? '', 0, 1)) }}
                        </div>
                        <span>{{ $user['name'] }}</span>
                        <a href="#" @click="logout" style="color: white; margin-left: 10px;">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </div>
                    @endisset
                </div>
            </div>
            
            <div class="header-title-section" style="text-align: center;">
                <h1>
                    <a href="/" @click="goHome" style="color: white; text-decoration: none; display: inline-flex; align-items: center; transition: opacity 0.3s ease;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">
                        <i class="fas fa-hands" style="color: #26c6da; margin-right: 15px;"></i>{{ config('app.name', 'ArtisanTouch') }}
                    </a>
                </h1>
                <p style="opacity: 0.9;">Connecting Artisans with Clients</p>
            </div>
        </header>

        <!-- Vue.js Router View -->
        <router-view></router-view>
    </div>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- Set user data for JavaScript -->
    <script>
        // Set user data immediately
        @isset($user)
        window.user = @json($user);
        console.log('User data set from server:', window.user);
        console.log('User role:', window.user ? window.user.role : 'No role');
        @else
        window.user = null;
        console.log('No user data passed from server');
        @endisset
        
        // Also check for user data in meta tag (fallback)
        document.addEventListener('DOMContentLoaded', function() {
            const userMeta = document.querySelector('meta[name="user"]');
            if (userMeta && userMeta.content && !window.user) {
                try {
                    window.user = JSON.parse(userMeta.content);
                    console.log('User data loaded from meta tag:', window.user);
                } catch (e) {
                    console.log('Failed to parse user meta tag:', e);
                }
            }
        });
    </script>
</body>
</html>