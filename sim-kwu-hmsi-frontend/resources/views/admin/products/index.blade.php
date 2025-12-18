@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">
                <i class="bi bi-box-seam me-2"></i>Manajemen Produk
            </h1>
            <p class="text-muted">Kelola produk dan stok barang KWU HMSI</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="bi bi-plus-circle me-2"></i>Tambah Produk Baru
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-0">Total Produk</h6>
                            <h3 class="fw-bold mb-0 text-primary">24</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-box text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-0">Stok Tersedia</h6>
                            <h3 class="fw-bold mb-0 text-success">156</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-check-circle text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-0">Stok Menipis</h6>
                            <h3 class="fw-bold mb-0 text-warning">8</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-exclamation-triangle text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-0">Stok Habis</h6>
                            <h3 class="fw-bold mb-0 text-danger">3</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded">
                            <i class="bi bi-x-circle text-danger fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Table -->
    <div class="card border-0 shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 ps-4">#</th>
                            <th class="border-0">Produk</th>
                            <th class="border-0">Kategori</th>
                            <th class="border-0">Harga</th>
                            <th class="border-0">Stok</th>
                            <th class="border-0">Status</th>
                            <th class="border-0 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Product 1 -->
                        <tr>
                            <td class="ps-4">1</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded me-3" style="width: 60px; height: 60px; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-image text-muted fs-5"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Kaos HMSI Cotton Combed</h6>
                                        <small class="text-muted">ID: PROD001</small>
                                    </div>
                                </div>
                            </td>
                            <td>Pakaian</td>
                            <td>
                                <span class="fw-bold text-primary">Rp 85.000</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-bold me-2">45</span>
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-success" style="width: 75%"></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                    <i class="bi bi-check-circle me-1"></i>Tersedia
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editProductModal">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteProductModal">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Product 2 (Stok Menipis) -->
                        <tr>
                            <td class="ps-4">2</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded me-3" style="width: 60px; height: 60px; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-image text-muted fs-5"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Sticker Pack HMSI</h6>
                                        <small class="text-muted">ID: PROD002</small>
                                    </div>
                                </div>
                            </td>
                            <td>Aksesoris</td>
                            <td>
                                <span class="fw-bold text-primary">Rp 15.000</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-bold me-2">5</span>
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-warning" style="width: 25%"></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Menipis
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Product 3 (Stok Habis) -->
                        <tr>
                            <td class="ps-4">3</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded me-3" style="width: 60px; height: 60px; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-image text-muted fs-5"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Tote Bag HMSI</h6>
                                        <small class="text-muted">ID: PROD003</small>
                                    </div>
                                </div>
                            </td>
                            <td>Tas</td>
                            <td>
                                <span class="fw-bold text-primary">Rp 55.000</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-bold me-2">0</span>
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-danger" style="width: 0%"></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">
                                    <i class="bi bi-x-circle me-1"></i>Habis
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary" disabled>
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Product 4 -->
                        <tr>
                            <td class="ps-4">4</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded me-3" style="width: 60px; height: 60px; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-image text-muted fs-5"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Mug Keramik HMSI</h6>
                                        <small class="text-muted">ID: PROD004</small>
                                    </div>
                                </div>
                            </td>
                            <td>Minuman</td>
                            <td>
                                <span class="fw-bold text-primary">Rp 35.000</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-bold me-2">32</span>
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-success" style="width: 65%"></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                    <i class="bi bi-check-circle me-1"></i>Tersedia
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            <div class="card-footer bg-light border-0 d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Menampilkan 4 dari 24 produk
                </div>
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Tambah Produk -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addProductModalLabel">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Produk Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="productName" class="form-label required-field">Nama Produk</label>
                            <input type="text" class="form-control" id="productName" placeholder="Contoh: Kaos HMSI Cotton Combed" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="productCategory" class="form-label required-field">Kategori</label>
                            <select class="form-select" id="productCategory" required>
                                <option value="">Pilih Kategori</option>
                                <option value="pakaian">Pakaian</option>
                                <option value="aksesoris">Aksesoris</option>
                                <option value="tas">Tas</option>
                                <option value="minuman">Minuman</option>
                                <option value="makanan">Makanan</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="productPrice" class="form-label required-field">Harga (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="productPrice" placeholder="85000" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="productStock" class="form-label required-field">Stok Awal</label>
                            <input type="number" class="form-control" id="productStock" placeholder="0" min="0" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="productDescription" class="form-label">Deskripsi Produk</label>
                            <textarea class="form-control" id="productDescription" rows="3" placeholder="Deskripsi lengkap produk..."></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="productImage" class="form-label">Gambar Produk</label>
                            <input type="file" class="form-control" id="productImage" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG, maksimal 2MB</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Produk -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editProductModalLabel">
                    <i class="bi bi-pencil me-2"></i>Edit Produk
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form>
                <div class="modal-body">
                    <!-- Konten sama seperti modal tambah, tapi dengan data yang sudah ada -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editProductName" class="form-label required-field">Nama Produk</label>
                            <input type="text" class="form-control" id="editProductName" value="Kaos HMSI Cotton Combed" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editProductCategory" class="form-label required-field">Kategori</label>
                            <select class="form-select" id="editProductCategory" required>
                                <option value="pakaian" selected>Pakaian</option>
                                <option value="aksesoris">Aksesoris</option>
                                <option value="tas">Tas</option>
                                <option value="minuman">Minuman</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editProductPrice" class="form-label required-field">Harga (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="editProductPrice" value="85000" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editProductStock" class="form-label required-field">Stok</label>
                            <input type="number" class="form-control" id="editProductStock" value="45" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Update Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Hapus Produk -->
<div class="modal fade" id="deleteProductModal" tabindex="-1" aria-labelledby="deleteProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteProductModalLabel">
                    <i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-4">
                    <i class="bi bi-trash text-danger" style="font-size: 4rem;"></i>
                </div>
                <h5 class="mb-3">Hapus Produk?</h5>
                <p class="text-muted">
                    Apakah Anda yakin ingin menghapus produk <strong>"Kaos HMSI Cotton Combed"</strong>?
                    <br>
                    Data yang sudah dihapus tidak dapat dikembalikan.
                </p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger">
                    <i class="bi bi-trash me-2"></i>Ya, Hapus Produk
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .required-field::after {
        content: " *";
        color: #dc3545;
    }

    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table td {
        vertical-align: middle;
    }

    .progress {
        width: 100px;
    }

    .badge {
        padding: 0.4rem 0.75rem;
        font-weight: 500;
    }
</style>
@endsection
