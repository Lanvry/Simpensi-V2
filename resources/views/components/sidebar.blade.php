<!-- Desktop Sidebar -->
<aside class="hidden lg:flex lg:flex-shrink-0">
    <div class="flex flex-col w-72 border-r border-gray-100 bg-white/90 glass-card shadow-sidebar">
        <div class="flex items-center h-20 flex-shrink-0 px-6 bg-gradient-to-r from-primary-600 to-primary-500">
            <h1 class="text-white text-2xl font-bold tracking-tight flex items-center">
                <img class="w-[45px] h-auto mr-[10px]" src="{{url('favicon.ico')}}" alt="">
                <span>{{strtoupper(config('app.app_name'))}}</span>
            </h1>
        </div>
        <div class="h-0 flex-1 flex flex-col overflow-y-auto">
            <nav class="flex-1 px-3 py-6 space-y-1">
                <a href="{{route('dashboard')}}"
                    class="sidebar-item {{ request()->routeIs('dashboard') ? 'active text-primary-600' : 'text-gray-600 hover:text-gray-900' }} group flex items-center px-5 py-3 text-sm font-medium rounded-lg">
                    <i class="fas fa-tachometer-alt mr-3 text-lg {{ request()->routeIs('dashboard') ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                    Dashboard
                </a>
                <a href="{{route('incoming.index')}}"
                    class="sidebar-item {{ request()->routeIs('incoming.*') ? 'active text-primary-600' : 'text-gray-600 hover:text-gray-900' }} group flex items-center px-5 py-3 text-sm font-medium rounded-lg">
                    <i class="fas fa-envelope mr-3 text-lg {{ request()->routeIs('incoming.*') ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                    Surat Masuk
                    @if(request()->routeIs('incoming.*') === false)
                    <span id="responded-count" class="ml-auto inline-block py-1 px-2 text-xs rounded-full bg-red-100 text-red-800 animate-pulse-slow">0</span>
                    @endif
                </a>
                <a href="{{route('outgoing.index')}}"
                    class="sidebar-item {{ request()->routeIs('outgoing.*') ? 'active text-primary-600' : 'text-gray-600 hover:text-gray-900' }} group flex items-center px-5 py-3 text-sm font-medium rounded-lg">
                    <i class="fas fa-paper-plane mr-3 text-lg {{ request()->routeIs('outgoing.*') ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                    Surat Keluar
                </a>

                @if(Auth::user()->role == 'admin')
                    <a href="{{route('users.index')}}"
                        class="sidebar-item {{ request()->routeIs('users.*') ? 'active text-primary-600' : 'text-gray-600 hover:text-gray-900' }} group flex items-center px-5 py-3 text-sm font-medium rounded-lg">
                        <i class="fas fa-users mr-3 text-lg {{ request()->routeIs('users.*') ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                        Kelola Pengguna
                    </a>
                @endif
                <div x-data="{ open: {{ request()->routeIs('statussurat.*', 'classification.*', 'bidang.*') ? 'true' : 'false' }} }" class="w-full">
                    <button @click="open = !open"
                        class="sidebar-item {{ request()->routeIs('statussurat.*', 'classification.*', 'bidang.*') ? 'active text-primary-600' : 'text-gray-600 hover:text-gray-900' }} group flex items-center px-5 py-3 text-sm font-medium rounded-lg w-full focus:outline-none">
                        <i class="fas fa-cog mr-3 text-lg {{ request()->routeIs('statussurat.*', 'classification.*', 'bidang.*') ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                        <span class="flex-1 text-left">Konfigurasi</span>
                        <svg :class="open ? 'rotate-90' : ''"
                            class="w-4 h-4 ml-auto transform transition-transform duration-200" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <div x-show="open" x-collapse class="pl-12 mt-1 space-y-1">
                        
                        <a href="{{route('classification.index')}}"
                            class="block {{ request()->routeIs('classification.*') ? 'text-primary-600 font-medium' : 'text-gray-500 hover:text-gray-700' }} text-sm py-1">Klasifikasi Surat</a>
                        <a href="{{route('bidang.index')}}"
                            class="block {{ request()->routeIs('bidang.*') ? 'text-primary-600 font-medium' : 'text-gray-500 hover:text-gray-700' }} text-sm py-1">Bidang</a>
                    </div>
                </div>
            </nav>
        </div>
        <div class="p-5 border-t border-gray-100 bg-white/50">
            <div class="flex items-center">
                <img class="h-11 w-11 rounded-full object-cover"
                    src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff"
                    alt="Avatar {{ Auth::user()->name }}">

                <div class="ml-3">
                    @auth
                        <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs font-medium text-gray-500 truncate">{{ Auth::user()->bidang }}</p>
                    @endauth
                </div>
                <button class="ml-auto p-1 rounded-full text-gray-400 hover:text-gray-600 hover:bg-gray-100">
                    <i class="fas fa-ellipsis-v text-sm"></i>
                </button>
            </div>
        </div>
    </div>
</aside>

<!-- Mobile Sidebar Backdrop -->
<div class="lg:hidden fixed inset-0 z-40 bg-gray-900/50 hidden opacity-0 transition-opacity duration-300"
    id="mobile-sidebar-backdrop"></div>

