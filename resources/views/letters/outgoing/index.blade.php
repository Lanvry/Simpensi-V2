@extends('components.layout')

@section('title', 'Manajemen Surat Keluar')

@section('content')
    <!-- Page Header -->
    <div class="bg-white/80 blur-bg border-b border-gray-100">
        <div class="px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
            <div class="py-8 md:flex md:items-center md:justify-between">
                <div class="flex-1 min-w-0">
                    <h1 class="text-3xl font-bold text-gray-900">
                        Manajemen Surat Keluar
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Kelola data Surat Keluar di organisasi Anda
                    </p>
                </div>
                <div class="mt-6 flex md:mt-0 md:ml-4 space-x-3">
                    <a href="{{ route('outgoing.create') }}"
                        class="btn-primary inline-flex items-center px-5 py-2.5 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <i class="fas fa-plus mr-2.5"></i> Tambah Surat Keluar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="mt-6 px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-100/50 overflow-hidden p-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <!-- Date Range Filter - Takes 5 columns on medium screens -->
                <div class="md:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="start-date" class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar-alt text-gray-400"></i>
                            </div>
                            <input type="date" id="start-date"
                                class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm">
                        </div>
                    </div>
                    <div>
                        <label for="end-date" class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar-alt text-gray-400"></i>
                            </div>
                            <input type="date" id="end-date"
                                class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm">
                        </div>
                    </div>
                </div>

                <!-- Filter By - Takes 3 columns on medium screens -->
                <div class="md:col-span-3">
                    <label for="filter-by" class="block text-sm font-medium text-gray-700 mb-1">Filter Berdasarkan</label>
                    <div class="relative">
                        <select id="filter-by"
                            class="block w-full pl-4 pr-10 py-3 border border-gray-200 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm appearance-none">
                            <option value="tanggal_surat">Tanggal Surat</option>
                            <option value="tanggal_diterima">Tanggal Diterima</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons - Takes 4 columns on medium screens -->
                <div class="md:col-span-4 grid grid-cols-3 gap-3">
                    <button id="filter-btn"
                        class="btn-primary inline-flex items-center justify-center px-4 py-3 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors duration-200">
                        <i class="fas fa-filter mr-2"></i> Filter
                    </button>
                    <button id="reset-filter-btn"
                        class="inline-flex items-center justify-center px-4 py-3 border border-gray-200 rounded-xl shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors duration-200">
                        <i class="fas fa-undo mr-2"></i> Reset
                    </button>
                    <button id="print-btn"
                        class="inline-flex items-center justify-center px-4 py-3 border border-gray-200 rounded-xl shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors duration-200">
                        <i class="fas fa-print mr-2"></i> Cetak
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table Section -->
    <div class="mt-8 px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-100/50 overflow-hidden">
            <!-- Header Card -->
            <div class="px-6 py-5 border-b border-gray-100/80 bg-gradient-to-r from-gray-50/50 to-white/50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <!-- Search Input -->
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i
                                class="fas fa-search text-gray-400 group-focus-within:text-primary-500 transition-colors duration-200"></i>
                        </div>
                        <input id="search-input"
                            class="block w-full sm:w-80 pl-12 pr-4 py-3 border border-gray-200/80 rounded-xl leading-5 bg-white/70 backdrop-blur-sm placeholder-gray-400 focus:outline-none focus:placeholder-gray-500 focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 text-sm transition-all duration-300 hover:bg-white/80 hover:shadow-sm"
                            placeholder="Cari Surat Keluar..." type="search">
                    </div>

                    <!-- Controls -->
                    <div class="flex items-center space-x-3">
                        <div class="relative group">
                            <select id="length-change"
                                class="appearance-none bg-white/80 backdrop-blur-sm border border-gray-200/80 rounded-xl pl-4 pr-10 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 shadow-sm hover:bg-white/90 hover:shadow-md transition-all duration-300 cursor-pointer">
                                <option value="5">5 per halaman</option>
                                <option value="10" selected>10 per halaman</option>
                                <option value="25">25 per halaman</option>
                                <option value="50">50 per halaman</option>
                            </select>
                            <div
                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 group-hover:text-gray-600">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                        <button id="refresh-btn"
                            class="p-3 rounded-xl text-gray-500 hover:text-primary-600 hover:bg-primary-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500/50 transition-all duration-300 group">
                            <i class="fas fa-sync-alt group-hover:rotate-180 transition-transform duration-500"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Table Container -->
            <div class="overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full" id="data-table">
                        <thead>
                            <tr class="bg-gradient-to-r from-gray-50 to-gray-100/50 border-b border-gray-200/50">
                                <th scope="col"
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <span>Nomor Agenda</span>
                                    </div>
                                </th>
                                <th scope="col"
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-building text-primary-500"></i>
                                        <span>Nomor Surat</span>
                                    </div>
                                </th>
                                <th scope="col"
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-building text-primary-500"></i>
                                        <span>Pengirim</span>
                                    </div>
                                </th>
                                <th scope="col"
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-calendar text-primary-500"></i>
                                        <span>Penerima</span>
                                    </div>
                                </th>
                                <th scope="col"
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-calendar-check text-primary-500"></i>
                                        <span>Tanggal Surat</span>
                                    </div>
                                </th>

                            </tr>
                        </thead>
                        <tbody class="bg-white/50 backdrop-blur-sm divide-y divide-gray-100/80" id="table-body">
                            <!-- Data rows will be inserted here by JavaScript -->
                        </tbody>
                    </table>

                    <!-- Empty State -->
                    <div id="empty-state" class="hidden px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center space-y-4">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-inbox text-2xl text-gray-400"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-900">Tidak ada data</h3>
                                <p class="text-sm text-gray-500 mt-1">Belum ada Surat Keluar yang ditemukan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Footer -->
            <div
                class="px-6 py-4 bg-gradient-to-r from-gray-50/50 to-white/50 border-t border-gray-100/80 flex flex-col sm:flex-row items-center justify-between">
                <div class="text-sm text-gray-600 mb-4 sm:mb-0">
                    <span class="font-medium">Total:</span>
                    <span id="total-count"
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800">
                        0 Surat Keluar
                    </span>
                </div>

                <!-- Pagination -->
                <div class="flex items-center space-x-4">
                    <div class="text-sm text-gray-500 hidden sm:block">
                        <span id="page-info">Halaman 1 dari 1</span>
                    </div>
                    <div class="flex space-x-1">
                        <button id="prev-page"
                            class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <div id="page-numbers" class="flex space-x-1">
                            <!-- Page numbers will be inserted here -->
                        </div>
                        <button id="next-page"
                            class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Sample data - in a real app this would come from your backend
            const allData = [
                @foreach($letters as $letter)
                                                                                {
                        id: {{$letter->id}},
                        nomor_agenda: "{{$letter->nomor_agenda}}",
                        nomor_surat: "{{$letter->nomor_surat}}",
                        pengirim: "{{$letter->pengirim}}",
                        penerima: "{{$letter->penerima}}",
                        tanggal_surat: "{{$letter->tanggal_surat}}",
                    },
                @endforeach
                                    ];

            // DOM elements
            const tableBody = document.getElementById('table-body');
            const emptyState = document.getElementById('empty-state');
            const searchInput = document.getElementById('search-input');
            const lengthSelect = document.getElementById('length-change');
            const refreshBtn = document.getElementById('refresh-btn');
            const prevPageBtn = document.getElementById('prev-page');
            const nextPageBtn = document.getElementById('next-page');
            const pageNumbers = document.getElementById('page-numbers');
            const pageInfo = document.getElementById('page-info');
            const totalCount = document.getElementById('total-count');

            // Filter elements
            const startDateInput = document.getElementById('start-date');
            const endDateInput = document.getElementById('end-date');
            const filterBySelect = document.getElementById('filter-by');
            const filterBtn = document.getElementById('filter-btn');
            const resetFilterBtn = document.getElementById('reset-filter-btn');
            const printBtn = document.getElementById('print-btn');

            // State variables
            let currentPage = 1;
            let itemsPerPage = 10;
            let filteredData = [...allData];
            let activeFilters = {
                startDate: null,
                endDate: null,
                filterBy: 'tanggal_surat'
            };

            // Initialize the table
            function initTable() {
                renderTable();
                updatePagination();
                updateTotalCount();
            }

            // Render table rows
            function renderTable() {
                const startIndex = (currentPage - 1) * itemsPerPage;
                const endIndex = startIndex + itemsPerPage;
                const paginatedData = filteredData.slice(startIndex, endIndex);

                tableBody.innerHTML = '';

                if (paginatedData.length === 0) {
                    emptyState.classList.remove('hidden');
                    document.getElementById('data-table').classList.add('hidden');
                    return;
                }

                emptyState.classList.add('hidden');
                document.getElementById('data-table').classList.remove('hidden');

                paginatedData.forEach(item => {
                    const row = document.createElement('tr');
                    row.className = 'hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-primary-50/30 transition-all duration-300 group';
                    row.innerHTML = `
                                                        <td class="px-6 py-5">
                                                            <div class="flex items-center">
                                                                <div class="w-8 h-8 bg-gradient-to-br from-primary-100 to-primary-200 rounded-full flex items-center justify-center">
                                                                    <a  class="text-sm font-semibold text-primary-700">${item.nomor_agenda}</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="px-6 py-5">
                                                            <div class="flex items-center">
                                                                <div class="text-sm font-semibold text-gray-900 group-hover:text-primary-700 transition-colors">
                                                                   <a href="{{url('letters/outgoing/${item.id}')}}"> ${item.nomor_surat} </a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="px-6 py-5">
                                                            <div class="flex items-center">
                                                                <div class="text-sm font-semibold text-gray-900 group-hover:text-primary-700 transition-colors">
                                                                    ${item.pengirim}
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="px-6 py-5">
                                                            <div class="flex items-center">
                                                                <div class="text-sm font-semibold text-gray-900 group-hover:text-primary-700 transition-colors">
                                                                    ${item.penerima}
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="px-6 py-5">
                                                            <div class="flex items-center">
                                                                <div class="text-sm font-semibold text-gray-900 group-hover:text-primary-700 transition-colors">
                                                                    ${item.tanggal_surat}
                                                                </div>
                                                            </div>
                                                        </td>

                                                    `;
                    tableBody.appendChild(row);
                });
            }

            // Update pagination controls
            function updatePagination() {
                const totalPages = Math.ceil(filteredData.length / itemsPerPage);

                // Update page info
                pageInfo.textContent = `Halaman ${currentPage} dari ${totalPages}`;

                // Update buttons state
                prevPageBtn.disabled = currentPage === 1;
                nextPageBtn.disabled = currentPage === totalPages;

                // Update page numbers
                pageNumbers.innerHTML = '';

                const maxVisiblePages = 5;
                let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
                let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

                if (endPage - startPage + 1 < maxVisiblePages) {
                    startPage = Math.max(1, endPage - maxVisiblePages + 1);
                }

                // Previous ellipsis
                if (startPage > 1) {
                    const ellipsis = document.createElement('span');
                    ellipsis.className = 'px-3 py-1 text-gray-500';
                    ellipsis.textContent = '...';
                    pageNumbers.appendChild(ellipsis);
                }

                // Page numbers
                for (let i = startPage; i <= endPage; i++) {
                    const pageBtn = document.createElement('button');
                    pageBtn.className = `px-3 py-1 rounded-lg ${i === currentPage ? 'bg-primary-500 text-white' : 'text-gray-700 hover:bg-gray-100'}`;
                    pageBtn.textContent = i;
                    pageBtn.addEventListener('click', () => {
                        currentPage = i;
                        renderTable();
                        updatePagination();
                    });
                    pageNumbers.appendChild(pageBtn);
                }

                // Next ellipsis
                if (endPage < totalPages) {
                    const ellipsis = document.createElement('span');
                    ellipsis.className = 'px-3 py-1 text-gray-500';
                    ellipsis.textContent = '...';
                    pageNumbers.appendChild(ellipsis);
                }
            }

            // Update total count
            function updateTotalCount() {
                totalCount.textContent = `${filteredData.length} Surat Keluar`;
            }

            // Filter data based on search input
            function filterData() {
                const searchTerm = searchInput.value.toLowerCase();

                if (searchTerm === '') {
                    filteredData = [...allData];
                } else {
                    filteredData = allData.filter(item =>
                        (item.nomor_agenda ?? '').toLowerCase().includes(searchTerm) ||
                        (item.nomor_surat ?? '').toLowerCase().includes(searchTerm) ||
                        (item.pengirim ?? '').toLowerCase().includes(searchTerm) ||
                        (item.penerima ?? '').toLowerCase().includes(searchTerm) ||
                        (item.tanggal_surat ?? '').toLowerCase().includes(searchTerm)
                    );
                }

                // Apply date filters if they exist
                if (activeFilters.startDate || activeFilters.endDate) {
                    applyDateFilter();
                }

                // Reset to first page when filtering
                currentPage = 1;
                renderTable();
                updatePagination();
                updateTotalCount();
            }

            // Apply date range filter
            function applyDateFilter() {
                const { startDate, endDate, filterBy } = activeFilters;

                if (!startDate && !endDate) return;

                filteredData = filteredData.filter(item => {
                    const itemDate = new Date(item[filterBy]);
                    let startCondition = true;
                    let endCondition = true;

                    if (startDate) {
                        const filterStartDate = new Date(startDate);
                        startCondition = itemDate >= filterStartDate;
                    }

                    if (endDate) {
                        const filterEndDate = new Date(endDate);
                        endCondition = itemDate <= filterEndDate;
                    }

                    return startCondition && endCondition;
                });
            }

            // Event listeners
            searchInput.addEventListener('input', filterData);

            lengthSelect.addEventListener('change', function () {
                itemsPerPage = parseInt(this.value);
                currentPage = 1;
                renderTable();
                updatePagination();
            });

            refreshBtn.addEventListener('click', function () {
                const icon = this.querySelector('i');
                icon.classList.add('fa-spin');

                // Simulate refresh
                setTimeout(() => {
                    searchInput.value = '';
                    filteredData = [...allData];
                    currentPage = 1;
                    renderTable();
                    updatePagination();
                    updateTotalCount();
                    icon.classList.remove('fa-spin');
                }, 800);
            });

            prevPageBtn.addEventListener('click', function () {
                if (currentPage > 1) {
                    currentPage--;
                    renderTable();
                    updatePagination();
                }
            });

            nextPageBtn.addEventListener('click', function () {
                const totalPages = Math.ceil(filteredData.length / itemsPerPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    renderTable();
                    updatePagination();
                }
            });

            // Filter button event
            filterBtn.addEventListener('click', function () {
                activeFilters = {
                    startDate: startDateInput.value,
                    endDate: endDateInput.value,
                    filterBy: filterBySelect.value
                };

                filteredData = [...allData];
                filterData();
            });

            // Reset filter button
            resetFilterBtn.addEventListener('click', function () {
                startDateInput.value = '';
                endDateInput.value = '';
                filterBySelect.value = 'tanggal_surat';
                activeFilters = {
                    startDate: null,
                    endDate: null,
                    filterBy: 'tanggal_surat'
                };

                filteredData = [...allData];
                filterData();
            });

            // Print button
            printBtn.addEventListener('click', async function () {
                try {
                    // Fetch school data first
                    const response = await fetch('{{url("/schools")}}');
                    const schoolData = await response.json();

                    // Get current filtered data
                    const printData = filteredData.map(item => ({
                        'No. Surat': item.nomor_surat,
                        'Pengirim': item.pengirim,
                        'Penerima': item.penerima,
                        'Tanggal Surat': item.tanggal_surat,
                        'Kode Klasifikasi': item.kode_klasifikasi
                    }));

                    // Open print window
                    const printWindow = window.open('', '_blank');

                    // Generate HTML with dynamic school data
                    printWindow.document.write(`
                <!DOCTYPE html>
                <html lang="id">
                <head>
                    <meta charset="UTF-8">
                    <title>Cetak Data Surat Keluar</title>
                    <style>
                        * {
                            margin: 0;
                            padding: 0;
                            box-sizing: border-box;
                        }
                        body {
                            font-family: Arial, Helvetica, sans-serif;
                            font-size: 15px;
                            margin: 20px;
                            margin-top: 10px;
                        }
                        .letter-content {
                            padding: 20px;
                            padding-top: 0px;
                        }
                        .divider-text {
                            font-weight: bold;
                            font-size: 14pt;
                            text-align: center;
                            margin: 20px 0;
                        }
                        hr {
                            border: 1px solid #000;
                        }
                        .grid {
                            display: grid;
                            width: 100%;
                            grid-template-columns: 15% 70% 15%
                        }
                        .kopSurat {
                            text-align: center;
                            font-size: 16px;
                        }
                        .kopSurat .small {
                            font-size: 12px;
                        }
                        .kopSurat .bold {
                            font-weight: 900;
                            font-family: Arial, Helvetica, sans-serif !important;
                        }
                        .gambar-kopsurat img {
                            width: 100%;
                            max-width: 100px;
                            height: auto;
                        }
                        table {
                            width: 100%;
                            border-collapse: collapse;
                            margin-top: 20px;
                        }
                        th, td {
                            border: 1px solid #000;
                            padding: 8px;
                            text-align: left;
                        }
                        th {
                            background-color: #f2f2f2;
                        }
                        .footer {
                            margin-top: 30px;
                            display: flex;
                            justify-content: space-between;
                        }
                        .tanggal-cetak {
                            text-align: right;
                            margin-bottom: 20px;
                        }
                        @media print {
                            @page {
                                margin: 0;
                            }
                            body {
                                margin: 1.54cm;
                            }
                            .no-print {
                                display: none;
                            }
                            .print-hide-url {
                                display: none;
                            }
                        }
                    </style>
                </head>
                <body onload="window.print()">
                    <div class="letter-content">
                        <div class="grid">
                            <div class="gambar-kopsurat">
                                <img src="{{url('/storage/${schoolData.data.school_logo}')}}" alt="Logo SMK">
                            </div>
                            <div class="kopSurat">
                                <b>
                                    <p>PEMERINTAH PROVINSI JAWA TIMUR <br> DINAS PENDIDIKAN <br> 
                                    <span class="bold">${schoolData.data.school_name}</span></p>
                                </b>
                                <p class="small">${schoolData.data.address} Telp. ${schoolData.data.phone}, Fax (0328) 673517</p>
                                <p class="small">WebSite : <a href="${schoolData.data.website}">${schoolData.data.website}</a> Email : ${schoolData.data.email}</p>
                                <p class="small"></p>
                            </div>
                        </div>
                        <br>
                        <hr>
                        <br>

                        <div class="divider-text">LAPORAN SURAT KELUAR</div>

                        <div class="tanggal-cetak">
                            Tanggal Cetak: ${new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}
                        </div>

                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No. Surat</th>
                                    <th>Pengirim</th>
                                    <th>Penerima</th>
                                    <th>Tanggal Surat</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                ${printData.map((item, index) => `
                                    <tr>
                                        <td>${index + 1}</td>
                                        <td>${item['No. Surat']}</td>
                                        <td>${item.Pengirim}</td>
                                        <td>${item.Penerima}</td>
                                        <td>${new Date(item['Tanggal Surat']).toLocaleDateString('id-ID')}</td>
                                        
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>

                        <div class="footer">
                            <div class="tembusan">
                                <p>Tembusan:</p>
                                <p>1. Arsip</p>
                            </div>
                            <div class="ttd">
                                <p>Sumenep, ${new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })}</p>
                                <p>Kepala ${schoolData.data.school_name}</p>
                                <br><br><br>
                                ${schoolData.data.kepala_sekolah ? `
                                    <p class="title">${schoolData.data.kepala_sekolah}</p>
                                    ${schoolData.data.nip ? `<p>NIP. ${schoolData.data.nip}</p>` : ''}
                                ` : ''}
                            </div>
                        </div>
                    </div>
                </body>
                </html>
            `);

                    // Close the document before printing
                    printWindow.document.close();

                } catch (error) {
                    console.error('Error:', error);
                    alert('Gagal memuat data sekolah untuk dicetak');
                }
            });

            // Initialize the table
            initTable();

            // Delete button handler
            document.querySelectorAll('.action-btn.delete').forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    const id = this.dataset.id;

                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: "Data yang dihapus tidak bisa dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#e3342f',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = `/letters/outgoing/${id}`;

                            const methodInput = document.createElement('input');
                            methodInput.type = 'hidden';
                            methodInput.name = '_method';
                            methodInput.value = 'DELETE';

                            const csrfInput = document.createElement('input');
                            csrfInput.type = 'hidden';
                            csrfInput.name = '_token';
                            csrfInput.value = '{{ csrf_token() }}';

                            form.appendChild(methodInput);
                            form.appendChild(csrfInput);

                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endsection