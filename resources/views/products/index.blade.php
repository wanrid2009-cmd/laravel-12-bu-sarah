@extends('templates.layoutApp')

@push('style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
    crossorigin="anonymous" />
@endpush

@section('content')
<!--begin::App Content Header-->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Data Products</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Products</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!--end::App Content Header-->

<!--begin::App Content-->
<div class="app-content">
    <div class="container-fluid">

        {{-- Alert Sukses --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="row">
            <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                    <div class="card-header">
                        <!-- Button Product & Search -->
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 w-100">
                            <!-- Button Tambah Product -->
                            <button type="button" class="btn btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#createProductModal">
                                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                                PRODUCT
                            </button>

                            <!-- Search Input -->
                            <div class="input-group" style="width: 250px; max-width: 100%;">
                                <span class="input-group-text">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input
                                    type="text"
                                    id="table-filter"
                                    class="form-control"
                                    placeholder="Filter rows...">
                            </div>
                        </div>
                    </div>
                    <!-- /.card-header -->

                    <div class="card-body">
                        <!-- Export Buttons -->
                        <div class="d-flex gap-2 mb-3">
                            <button id="export-csv" type="button"
                                class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
                                Export CSV
                            </button>
                            <button id="export-json" type="button"
                                class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-filetype-json me-1" aria-hidden="true"></i>
                                Export JSON
                            </button>
                            <button id="print-table" type="button"
                                class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-printer me-1" aria-hidden="true"></i>
                                Print
                            </button>
                        </div>

                        <!-- Product Table -->
                        <div id="product-table" aria-label="product-table"></div>

                        <!-- Pagination -->
                        <div
                            id="table-pagination"
                            class="d-flex flex-wrap gap-2 justify-content-end mt-2">
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
        </div>
    </div>
</div>
<!--end::App Content-->
@endsection

@section('modal')
@include('products.modal')
@endsection

@push('script')
<script
    src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
    crossorigin="anonymous">
</script>
<script>
    // ======================================================
    // CSRF Token untuk AJAX
    // ======================================================
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        || '{{ csrf_token() }}';

    // ======================================================
    // URL Helper
    // ======================================================
    const productsBaseUrl = "{{ url('products') }}";

    document.addEventListener('DOMContentLoaded', () => {

        // =============================================
        // TABULATOR TABLE
        // =============================================
        const table = new Tabulator('#product-table', {

            ajaxURL: "{{ route('products.api') }}",

            layout: 'fitColumns',

            filterMode: 'local',

            pagination: true,
            paginationMode: 'local',

            paginationElement: document.getElementById('table-pagination'),

            paginationSize: 10,

            paginationSizeSelector: [10, 25, 50, 100],

            movableColumns: true,

            columns: [
                {
                    title: 'ID',
                    field: 'id',
                    width: 70,
                    headerSort: true
                },
                {
                    title: 'Product Name',
                    field: 'name'
                },
                {
                    title: 'Price',
                    field: 'price',
                    formatter: 'money',
                    formatterParams: {
                        thousand: '.',
                        decimal: ',',
                        symbol: 'Rp ',
                        symbolAfter: false,
                        precision: 0,
                    }
                },
                {
                    title: 'Stock',
                    field: 'stock',
                    width: 100
                },
                {
                    title: 'Aksi',
                    field: 'id',
                    formatter: function(cell) {
                        const id   = cell.getValue();
                        const name = cell.getRow().getData().name;
                        return `
                            <button
                                onclick="openEditModal(${id})"
                                class="btn btn-sm btn-warning me-1">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                            <button
                                onclick="openDeleteModal(${id}, '${name.replace(/'/g, "\\'")}')"
                                class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        `;
                    },
                    headerSort: false,
                    width: 190,
                    hozAlign: 'center'
                }
            ]
        });

        // Table Built - Accessibility
        table.on('tableBuilt', () => {
            const grid = document.getElementById('product-table');
            grid.removeAttribute('aria-owns');
            grid.querySelector('.tabulator-tableholder')
                .setAttribute('role', 'rowgroup');
            grid.querySelector('.tabulator-table')
                .setAttribute('role', 'presentation');
        });

        // Pagination Styling
        table.on('renderComplete', () => {
            document.querySelectorAll('#table-pagination button')
                .forEach((button) => {
                    button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
                });
        });

        // Search Filter
        document.getElementById('table-filter')
            .addEventListener('input', (e) => {
                const value = e.target.value;
                if (value) {
                    table.setFilter([{ field: 'name', type: 'like', value }]);
                } else {
                    table.clearFilter();
                }
            });

        // Export CSV
        document.getElementById('export-csv')
            .addEventListener('click', () => table.download('csv', 'products.csv'));

        // Export JSON
        document.getElementById('export-json')
            .addEventListener('click', () => table.download('json', 'products.json'));

        // Print Table
        document.getElementById('print-table')
            .addEventListener('click', () => table.print(false, true));

        // =============================================
        // EDIT MODAL - Fetch data dan isi form
        // =============================================
        window.openEditModal = function(id) {
            const editModal    = new bootstrap.Modal(document.getElementById('editProductModal'));
            const spinner      = document.getElementById('editLoadingSpinner');
            const formFields   = document.getElementById('editFormFields');
            const submitBtn    = document.getElementById('editSubmitBtn');
            const form         = document.getElementById('editProductForm');

            // Reset tampilan
            spinner.style.display    = 'block';
            formFields.style.display = 'none';
            submitBtn.disabled       = true;

            // Set action form ke URL update
            form.action = productsBaseUrl + '/' + id;

            // Fetch data product
            fetch(productsBaseUrl + '/' + id + '/edit', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => {
                if (!res.ok) throw new Error('Gagal memuat data product');
                return res.json();
            })
            .then(data => {
                // Isi form dengan data
                document.getElementById('edit_name').value        = data.name        || '';
                document.getElementById('edit_price').value       = data.price       || '';
                document.getElementById('edit_stock').value       = data.stock       || '';
                document.getElementById('edit_description').value = data.description || '';

                // Preview gambar lama jika ada
                const imgPreview = document.getElementById('currentImagePreview');
                const imgEl      = document.getElementById('currentImage');
                if (data.image) {
                    imgEl.src          = '/storage/' + data.image;
                    imgPreview.style.display = 'block';
                } else {
                    imgPreview.style.display = 'none';
                }

                // Reset input file
                document.getElementById('edit_image').value = '';

                spinner.style.display    = 'none';
                formFields.style.display = 'block';
                submitBtn.disabled       = false;
            })
            .catch(err => {
                spinner.style.display    = 'none';
                formFields.innerHTML = `<div class="alert alert-danger"><i class="bi bi-x-circle me-2"></i>${err.message}</div>`;
                formFields.style.display = 'block';
            });

            editModal.show();
        };

        // =============================================
        // DELETE MODAL - Konfirmasi hapus
        // =============================================
        let deleteTargetId = null;

        window.openDeleteModal = function(id, name) {
            deleteTargetId = id;
            document.getElementById('deleteProductName').textContent = '"' + name + '"?';
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteProductModal'));
            deleteModal.show();
        };

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (!deleteTargetId) return;

            const btn = this;
            btn.disabled   = true;
            btn.innerHTML  = '<span class="spinner-border spinner-border-sm me-1"></span>Menghapus...';

            fetch(productsBaseUrl + '/' + deleteTargetId, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN':     csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept':           'application/json',
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('Gagal menghapus product');
                return res.json();
            })
            .then(data => {
                // Tutup modal
                bootstrap.Modal.getInstance(document.getElementById('deleteProductModal')).hide();

                // Reload data tabel
                table.replaceData();

                // Tampilkan notif sukses
                showAlert('success', data.message || 'Product berhasil dihapus!');
            })
            .catch(err => {
                showAlert('danger', err.message);
            })
            .finally(() => {
                btn.disabled  = false;
                btn.innerHTML = '<i class="bi bi-trash me-1"></i>Hapus';
                deleteTargetId = null;
            });
        });

        // =============================================
        // Helper: Tampilkan Alert
        // =============================================
        function showAlert(type, message) {
            const alert = document.createElement('div');
            alert.className = `alert alert-${type} alert-dismissible fade show`;
            alert.role = 'alert';
            alert.innerHTML = `
                <i class="bi bi-${type === 'success' ? 'check-circle' : 'x-circle'} me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            // Sisipkan di atas card
            const cardParent = document.querySelector('.container-fluid .row');
            cardParent.parentNode.insertBefore(alert, cardParent);

            // Auto dismiss setelah 4 detik
            setTimeout(() => {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }, 4000);
        }

    });
</script>
@endpush
