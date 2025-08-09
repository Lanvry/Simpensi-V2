@extends('components.layout')
@section('title', 'Dashboard Surat')

@section('content')
    <!-- Page Header -->
    <div class="bg-white/80 blur-bg border-b border-gray-100">
        <div class="px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
            <div class="py-8 md:flex md:items-center md:justify-between">
                <div class="flex-1 min-w-0">
                    <h1 class="text-3xl font-bold text-gray-900 animate-slide-up">
                        Dashboard Surat
                    </h1>
                    <p class="mt-2 text-sm text-gray-500 animate-slide-up animation-delay-100">Ringkasan
                        lengkap aktivitas surat Anda</p>
                </div>
                <div class="mt-6 flex md:mt-0 md:ml-4 space-x-3">
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" type="button"
                            class="btn-primary inline-flex items-center px-5 py-2.5 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            <i class="fas fa-plus mr-2.5"></i> Buat Surat Baru
                        </button>

                        <div x-show="open" @click.away="open = false"
                            class="absolute right-[-20px] md:right-auto md:left-0 top-0 mt-0 mr-2 md:mr-0 md:ml-0 w-48 bg-white rounded-md shadow-lg py-1 z-[100]">
                            <a href="{{route('incoming.index')}}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-envelope mr-2"></i> Surat Masuk
                            </a>
                            <a href="{{route('outgoing.index')}}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-envelope-open-text mr-2"></i> Surat Keluar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="mt-8 px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Stat Card - Surat Masuk -->
            <div class="card bg-white overflow-hidden rounded-xl p-5 hover:shadow-lg">
                <div class="flex items-start">
                    <div
                        class="flex-shrink-0 rounded-xl p-3 bg-gradient-to-br from-blue-500 to-blue-400 shadow-md stat-icon">
                        <i class="fas fa-envelope-open-text text-white text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Surat Masuk
                            </dt>
                            <dd>
                                <div class="text-2xl font-semibold text-gray-900">
                                    {{$incoming}}
                                </div>
                            </dd>
                        </dl>

                    </div>
                </div>
                <div class="mt-5">
                    <a href="{{route('incoming.index')}}"
                        class="text-sm font-medium text-primary-600 hover:text-primary-800 transition duration-150 inline-flex items-center">
                        Lihat semua surat masuk <i class="fas fa-arrow-right ml-1.5 text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Stat Card - Surat Keluar -->
            <div class="card bg-white overflow-hidden rounded-xl p-5 hover:shadow-lg">
                <div class="flex items-start">
                    <div
                        class="flex-shrink-0 rounded-xl p-3 bg-gradient-to-br from-green-500 to-green-400 shadow-md stat-icon">
                        <i class="fas fa-paper-plane text-white text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Surat Keluar
                            </dt>
                            <dd>
                                <div class="text-2xl font-semibold text-gray-900">
                                    {{$outgoing}}
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
                <div class="mt-5">
                    <a href="{{route('outgoing.index')}}"
                        class="text-sm font-medium text-primary-600 hover:text-primary-800 transition duration-150 inline-flex items-center">
                        Lihat semua surat keluar <i class="fas fa-arrow-right ml-1.5 text-sm"></i>
                    </a>
                </div>
            </div>


        </div>
    </div>



    <!-- Recent Activity -->
    <div class="mt-8 px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-semibold text-gray-900">Aktivitas Terkini</h2>
            <a href="#"
                class="text-sm font-medium text-primary-600 hover:text-primary-800 transition duration-150 inline-flex items-center">
                Lihat riwayat lengkap <i class="fas fa-arrow-right ml-1.5"></i>
            </a>
        </div>
        <div class="card bg-white overflow-hidden rounded-xl hover:shadow-lg">
            <ul class="divide-y divide-gray-100">
                @foreach($activities as $activity)
                    <li class="activity-item">
                        <a href="{{ $activity['type'] === 'incoming' ? route('incoming.show', $activity['id']) : route('outgoing.show', $activity['id']) }}"
                            class="block px-5 py-5 hover:bg-gray-50/50">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center min-w-0">
                                    <div class="flex-shrink-0 bg-{{ $activity['color'] }}-100 rounded-lg p-2.5">
                                        <i class="fas fa-{{ $activity['icon'] }} text-{{ $activity['color'] }}-600 text-lg"></i>
                                    </div>
                                    <div class="ml-4 min-w-0">
                                        @php
                                            $jenisMap = [
                                                'outgoing' => 'Surat Keluar',
                                                'incoming' => 'Surat Masuk',
                                            ];
                                        @endphp
                                        <p class="text-sm font-medium text-gray-900 truncate">
                                            {{ $jenisMap[$activity['type']] ?? $activity['type'] }}</p>
                                        <p class="text-sm font-medium text-gray-900 truncate">
                                            {{ $activity['title'] }}
                                        </p>
                                        <p class="text-sm text-gray-500 truncate mt-1">
                                            <i class="fas fa-user mr-1.5 text-gray-400"></i>
                                            {{ $activity['sender'] }} • <i class="fas fa-calendar-alt mr-1.5 text-gray-400"></i>
                                            {{ $activity['date'] }}
                                        </p>
                                    </div>
                                </div>
                                <div class="ml-2 flex-shrink-0 flex flex-col items-end">
                                    <p
                                        class="status-badge px-2.5 py-1 inline-flex text-xs leading-4 font-semibold rounded-full bg-{{ $activity['status_color'] }}-100 text-{{ $activity['status_color'] }}-800 mb-1.5">
                                        {{ $activity['status'] }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        <i class="fas fa-clock mr-1"></i> {{ $activity['time_ago'] }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="px-5 py-3 bg-gray-50/50 border-t border-gray-100 text-center">
                <a href="#"
                    class="text-sm font-medium text-primary-600 hover:text-primary-800 transition duration-150 inline-flex items-center">
                    Muat lebih banyak <i class="fas fa-chevron-down ml-1.5"></i>
                </a>
            </div>
        </div>
    </div>
@endsection