<!-- Mobile Sidebar -->
<div class="lg:hidden fixed inset-y-0 left-0 z-50 w-72 bg-white/95 backdrop-blur-sm mobile-sidebar" id="mobile-sidebar">
    <div class="flex flex-col h-full">
        <div class="flex items-center h-20 flex-shrink-0 px-6 bg-gradient-to-r from-primary-600 to-primary-500">
            <h1 class="text-white text-2xl font-bold tracking-tight flex items-center">
                <img class="w-[45px] h-auto mr-[10px]" src="{{url('favicon.ico')}}" alt="">
                <span>{{strtoupper(config('app.app_name'))}}</span>
            </h1>
            <button type="button"
                class="ml-auto inline-flex items-center justify-center p-2 rounded-md text-white hover:text-white hover:bg-primary-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white"
                id="close-sidebar">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="flex-1 flex flex-col overflow-y-auto">
            <nav class="flex-1 px-3 py-6 space-y-1">
                <a href="{{route('dashboard')}}"
                    class="sidebar-item {{ request()->routeIs('dashboard') ? 'active text-primary-600' : 'text-gray-600 hover:text-gray-900' }} group flex items-center px-5 py-3 text-sm font-medium rounded-lg">
                    <i class="fas fa-tachometer-alt mr-3 text-lg {{ request()->routeIs('dashboard') ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                    Dashboard
                </a>
                <a href="{{route('incoming.index')}}"
                    class="sidebar-item {{ request()->routeIs('incoming.*') ? 'active text-primary-600' : 'text-gray-600 hover:text-gray-900' }} group flex items-center px-5 py-3 text-sm font-medium rounded-lg">
                    <i class="fas fa-envelope mr-3 text-lg {{ request()->routeIs('incoming.*') ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                    Surat Masuk
                    @if(request()->routeIs('incoming.*') === false)
                    <span id="responded-count" class="ml-auto inline-block py-1 px-2 text-xs rounded-full bg-red-100 text-red-800 animate-pulse-slow">0</span>
                    @endif
                </a>
                <a href="{{route('outgoing.index')}}"
                    class="sidebar-item {{ request()->routeIs('outgoing.*') ? 'active text-primary-600' : 'text-gray-600 hover:text-gray-900' }} group flex items-center px-5 py-3 text-sm font-medium rounded-lg">
                    <i class="fas fa-paper-plane mr-3 text-lg {{ request()->routeIs('outgoing.*') ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                    Surat Keluar
                </a>
                @if(Auth::user()->role == 'admin')
                    <a href="{{route('users.index')}}"
                        class="sidebar-item {{ request()->routeIs('users.*') ? 'active text-primary-600' : 'text-gray-600 hover:text-gray-900' }} group flex items-center px-5 py-3 text-sm font-medium rounded-lg">
                        <i class="fas fa-users mr-3 text-lg {{ request()->routeIs('users.*') ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                        Kelola Pengguna
                    </a>
                @endif
                <div x-data="{ open: {{ request()->routeIs('statussurat.*', 'classification.*', 'bidang.*') ? 'true' : 'false' }} }" class="w-full">
                    <button @click="open = !open"
                        class="sidebar-item {{ request()->routeIs('statussurat.*', 'classification.*', 'bidang.*') ? 'active text-primary-600' : 'text-gray-600 hover:text-gray-900' }} group flex items-center px-5 py-3 text-sm font-medium rounded-lg w-full focus:outline-none">
                        <i class="fas fa-cog mr-3 text-lg {{ request()->routeIs('statussurat.*', 'classification.*', 'bidang.*') ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                        <span class="flex-1 text-left">Konfigurasi</span>
                        <svg :class="open ? 'rotate-90' : ''"
                            class="w-4 h-4 ml-auto transform transition-transform duration-200" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <div x-show="open" x-collapse class="pl-12 mt-1 space-y-1">
                        
                        <a href="{{route('classification.index')}}"
                            class="block {{ request()->routeIs('classification.*') ? 'text-primary-600 font-medium' : 'text-gray-500 hover:text-gray-700' }} text-sm py-1">Klasifikasi Surat</a>
                        <a href="{{route('bidang.index')}}"
                            class="block {{ request()->routeIs('bidang.*') ? 'text-primary-600 font-medium' : 'text-gray-500 hover:text-gray-700' }} text-sm py-1">Bidang</a>
                    </div>
                </div>
            </nav>
        </div>
        <div class="p-5 border-t border-gray-100 bg-white/50">
            <div class="flex items-center">
                <img class="h-11 w-11 rounded-full object-cover"
                    src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff"
                    alt="Avatar {{ Auth::user()->name }}">

                <div class="ml-3">
                    @auth
                        <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs font-medium text-gray-500 truncate">{{ Auth::user()->bidang }}</p>
                    @endauth
                </div>
                <button class="ml-auto p-1 rounded-full text-gray-400 hover:text-gray-600 hover:bg-gray-100">
                    <i class="fas fa-ellipsis-v text-sm"></i>
                </button>
            </div>
        </div>
    </div>
</div>