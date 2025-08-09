@extends('components.layout')

@section('title', 'Manajemen Users')

@section('content')
    <!-- Page Header -->
    <div class="bg-white/80 blur-bg border-b border-gray-100">
        <div class="px-6 sm:px-8 lg:max-w-7xl lg:mx-auto">
            <div class="py-8 md:flex md:items-center md:justify-between">
                <div class="flex-1 min-w-0">
                    <h1 class="text-3xl font-bold text-gray-900">
                        Manajemen Users Surat
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Kelola data Users Surat di organisasi Anda
                    </p>
                </div>
                <div class="mt-6 flex md:mt-0 md:ml-4 space-x-3">
                    <a href="{{ route('users.create') }}"
                        class="btn-primary inline-flex items-center px-5 py-2.5 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <i class="fas fa-plus mr-2.5"></i> Tambah Users Surat
                    </a>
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
                            placeholder="Cari Users Surat..." type="search">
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
                                        <span>No</span>
                                    </div>
                                </th>
                                <th scope="col"
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-envelope text-primary-500"></i>
                                        <span>Email</span>
                                    </div>
                                </th>
                                <th scope="col"
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-user text-primary-500"></i>
                                        <span>Nama Users</span>
                                    </div>
                                </th>
                                <th scope="col"
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-building text-primary-500"></i>
                                        <span>Bidang</span>
                                    </div>
                                </th>
                                <th scope="col"
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-toggle-on text-primary-500"></i>
                                        <span>Status</span>
                                    </div>
                                </th>
                                <th scope="col"
                                    class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center justify-end space-x-1">
                                        <i class="fas fa-cogs text-primary-500"></i>
                                        <span>Aksi</span>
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
                                <p class="text-sm text-gray-500 mt-1">Belum ada users yang ditambahkan</p>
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
                        0 users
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
                @foreach($users as $user)
                    {
                        id: {{$user->id}},
                        no: {{$loop->iteration}},
                        nama: "{{$user->name}}",
                        email: "{{$user->email}}",
                        bidang: "{{$user->bidang}}",
                        is_active: {{$user->is_active ? 'true' : 'false'}},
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
             

             // State variables
            let currentPage = 1;
            let itemsPerPage = 10;
            let filteredData = [...allData];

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
                                    <span class="text-sm font-semibold text-primary-700">${item.no}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center">
                                <div class="text-sm font-semibold text-gray-900 group-hover:text-primary-700 transition-colors">
                                    ${item.email}
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center">
                                <div class="text-sm font-semibold text-gray-900 group-hover:text-primary-700 transition-colors">
                                    ${item.nama}
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center">
                                <div class="text-sm font-semibold text-gray-900 group-hover:text-primary-700 transition-colors">
                                    ${item.bidang}
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium ${
                                item.is_active 
                                    ? 'bg-green-100 text-green-800' 
                                    : 'bg-red-100 text-red-800'
                            }">
                                <i class="fas ${
                                    item.is_active 
                                        ? 'fa-check-circle mr-1 text-green-500' 
                                        : 'fa-times-circle mr-1 text-red-500'
                                }"></i>
                                ${item.is_active ? 'Aktif' : 'Nonaktif'}
                            </span>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <div class="flex justify-end space-x-2">
                                <a href='{{url('users/${item.id}/edit')}}' class="action-btn edit p-2 rounded-lg text-blue-600 hover:text-white hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:ring-offset-1 transition-all duration-300 shadow-sm hover:shadow-md" data-id="${item.id}">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="action-btn delete p-2 rounded-lg text-red-600 hover:text-white hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/50 focus:ring-offset-1 transition-all duration-300 shadow-sm hover:shadow-md" data-id="${item.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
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
                totalCount.textContent = `${filteredData.length} users`;
            }

            // Filter data based on search input
            function filterData() {
                const searchTerm = searchInput.value.toLowerCase();

                if (searchTerm === '') {
                    filteredData = [...allData];
                } else {
                    filteredData = allData.filter(item =>
                        item.nama.toLowerCase().includes(searchTerm) ||
                        item.email.toLowerCase().includes(searchTerm) ||
                        item.bidang.toLowerCase().includes(searchTerm))
                }

                // Reset to first page when filtering
                currentPage = 1;
                renderTable();
                updatePagination();
                updateTotalCount();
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

            // Initialize the table
            initTable();

            // Delete confirmation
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
                            form.action = `/users/${id}`;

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