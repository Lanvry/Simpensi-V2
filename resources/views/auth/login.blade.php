<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{config('app.app_name')}} - Login</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src='{{url('js/tailwind.js')}}'></script>
    <!-- Font Awesome -->
    <link rel="shortcut icon" href="{{url('favicon.ico')}}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{urL('css/login.css')}}">
    <style>
        /* Animation styles */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        @keyframes loadingBar {
            0% { width: 0%; opacity: 0; }
            20% { opacity: 1; }
            100% { width: 100%; opacity: 1; }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }
        
        .gradient-animate {
            background-size: 200% 200%;
            animation: gradientShift 8s ease infinite;
        }
        
        /* Loading screen */
        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease-out;
        }
        
        .logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .logo-text {
            font-size: 3.2rem;
            font-weight: 600;
            background: linear-gradient(to right, #ffffff, #e0e7ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            position: relative;
            font-family: Arial, Helvetica, sans-serif;
            top:30px;
            letter-spacing: 1px;
        }
        
        .version-text {
            font-size: 1.8rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
            margin-left: 0.5rem;
        }
        
        .loading-bar-container {
            width: 380px;
            height: 4px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 2px;
            overflow: hidden;
            margin-top: 2rem;
        }
        
        .loading-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(to right, #ffffff, #e0f2fe);
            border-radius: 2px;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }
        
        .brand-text {
            position: absolute;
            bottom: 2rem;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
            letter-spacing: 1px;
        }
        @media screen and (max-width: 640px) {
            .logo-text {
                font-size: 2.5rem;
            }
            .loading-bar-container {
                width: 300px;
            }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-50 p-4">
    <!-- Loading Animation -->
    <div class="loading-screen gradient-animate" id="loadingScreen">
        <div class="logo-container">
            <div class="logo-text">
                <span><b>SIMPENSI V2</b></span>
            </div>
            <div class="loading-bar-container">
                <div class="loading-bar" id="loadingBar"></div>
            </div>
        </div>
        <div class="brand-text">
            {{config('app.app_name')}} • Sistem Informasi Manajemen Persuratan
        </div>
    </div>

    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden z-0">
        <div class="absolute top-0 left-0 w-64 h-64 bg-primary-100 rounded-full filter blur-3xl opacity-20 animate-pulse">
        </div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-primary-200 rounded-full filter blur-3xl opacity-20 animate-pulse">
        </div>
        <div class="absolute top-1/3 right-1/4 w-32 h-32 bg-primary-300 rounded-full filter blur-3xl opacity-20 floating-element">
        </div>
    </div>

    <!-- Login Container -->
    <div class="login-container w-full max-w-md rounded-2xl overflow-hidden shadow-soft-xl z-10 opacity-0 transform translate-y-5" id="loginContainer">
        <!-- Header -->
        <div class="bg-gradient-to-r from-primary-600 to-primary-500 p-8 text-center">
            <div class="flex justify-center mb-4">
                <div class="bg-white p-4 rounded-xl shadow-md inline-flex transform transition-all duration-300 hover:scale-110">
                    <i class="fas fa-paper-plane text-primary-600 text-4xl"></i>
                </div>
            </div>
            <h1 class="text-2xl font-bold text-white">Selamat Datang di <span class="text-primary-200">{{config('app.app_name')}}</span>
            </h1>
            <p class="text-primary-100 mt-2">Sistem Pengelolahan Surat dan Disposisi Sekolah</p>
        </div>

        <!-- Login Form -->
        <div class="p-8 bg-white/90 backdrop-blur-sm">
            <form class="space-y-5" method="POST" action="{{ route('login') }}">
                @csrf
                @if(session('error'))
                    <div class="flex items-center justify-between bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative text-sm shadow-md"
                        role="alert">
                        <span class="flex items-center">
                            <svg class="fill-current w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path
                                    d="M10 0C4.5 0 0 4.5 0 10s4.5 10 10 10 10-4.5 10-10S15.5 0 10 0zm1 15H9v-2h2v2zm0-4H9V5h2v6z" />
                            </svg>
                            {{ session('error') }}
                        </span>
                    </div>
                @endif

                <div class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input id="email" name="email" type="email" autocomplete="email" required
                            class="input-focus-effect block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-lg bg-white/80 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:shadow-sm"
                            placeholder="email@contoh.com">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                            class="input-focus-effect block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-lg bg-white/80 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:shadow-sm"
                            placeholder="••••••••">
                        <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <i class="fas fa-eye-slash text-gray-400 hover:text-gray-600 cursor-pointer"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="btn-primary w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-300 transform hover:scale-[1.02]">
                        <span class="flex items-center">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Login
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <div class="absolute bottom-4 left-0 right-0 text-center text-xs text-gray-500 z-0">
        © {{ date('Y') }} {{env('APP_AUTHOR')}}. All rights reserved.
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Check if loading screen has been shown before
            const hasSeenLoading = sessionStorage.getItem('hasSeenLoading');
            const loadingScreen = document.getElementById('loadingScreen');
            const loginContainer = document.getElementById('loginContainer');
            
            if (hasSeenLoading) {
                // If seen before, hide loading screen immediately
                loadingScreen.style.display = 'none';
                loginContainer.style.opacity = '1';
                loginContainer.style.transform = 'translateY(0)';
                loginContainer.style.transition = 'all 0.3s ease-out';
            } else {
                // First time visit - show loading animation
                sessionStorage.setItem('hasSeenLoading', 'true');
                
                // Start loading bar animation
                const loadingBar = document.getElementById('loadingBar');
                loadingBar.style.animation = 'loadingBar 2.5s ease-out forwards';
                
                // Loading animation sequence
                setTimeout(() => {
                    loadingScreen.style.opacity = '0';
                    
                    setTimeout(() => {
                        loadingScreen.style.display = 'none';
                        loginContainer.style.opacity = '1';
                        loginContainer.style.transform = 'translateY(0)';
                        loginContainer.style.transition = 'all 0.6s cubic-bezier(0.22, 1, 0.36, 1)';
                    }, 500);
                }, 2500);
            }

            // Toggle password visibility
            const passwordInput = document.getElementById('password');
            const togglePassword = document.querySelector('button[type="button"]');
            const eyeIcon = togglePassword.querySelector('i');

            togglePassword.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                if (type === 'password') {
                    eyeIcon.classList.remove('fa-eye');
                    eyeIcon.classList.add('fa-eye-slash');
                } else {
                    eyeIcon.classList.remove('fa-eye-slash');
                    eyeIcon.classList.add('fa-eye');
                }
            });

            // Add floating effect to login container on hover
            loginContainer.addEventListener('mouseenter', () => {
                loginContainer.style.transform = 'translateY(-5px)';
            });
            loginContainer.addEventListener('mouseleave', () => {
                loginContainer.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>

</html>