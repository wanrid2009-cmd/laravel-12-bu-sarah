{{-- ===================== MODAL CREATE ===================== --}}
<div class="modal fade" id="createProductModal" tabindex="-1"
    aria-labelledby="createProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createProductModalLabel">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Product
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3 row">
                        <label for="create_name" class="col-sm-3 col-form-label">Nama Product <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="create_name" name="name"
                                placeholder="Masukkan nama product" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="create_price" class="col-sm-3 col-form-label">Harga <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control" id="create_price" name="price"
                                placeholder="Masukkan harga" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="create_stock" class="col-sm-3 col-form-label">Stok <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control" id="create_stock" name="stock"
                                placeholder="Masukkan stok" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="create_description" class="col-sm-3 col-form-label">Deskripsi</label>
                        <div class="col-sm-9">
                            <textarea class="form-control" id="create_description" name="description"
                                rows="3" placeholder="Masukkan deskripsi product"></textarea>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="create_image" class="col-sm-3 col-form-label">Gambar</label>
                        <div class="col-sm-9">
                            <input type="file" class="form-control" id="create_image" name="image"
                                accept="image/*">
                            <div class="form-text">Format: JPG, PNG, GIF (maks. 2MB)</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ===================== MODAL EDIT ===================== --}}
<div class="modal fade" id="editProductModal" tabindex="-1"
    aria-labelledby="editProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editProductForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editProductModalLabel">
                        <i class="bi bi-pencil-square me-2"></i>Edit Product
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="editLoadingSpinner" class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Memuat data...</p>
                    </div>
                    <div id="editFormFields" style="display:none;">
                        <div class="mb-3 row">
                            <label for="edit_name" class="col-sm-3 col-form-label">Nama Product <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="edit_name" name="name"
                                    placeholder="Masukkan nama product" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="edit_price" class="col-sm-3 col-form-label">Harga <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" id="edit_price" name="price"
                                    placeholder="Masukkan harga" min="0" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="edit_stock" class="col-sm-3 col-form-label">Stok <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" id="edit_stock" name="stock"
                                    placeholder="Masukkan stok" min="0" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="edit_description" class="col-sm-3 col-form-label">Deskripsi</label>
                            <div class="col-sm-9">
                                <textarea class="form-control" id="edit_description" name="description"
                                    rows="3" placeholder="Masukkan deskripsi product"></textarea>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="edit_image" class="col-sm-3 col-form-label">Gambar</label>
                            <div class="col-sm-9">
                                <div id="currentImagePreview" class="mb-2" style="display:none;">
                                    <img id="currentImage" src="" alt="Gambar saat ini"
                                        style="max-height: 100px; border-radius: 6px; border: 1px solid #dee2e6;">
                                    <div class="form-text">Gambar saat ini</div>
                                </div>
                                <input type="file" class="form-control" id="edit_image" name="image"
                                    accept="image/*">
                                <div class="form-text">Biarkan kosong jika tidak ingin mengubah gambar (maks. 2MB)</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-warning" id="editSubmitBtn" disabled>
                        <i class="bi bi-check-circle me-1"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ===================== MODAL HAPUS (KONFIRMASI) ===================== --}}
<div class="modal fade" id="deleteProductModal" tabindex="-1"
    aria-labelledby="deleteProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger" id="deleteProductModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Hapus Product
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p>Yakin ingin menghapus product</p>
                <strong id="deleteProductName" class="text-danger fs-6"></strong>
                <p class="mt-1 text-muted small">Tindakan ini tidak bisa dibatalkan!</p>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Batal
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="bi bi-trash me-1"></i>Hapus
                </button>
            </div>
        </div>
    </div>
</div>
