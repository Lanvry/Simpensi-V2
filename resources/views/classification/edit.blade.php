@extends('components.layout')

@section('title', 'Edit Klasifikasi')

@section('content')
    <!-- Page Header -->
    <div class="bg-white/80 blur-bg border-b border-gray-100">
        <div class="px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
            <div class="py-8 md:flex md:items-center md:justify-between">
                <div class="flex-1 min-w-0">
                    <h1 class="text-3xl font-bold text-gray-900">
                        Edit Klasifikasi
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Isi form berikut untuk menambahkan Klasifikasi
                    </p>
                </div>
                <div class="mt-6 flex md:mt-0 md:ml-4 space-x-3">
                    <a href="{{ route('classification.index') }}"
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
                        <i class="fas fa-layer-group text-white text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Form Edit Klasifikasi Surat
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Lengkapi semua field yang diperlukan
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="px-6 py-6 sm:p-6">
                <form action="{{ route('classification.update', $classification->id) }}" method="POST">
                    @method('PUT')
                    @csrf
                    
                    <div class="space-y-6">
                        <!-- Nama Bidang Field -->
                        <div class="form-group">
                            <label for="kode" class="block text-sm font-medium text-gray-700 mb-1">
                                Kode Klasifikasi <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-building text-gray-400"></i>
                                </div>
                                <input type="tel" id="kode" name="kode" required value="{{ $classification->kode }}"
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan kode klasifikasi">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                Contoh: 001, 002, 003, dst. Gunakan angka untuk kode klasifikasi.
                            </p>
                        </div>
                        <div class="form-group">
                            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Klasifikasi <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-building text-gray-400"></i>
                                </div>
                                <input type="text" id="nama" name="nama" required value="{{ $classification->nama }}"
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan nama klasifikasi">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                Contoh: Administrasi Umum, Keuangan, Humas, dll.
                            </p>
                        </div>
                        <div class="form-group">
                            <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">
                                Keterangan Klasifikasi <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-building text-gray-400"></i>
                                </div>
                                <textarea type="text" id="keterangan" name="keterangan" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan keterangan klasifikasi">{{ $classification->kode }}</textarea>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                Tuliskan deskripsi singkat mengenai klasifikasi ini, misalnya tujuan, ruang lingkup, atau informasi penting lainnya.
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
                                <i class="fas fa-save mr-2.5"></i> Simpan Klasifikasi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection