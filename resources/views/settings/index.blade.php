@extends('components.layout')

@section('title', 'Pengaturan Website')

@section('content')
    <!-- Page Header -->
    <div class="bg-white/80 blur-bg border-b border-gray-100">
        <div class="px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
            <div class="py-8 md:flex md:items-center md:justify-between">
                <div class="flex-1 min-w-0">
                    <h1 class="text-3xl font-bold text-gray-900">
                        Pengaturan Website
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Kelola informasi dan identitas sekolah
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Settings Section -->
    <div class="mt-8 px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-100/50 overflow-hidden">
            <!-- Settings Header -->
            <div class="px-6 py-5 border-b border-gray-100/80 bg-gradient-to-r from-gray-50/50 to-white/50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-cog text-primary-500 mr-2"></i>
                    Identitas Sekolah
                </h3>
            </div>

            <!-- Settings Content -->
            <div class="px-6 py-6">
                @if(session('message'))
                    <div class="alert alert-{{ session('icon') }} mb-4 rounded-xl px-4 py-3">
                        <div class="flex items-center">
                            <i
                                class="fas fa-{{ session('icon') == 'success' ? 'check-circle' : 'exclamation-triangle' }} mr-2"></i>
                            {{ session('message') }}
                        </div>
                    </div>
                @endif

                <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <!-- Logo Sekolah -->
                        <div class="form-group md:col-span-2">
                            <label for="school_logo" class="block text-sm font-medium text-gray-700 mb-1">
                                Logo Sekolah
                            </label>
                            <div class="flex items-center space-x-6">
                                <div class="shrink-0">
                                    @if($settings->school_logo ?? false)
                                        <img id="logo-preview" class="h-24 w-24 object-contain border rounded-lg"
                                            src="{{ url('/storage/' . $settings->school_logo) }}" alt="Logo Sekolah">
                                    @else
                                        <div id="logo-preview"
                                            class="h-24 w-24 flex items-center justify-center bg-gray-100 border rounded-lg text-gray-400">
                                            <i class="fas fa-school text-3xl"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="w-full">
                                    <input type="file" id="school_logo" name="school_logo"
                                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                                    <p class="mt-1 text-xs text-gray-500">
                                        Format: JPEG, PNG (Maks: 2MB)
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Nama Sekolah -->
                        <div class="form-group">
                            <label for="school_name" class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Sekolah <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-school text-gray-400"></i>
                                </div>
                                <input type="text" id="school_name" name="school_name" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan nama sekolah"
                                    value="{{ old('school_name', $settings->school_name ?? '') }}">
                            </div>
                            @error('school_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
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
                                    placeholder="Masukkan email sekolah" value="{{ old('email', $settings->email ?? '') }}">
                            </div>
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- NIP -->
                        <div class="form-group">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                NIP <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-phone-alt text-gray-400"></i>
                                </div>
                                <input type="tel" id="phone" name="phone" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan nomor NIP" value="{{ old('phone', $settings->phone ?? '') }}">
                            </div>
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Website -->
                        <div class="form-group">
                            <label for="website" class="block text-sm font-medium text-gray-700 mb-1">
                                Website <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-globe text-gray-400"></i>
                                </div>
                                <input type="url" id="website" name="website" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan alamat website"
                                    value="{{ old('website', $settings->website ?? '') }}">
                            </div>
                            @error('website')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kepala Sekolah -->
                        <div class="form-group">
                            <label for="Kepala Sekolah" class="block text-sm font-medium text-gray-700 mb-1">
                                Kepala Sekolah <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input type="text" id="kepalasekolah" name="kepala_sekolah" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan Kepala Sekolah"
                                    value="{{ old('kepala_sekolah', $settings->kepala_sekolah ?? '') }}">
                            </div>
                            @error('kepala_sekolah')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- NIP -->
                        <div class="form-group">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                NIP <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-phone-alt text-gray-400"></i>
                                </div>
                                <input type="tel" id="nip" name="nip" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan nomor NIP" value="{{ old('nip', $settings->nip ?? '') }}">
                            </div>
                            @error('nip')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="form-group md:col-span-2">
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                                Alamat (Jalan) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 pt-3 flex items-start pointer-events-none">
                                    <i class="fas fa-map-marker-alt text-gray-400"></i>
                                </div>
                                <textarea id="address" name="address" rows="3" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan alamat lengkap sekolah">{{ old('address', $settings->address ?? '') }}</textarea>
                            </div>
                            @error('address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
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
    </div>

    <script>
        // Preview logo before upload
        document.getElementById('school_logo').addEventListener('change', function (e) {
            const file = e.target.files[0];
            const preview = document.getElementById('logo-preview');

            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    preview.innerHTML = '';
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.className = 'h-24 w-24 object-contain border rounded-lg';
                    preview.appendChild(img);
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection