@extends('components.layout')

@section('title', 'Edit Pengguna')

@section('content')
    <!-- Page Header -->
    <div class="bg-white/80 blur-bg border-b border-gray-100">
        <div class="px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
            <div class="py-8 md:flex md:items-center md:justify-between">
                <div class="flex-1 min-w-0">
                    <h1 class="text-3xl font-bold text-gray-900">
                        Edit Pengguna
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Perbarui data pengguna berikut
                    </p>
                </div>
                <div class="mt-6 flex md:mt-0 md:ml-4 space-x-3">
                    <a href="{{ route('users.index') }}"
                        class="inline-flex items-center px-4 py-2.5 border border-gray-200 rounded-xl shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-150 ease-in-out">
                        <i class="fas fa-arrow-left mr-2.5 text-gray-500"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="mt-8 px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-100/50 overflow-hidden">
            <!-- Form Header -->
            <div class="px-6 py-5 border-b border-gray-100/80 bg-gradient-to-r from-gray-50/50 to-white/50">
                <div class="flex items-center">
                    <div class="flex-shrink-0 rounded-xl p-3 bg-gradient-to-br from-primary-500 to-primary-400 shadow-md">
                        <i class="fas fa-user-edit text-white text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Form Edit Pengguna
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Perbarui field yang diperlukan
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="px-6 py-6 sm:p-6">
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <!-- Nama Lengkap Field -->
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
                                    value="{{ old('name', $user->name) }}">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                Contoh: John Doe, Jane Smith, dll.
                            </p>
                        </div>

                        <!-- Telepon Field -->
                        <div class="form-group">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                Nomor Telepon <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-phone text-gray-400"></i>
                                </div>
                                <input type="tel" id="phone" name="phone" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan nomor telepon"
                                    value="{{ old('phone', $user->phone) }}">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                Contoh: 085*********
                            </p>
                        </div>

                        <!-- Email Field -->
                        <div class="form-group">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                Alamat Email <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input type="email" id="email" name="email" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan alamat email"
                                    value="{{ old('email', $user->email) }}">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                Contoh: user@example.com
                            </p>
                        </div>

                        <!-- Bidang Field -->
                        <div class="form-group">
                            <label for="bidang" class="block text-sm font-medium text-gray-700 mb-1">
                                Bidang <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user-tag text-gray-400"></i>
                                </div>
                                <select id="bidang" name="bidang" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm appearance-none">
                                    <option value="">Pilih Bidang</option>
                                    @foreach ($bidangs as $bidang)
                                        <option value="{{ $bidang->nama_bidang }}" 
                                            {{ old('bidang', $user->bidang) == $bidang->nama_bidang ? 'selected' : '' }}>
                                            {{ $bidang->nama_bidang }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                Pilih bidang pengguna dalam sistem
                            </p>
                        </div>

                        <!-- Status Aktif -->
                        <div class="form-group">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Status Akun
                            </label>
                            <div class="mt-2">
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" 
                                        class="sr-only peer" 
                                        {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                                    <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600"></div>
                                    <span class="ms-3 text-sm font-medium text-gray-700">
                                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </label>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                Nonaktifkan untuk menonaktifkan akun pengguna
                            </p>
                        </div>

                        <!-- Reset Password -->
                        <div class="form-group">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Reset Password
                            </label>
                            <div class="mt-2">
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="reset_password" value="1" 
                                        class="form-checkbox h-4 w-4 text-primary-600 transition duration-150 ease-in-out rounded border-gray-300 focus:ring-primary-500">
                                    <span class="ml-2 text-sm text-gray-700">
                                        Reset password pengguna
                                    </span>
                                </label>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                Centang untuk mereset password ke default (password123)
                            </p>
                        </div>

                        <!-- Form Actions -->
                        <div class="pt-6 border-t border-gray-100 flex justify-end space-x-3">
                            <button type="reset"
                                class="inline-flex items-center px-4 py-2.5 border border-gray-200 rounded-xl shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-150 ease-in-out">
                                <i class="fas fa-undo mr-2 text-gray-500"></i> Reset
                            </button>
                            <button type="submit"
                                class="btn-primary inline-flex items-center px-5 py-2.5 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                <i class="fas fa-save mr-2.5"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection