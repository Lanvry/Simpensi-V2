@extends('components.layout')

@section('title', 'Detail Surat Masuk')

@section('content')
    <!-- Page Header -->
    <div class="bg-white/80 blur-bg border-b border-gray-100">
        <div class="px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
            <div class="py-8">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">
                            Detail Surat Masuk
                        </h1>
                        <p class="mt-2 text-sm text-gray-500">
                            Informasi lengkap surat masuk
                        </p>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('incoming.index') }}"
                            class="inline-flex items-center px-4 py-2.5 border border-gray-200 rounded-xl shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-150 ease-in-out">
                            <i class="fas fa-arrow-left mr-2.5 text-gray-500"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Letter Detail Section -->
    <div class="mt-8 px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-100/50 overflow-hidden">
            <!-- Letter Header -->
            <div class="px-6 py-5 border-b border-gray-100/80 bg-gradient-to-r from-gray-50/50 to-white/50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">Pengirim : <span
                                class="font-normal">{{ $letter->pengirim }}</span></h2>
                        <div class="mt-2 flex flex-wrap items-center gap-4">
                            <div class="flex items-center text-sm text-gray-500">
                                <p class="font-semibold mr-[5px]">Kode Surat : </p>
                                <span>{{ $letter->nomor_surat }}</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <p class="font-semibold mr-[5px]">Penerima : </p>
                                <span>{{ $letter->penerima }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-calendar-day mr-1"></i>
                            {{ \Carbon\Carbon::parse($letter->tanggal_surat)->translatedFormat('d F Y') }}
                        </div>
                        @if($letter->responded != "0")
                            <a href="{{ route('reply.index', $letter->id) }}"
                                class="btn-primary inline-flex items-center px-4 py-2 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                <i class="fas fa-eye mr-2"></i> Lihat Balasan
                            </a>
                        @else
                            <a href="{{ route('reply.create', $letter->id) }}"
                                class="btn-primary inline-flex items-center px-4 py-2 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                <i class="fas fa-reply mr-2"></i> Balas
                            </a>
                        @endif
                        <div class="relative">
                            <button id="letter-actions"
                                class="p-2 rounded-xl text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div id="actions-dropdown"
                                class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10 border border-gray-200">
                                <div class="py-1">
                                    <a href="{{ route('incoming.edit', $letter->id) }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-edit mr-2 text-blue-500"></i> Edit
                                    </a>
                                    <form id="delete" action="{{ route('incoming.destroy', $letter->id) }}" method="POST"
                                        class="block w-full">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete()"
                                            class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            <i class="fas fa-trash mr-2 text-red-500"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Letter Content -->
            <div class="px-6 py-6">
                <!-- Perihal Section -->
                <div class="border-b border-gray-200 pb-4 mb-4">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Perihal</h3>
                    <p class="text-gray-700">{{ $letter->keterangan ?? '-' }}</p>
                </div>

                <!-- Lampiran Section -->
                <div class="border-b border-gray-200 pb-4 mb-4">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">Lampiran</h3>
                        @if($letter->lampiran)
                            <a href="{{url('/storage/'.$letter->lampiran) }}" target="_blank"
                                class="inline-flex items-center px-3 py-1.5 border border-gray-200 rounded-lg text-sm font-medium text-primary-600 bg-white hover:bg-gray-50">
                                <i class="fas fa-download mr-2"></i> Unduh
                            </a>
                        @endif
                    </div>
                    <div class="mt-2">
                        @if($letter->lampiran)
                            <div class="inline-flex items-center px-3 py-2 bg-gray-50 rounded-lg">
                                <i class="fas fa-paperclip text-gray-500 mr-2"></i>
                                <span class="text-sm text-gray-700">{{ basename($letter->lampiran) }}</span>
                            </div>
                        @else
                            <p class="text-gray-500">Tidak ada lampiran</p>
                        @endif
                    </div>
                </div>

                <!-- Detail Section -->
                <div class="bg-gray-50 rounded-xl p-4">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle text-primary-500 mr-2"></i>
                        Detail Surat
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Tanggal Surat</h4>
                            <p class="mt-1 text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($letter->tanggal_surat)->translatedFormat('d F Y') }}

                            </p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Tanggal Diterima</h4>
                            <p class="mt-1 text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($letter->tanggal_terima)->translatedFormat('d F Y') }}
                            </p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Nomor Surat</h4>
                            <p class="mt-1 text-sm text-gray-900">{{ $letter->nomor_surat }}</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Kode Klasifikasi</h4>
                            <p class="mt-1 text-sm text-gray-900">{{ $letter->klasifikasi_kode }} |
                                {{$letter->classification->nama}}
                            </p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Penerima</h4>
                            <p class="mt-1 text-sm text-gray-900">{{ $letter->penerima }}</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Pengirim</h4>
                            <p class="mt-1 text-sm text-gray-900">{{ $letter->pengirim }}</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Dibuat pada</h4>
                            <p class="mt-1 text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($letter->created_at)->translatedFormat('d F Y') }}
                            </p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Terakhir diupdate</h4>
                            <p class="mt-1 text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($letter->updated_at)->translatedFormat('d F Y') }}

                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Toggle actions dropdown
            const actionsBtn = document.getElementById('letter-actions');
            const actionsDropdown = document.getElementById('actions-dropdown');

            actionsBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                actionsDropdown.classList.toggle('hidden');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function () {
                actionsDropdown.classList.add('hidden');
            });
        });

        function confirmDelete() {
            Swal.fire({
                title: 'Hapus Surat Masuk?',
                text: "Anda yakin ingin menghapus surat masuk ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.querySelector('#delete').submit();
                }
            });
        }
    </script>
@endsection