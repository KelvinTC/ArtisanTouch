<!DOCTYPE html>
<html lang="en" data-menu-color="light">

<head>
    <meta charset="utf-8"/>
    <title>{{ config('app.name')  }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Steward Bank" name="author"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user" content="{{ json_encode($user) }}">


    <!-- Theme Defaults -->
    <link rel="shortcut icon" href="{{ asset('images/favicon_0.png') }}">
    <script src="{{ asset('assets/js/hyper-config.js') }}"></script>
    <link href="{{ asset('assets/css/app-saas.min.css') }}" rel="stylesheet" type="text/css" id="app-style"/>
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css"/>

    <!-- App Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

</head>


<body>
<!-- Begin page -->
<div id="app" class="wrapper">
    <div class="navbar-custom">
        <div class="topbar container-fluid">
            <div class="d-flex align-items-center gap-lg-2 gap-1">

                <!-- Topbar Brand Logo -->
                <div class="logo-topbar">
                    <!-- Logo light -->
                    <a href="/" class="logo-light">
                        <span class="logo-lg">
                            <img src="{{ asset('/images/steward-logo.png') }}" alt="logo">
                        </span>
                        <span class="logo-sm">
                            <img src="{{ asset('/images/steward-logo.png') }}" alt="small logo">
                        </span>
                    </a>

                    <!-- Logo Dark -->
                    <a href="/" class="logo-dark">
                        <span class="logo-lg">
                            <img src="{{ asset('/images/steward-logo.png') }}" alt="dark logo">
                        </span>
                        <span class="logo-sm">
                            <img src="{{ asset('/images/steward-logo.png') }}" alt="small logo">
                        </span>
                    </a>
                </div>

                <!-- Sidebar Menu Toggle Button -->
                <button @click.prevent="openSideMenu" class="button-toggle-menu">
                    <i class="mdi mdi-menu"></i>
                </button>

                <div class="font-weight-bolder">{{ config('app.name')  }}</div>

                <!-- Horizontal Menu Toggle Button -->
                <button class="navbar-toggle" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                    <div class="lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </button>
            </div>

            <ul class="topbar-menu d-flex align-items-center gap-3">

                <li class="dropdown">
                    <a class="nav-link dropdown-toggle arrow-none nav-user px-2" data-bs-toggle="dropdown" href="#"
                       role="button" aria-haspopup="false" aria-expanded="false">
                            <span class="account-user-avatar">
                                <img src="{{ asset('images/hiclipart.com.png') }}" alt="user-image" width="32"
                                     class="rounded-circle">
                            </span>
                        <span class="d-lg-flex flex-column gap-1 d-none">
                            <h5 class="my-0">{{ \Illuminate\Support\Str::limit(auth()->user()->name .' '. auth()->user()->last_name, 20 , '...')  }}</h5>
                            <h6 class="my-0 fw-normal">{{ \Illuminate\Support\Str::limit( auth()->user()->email, 10 , '...')  }}</h6>
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated profile-dropdown">

                        <!-- item-->
                        <router-link to="/profile" class="dropdown-item">
                            <i class="mdi mdi-account-edit me-1"></i>
                            <span>Settings</span>
                        </router-link>

                        <form id="logout-form" action="/logout" method="POST" style="display: none;">
                            @csrf
                        </form>

                        <a @click.prevent="logout" href="#" class="dropdown-item">
                            <i class="mdi mdi-logout me-1"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
    <div class="leftside-menu">

        <!-- Brand Logo Light -->
        <a href="/" class="logo logo-light">
            <span class="logo-lg">
                <img src="{{ asset('/images/steward-logo.png') }}" alt="logo">
            </span>
            <span class="logo-sm">
                <img src="{{ asset('/images/steward-logo.png') }}" alt="small logo">
            </span>
        </a>

        <!-- Brand Logo Dark -->
        <a href="/" class="logo logo-dark">
            <span class="logo-lg">
                <img src="{{ asset('/images/steward-logo.png') }}" alt="logo">
            </span>
            <span class="logo-sm">
                <img src="{{ asset('/images/steward-logo.png') }}" alt="small logo">
            </span>
        </a>

        <!-- Sidebar Hover Menu Toggle Button -->
        <div class="button-sm-hover " data-bs-toggle="tooltip" data-bs-placement="right" title="Show Full Sidebar">
            <i class="ri-checkbox-blank-circle-line align-middle"></i>
        </div>

        <!-- Full Sidebar Menu Close Button -->
        <div  @click.prevent="closeSideMenu" class="button-close-fullsidebar ">
            <i class="ri-close-fill align-middle"></i>
        </div>

        <!-- Sidebar -left -->
        <div class="h-100" id="leftside-menu-container" data-simplebar>

            <!--- Sidemenu -->
            <ul class="side-nav">
                <li class="side-nav-title">Navigation</li>

                <li class="side-nav-item">
                    <router-link to="/" class="side-nav-link" active-class="text-primary font-weight-bolder">
                        <i class="uil-home-alt"></i>
                        <span> Dashboard </span>
                    </router-link>
                </li>

                <li class="side-nav-item">
                    <router-link to="/users" class="side-nav-link"  active-class="text-primary font-weight-bolder">
                        <i class="uil-user"></i>
                        <span> Users </span>
                    </router-link>
                </li>

                <li class="side-nav-title side-nav-item mt-2">Reports</li>
                <li class="side-nav-item">
                    <router-link to="/timeline" class="side-nav-link" active-class="text-primary font-weight-bolder">
                        <i class="uil-clock"></i>
                        <span> Timeline </span>
                    </router-link>
                </li>
                <li class="side-nav-item">
                    <router-link to="/reports" class="side-nav-link" active-class="text-primary font-weight-bolder">
                        <i class="uil-chart-line"></i>
                        <span> Reports </span>
                    </router-link>
                </li>
                <li class="side-nav-item">
                    <router-link to="/queue" class="side-nav-link" active-class="text-primary font-weight-bolder">
                        <i class="uil-layer-group"></i>
                        <span> Queue </span>
                    </router-link>
                </li>

                <li class="side-nav-title side-nav-item mt-2">Configuration</li>
                <li class="side-nav-item">
                    <router-link to="/system" class="side-nav-link" active-class="text-primary font-weight-bolder">
                        <i class="uil-spin"></i>
                        <span> System </span>
                    </router-link>
                </li>

                <li class="side-nav-title side-nav-item mt-2">Monitor</li>
                <li class="side-nav-item">
                    <a href="/horizon" target="_blank" class="side-nav-link">
                        <i class="uil-desktop"></i>
                        <span> Horizon </span>
                    </a>
                </li>

                <li class="side-nav-item">
                    <router-link to="/profile" class="side-nav-link" active-class="text-primary font-weight-bolder">
                        <i class="uil-user-circle"></i>
                        <span> My Profile </span>
                    </router-link>
                </li>

            </ul>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="content-page py-3">
        <div class="content">
            <router-view v-slot="{ Component, route }">
                <transition name="slide-in-left">
                    <component :is="Component" :key="route.path" />
                </transition>
            </router-view>
        </div>
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        {{ now()->format('Y')  }} ©{{ config('app.name')  }}
                    </div>
                </div>
            </div>
        </footer>
        <!-- end Footer -->
    </div>
</div>
<!-- END wrapper -->


<script src="{{ asset('assets/js/vendor.min.js') }}"></script>
<script src="{{ asset('assets/js/app.min.js') }}"></script>

</body>
</html>