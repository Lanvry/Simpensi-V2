@extends('components.layout')

@section('title', 'Profil Pengguna')

@section('content')
    <!-- Page Header -->
    <div class="bg-white/80 blur-bg border-b border-gray-100">
        <div class="px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
            <div class="py-8 md:flex md:items-center md:justify-between">
                <div class="flex-1 min-w-0">
                    <h1 class="text-3xl font-bold text-gray-900">
                        Profil Saya
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Kelola informasi profil dan keamanan akun Anda
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Section -->
    <div class="mt-8 px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Profile Info -->
            <div class="lg:col-span-1">
                <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-100/50 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100/80 bg-gradient-to-r from-gray-50/50 to-white/50">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Informasi Profil
                        </h3>
                    </div>
                    <div class="px-6 py-6">
                        <div class="flex flex-col items-center">
                            <div class="relative mb-4">
                                <img class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-md" 
                                     src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff" 
                                     alt="Foto Profil">
                                
                            </div>
                            <h2 class="text-xl font-bold text-gray-900">{{ auth()->user()->name }}</h2>
                            <p class="text-sm text-gray-500 mt-1">{{ auth()->user()->role }}</p>
                        </div>
                        <div class="mt-6 space-y-4">
                            <div class="flex items-center">
                                <i class="fas fa-envelope text-gray-400 w-5 mr-3"></i>
                                <span class="text-sm text-gray-600">{{ auth()->user()->email }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-phone-alt text-gray-400 w-5 mr-3"></i>
                                <span class="text-sm text-gray-600">
                                    {{ auth()->user()->telepon ?? 'Belum diatur' }}
                                </span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-calendar-alt text-gray-400 w-5 mr-3"></i>
                                <span class="text-sm text-gray-600">
                                    Bergabung {{ auth()->user()->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Forms -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Edit Profile Form -->
                <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-100/50 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100/80 bg-gradient-to-r from-gray-50/50 to-white/50">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-user-edit text-primary-500 mr-2"></i>
                            Ubah Data Profil
                        </h3>
                    </div>
                    <div class="px-6 py-6">
                        <form action="{{ route('profile.update', Auth::user()->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div class="form-group">
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nama Lengkap <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-user text-gray-400"></i>
                                        </div>
                                        <input type="text" id="name" name="name" required
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                            placeholder="Masukkan nama lengkap"
                                            value="{{ old('name', auth()->user()->name) }}">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                        Email <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-envelope text-gray-400"></i>
                                        </div>
                                        <input type="email" id="email" name="email" required
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                            placeholder="Masukkan alamat email"
                                            value="{{ old('email', auth()->user()->email) }}">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="telepon" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nomor Telepon
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-phone-alt text-gray-400"></i>
                                        </div>
                                        <input type="tel" id="telepon" name="telepon"
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                            placeholder="Masukkan nomor telepon"
                                            value="{{ old('telepon', auth()->user()->telepon) }}">
                                    </div>
                                </div>

                                
                            </div>

                            <div class="mt-6 flex justify-end">
                                <button type="submit"
                                    class="btn-primary inline-flex items-center px-5 py-2.5 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Change Password Form -->
                <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-100/50 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100/80 bg-gradient-to-r from-gray-50/50 to-white/50">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-lock text-primary-500 mr-2"></i>
                            Ubah Kata Sandi
                        </h3>
                    </div>
                    <div class="px-6 py-6">
                        <form action="{{ route('password.update', Auth::user()->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="space-y-4">
                                <div class="form-group">
                                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">
                                        Kata Sandi Saat Ini <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-key text-gray-400"></i>
                                        </div>
                                        <input type="password" id="current_password" name="current_password" required
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                            placeholder="Masukkan kata sandi saat ini">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">
                                        Kata Sandi Baru <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-lock text-gray-400"></i>
                                        </div>
                                        <input type="password" id="new_password" name="new_password" required
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                            placeholder="Masukkan kata sandi baru">
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Minimal 8 karakter, kombinasi huruf dan angka
                                    </p>
                                </div>

                                <div class="form-group">
                                    <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                                        Konfirmasi Kata Sandi Baru <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-lock text-gray-400"></i>
                                        </div>
                                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" required
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                            placeholder="Konfirmasi kata sandi baru">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end">
                                <button type="submit"
                                    class="btn-primary inline-flex items-center px-5 py-2.5 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                    <i class="fas fa-key mr-2"></i> Ubah Kata Sandi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Preview image before upload
        document.getElementById('foto_profil').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.querySelector('.rounded-full').src = event.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection