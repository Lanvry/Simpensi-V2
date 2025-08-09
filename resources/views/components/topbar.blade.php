<!-- Top Navigation -->
<div class="sticky top-0 z-10 flex-shrink-0 flex h-20 bg-white/90 blur-bg nav-shadow">
    <button type="button"
        class="px-6 border-r border-gray-100 text-gray-500 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500 lg:hidden"
        id="open-sidebar">
        <i class="fas fa-bars text-lg"></i>
    </button>
    <div class="flex-1 px-6 flex justify-between">
        <div class="flex-1 flex items-center">
            <div class="relative w-full max-w-lg hidden ">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                <input id="search"
                    class="block w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg leading-5 bg-white/50 placeholder-gray-400 focus:outline-none focus:placeholder-gray-500 focus:ring-1 focus:ring-primary-500 focus:border-primary-500 text-sm input-focus-effect transition duration-150 ease-in-out"
                    placeholder="Cari surat, penerima, atau nomor surat..." type="search">
            </div>
        </div>
        <div class="ml-4 flex items-center md:ml-6 space-x-4">
 
            <div class="relative">
                <button type="button"
                    class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
                    id="user-menu" aria-expanded="false" aria-haspopup="true">
                    <span class="sr-only">Buka menu pengguna</span>
                    <div class="relative">
                        <img class="h-11 w-11 rounded-full object-cover"
                            src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff"
                            alt="Avatar {{ Auth::user()->name }}">

                        <span
                            class="absolute bottom-0 right-0 h-3 w-3 rounded-full bg-green-500 border-2 border-white"></span>
                    </div>
                </button>
                <div class="dropdown-menu origin-top-right absolute right-0 mt-2 w-56 rounded-xl shadow-lg py-1.5 bg-white border border-gray-100 focus:outline-none"
                    role="menu" aria-orientation="vertical" aria-labelledby="user-menu" id="user-dropdown">
                    <div class="px-4 py-3 border-b border-gray-100">
                        @auth
                            <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs font-medium text-gray-500 truncate">{{ Auth::user()->email }}</p>
                        @endauth
                    </div>
                    <a href="{{route('profile.index')}}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition duration-150"
                        role="menuitem"><i class="fas fa-user-circle mr-3 text-gray-400"></i>Profil Anda</a>
                    <a href="{{route('settings.index')}}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition duration-150"
                        role="menuitem"><i class="fas fa-cog mr-3 text-gray-400"></i>Pengaturan</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>

                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition duration-150"
                        role="menuitem">
                        <i class="fas fa-sign-out-alt mr-3 text-gray-400"></i>Keluar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>