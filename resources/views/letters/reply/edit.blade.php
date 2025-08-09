@extends('components.layout')

@section('title', 'Edit Surat Balasan')

@section('content')
    <!-- Page Header -->
    <div class="bg-white/80 blur-bg border-b border-gray-100">
        <div class="px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
            <div class="py-8 md:flex md:items-center md:justify-between">
                <div class="flex-1 min-w-0">
                    <h1 class="text-3xl font-bold text-gray-900">
                        Edit Surat Balasan
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Perbarui data Surat Balasan
                    </p>
                </div>
                <div class="mt-6 flex md:mt-0 md:ml-4 space-x-3">
                    <a href="{{ route('outgoing.index') }}"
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
                        <i class="fas fa-envelope text-white text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Form Edit Surat Balasan
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Perbarui field yang diperlukan
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="px-6 py-6 sm:p-6">
                <form action="{{ route('reply.update', $reply->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <!-- Pengirim Field -->
                        <div class="form-group">
                            <label for="pengirim" class="block text-sm font-medium text-gray-700 mb-1">
                                Pengirim <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-users text-gray-400"></i>
                                </div>
                                <select id="pengirim" name="pengirim" {{ Auth::user()->role ? 'disabled' : '' }}
                                    class="block w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm appearance-none">
                                    <option value="">Pilih Pengirim</option>
                                    @foreach($bidangs as $bidang)
                                        <option value="{{ $bidang->nama_bidang }}" {{ old('pengirim', auth()->user()->bidang) == $bidang->nama_bidang ? 'selected' : '' }}>
                                            {{ $bidang->nama_bidang }}
                                        </option>
                                    @endforeach
                                </select>

                                {{-- Hidden input agar tetap terkirim saat select disabled --}}
                                @if(Auth::user()->role)
                                    <input type="hidden" name="pengirim" value="{{ auth()->user()->bidang }}">
                                @endif

                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Penerima Field -->
                        <div class="form-group">
                            <label for="penerima" class="block text-sm font-medium text-gray-700 mb-1">
                                Penerima <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                                <input type="text" id="penerima" name="penerima" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan penerima surat" value="{{ old('penerima', $reply->penerima) }}">
                            </div>
                        </div>

                        <!-- Nomor Agenda Field -->
                        <div class="form-group">
                            <label for="nomor_agenda" class="block text-sm font-medium text-gray-700 mb-1">
                                Nomor Agenda <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-hashtag text-gray-400"></i>
                                </div>
                                <input type="text" id="nomor_agenda" name="nomor_agenda" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan nomor agenda"
                                    value="{{ old('nomor_agenda', $reply->nomor_agenda) }}">
                            </div>
                        </div>

                        <!-- Nomor Surat Field -->
                        <div class="form-group">
                            <label for="nomor_surat" class="block text-sm font-medium text-gray-700 mb-1">
                                Nomor Surat <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-hashtag text-gray-400"></i>
                                </div>
                                <input type="text" id="nomor_surat" name="nomor_surat" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan nomor surat"
                                    value="{{ old('nomor_surat', $reply->nomor_surat) }}">
                            </div>
                        </div>

                        <!-- Tanggal Surat Field -->
                        <div class="form-group">
                            <label for="tanggal_surat" class="block text-sm font-medium text-gray-700 mb-1">
                                Tanggal Surat <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-calendar-day text-gray-400"></i>
                                </div>
                                <input type="date" id="tanggal_surat" name="tanggal_surat" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    value="{{ old('tanggal_surat', \Carbon\Carbon::parse($reply->tanggal_surat)->format('Y-m-d')) }}">
                            </div>
                        </div>

                        <!-- Kode Klasifikasi Field -->
                        <div class="form-group">
                            <label for="kode_klasifikasi" class="block text-sm font-medium text-gray-700 mb-1">
                                Kode Klasifikasi <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-layer-group text-gray-400"></i>
                                </div>
                                <select id="kode_klasifikasi" name="kode_klasifikasi" required
                                    class="block w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm appearance-none">
                                    <option value="">Pilih Kode Klasifikasi</option>
                                    @foreach($classifications as $classification)
                                        <option value="{{ $classification->kode }}" {{ old('kode_klasifikasi', $reply->klasifikasi_kode) == $classification->kode ? 'selected' : '' }}>
                                            {{ $classification->kode }} - {{ $classification->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Keterangan Field -->
                        <div class="form-group">
                            <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">
                                Perihal
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 pt-3 flex items-start pointer-events-none">
                                    <i class="fas fa-align-left text-gray-400"></i>
                                </div>
                                <textarea id="keterangan" name="keterangan" rows="3"
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                                    placeholder="Masukkan keterangan surat">{{ old('keterangan', $reply->keterangan) }}</textarea>
                            </div>
                        </div>

                        <!-- Lampiran Field -->
                        <div class="form-group">
                            <label for="lampiran" class="block text-sm font-medium text-gray-700 mb-1">
                                Lampiran
                            </label>

                            @if($reply->lampiran)
                                <div class="mb-3 flex items-center">
                                    <i class="fas fa-paperclip text-gray-500 mr-2"></i>
                                    <a href="{{ Storage::url($reply->lampiran) }}" target="_blank"
                                        class="text-primary-600 hover:underline">
                                        Lihat lampiran saat ini
                                    </a>
                                    <button type="button" onclick="confirmDeleteAttachment()"
                                        class="ml-3 text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    <input type="hidden" name="delete_lampiran" id="delete_lampiran" value="0">
                                </div>
                            @endif

                            <div class="relative">
                                <div class="flex items-center justify-center w-full">
                                    <label for="lampiran"
                                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-xl cursor-pointer bg-white/70 hover:bg-white/80 transition-all duration-300">
                                        <div class="flex flex-col items-center justify-center pt-5 pb-6 px-4 text-center">
                                            <i class="fas fa-cloud-upload-alt text-2xl text-gray-400 mb-2"></i>
                                            <p class="mb-2 text-sm text-gray-500">
                                                <span class="font-semibold">Klik untuk upload</span> atau drag & drop
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                PDF, DOC, DOCX, JPG, PNG (Max: 5MB)
                                            </p>
                                        </div>
                                        <input id="lampiran" name="lampiran" type="file" class="hidden"
                                            accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    </label>
                                </div>
                            </div>
                            <div id="file-name" class="mt-2 text-sm text-gray-500 hidden">
                                <i class="fas fa-file mr-2"></i><span></span>
                            </div>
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Show selected file name
            document.getElementById('lampiran').addEventListener('change', function (e) {
                const fileNameDiv = document.getElementById('file-name');
                if (this.files.length > 0) {
                    fileNameDiv.querySelector('span').textContent = this.files[0].name;
                    fileNameDiv.classList.remove('hidden');
                } else {
                    fileNameDiv.classList.add('hidden');
                }
            });
        });

        function confirmDeleteAttachment() {
            Swal.fire({
                title: 'Hapus Lampiran?',
                text: "Anda yakin ingin menghapus lampiran ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete_lampiran').value = '1';
                    document.querySelector('[for="lampiran"]').style.marginTop = '0';
                    document.querySelector('[href*="storage"]').parentElement.remove();
                }
            });
        }
    </script>
@endsection