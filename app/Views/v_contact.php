<?= $this->extend('layout'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid mt-4">
    <div class="row">
        <!-- Kolom Info Kontak -->
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-primary fw-bold">Hubungi Kami</h5>
                    <p class="text-muted">Jangan ragu untuk menghubungi tim dukungan kami untuk bantuan teknis atau pertanyaan seputar produk.</p>
                    
                    <div class="mt-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-geo-alt-fill text-primary fs-3 me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Alamat Toko</h6>
                                <p class="text-muted mb-0">Gedung Cyber, Jl. Dugdugi No. 12, Semarang</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-envelope-fill text-primary fs-3 me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Email Support</h6>
                                <p class="text-muted mb-0">support@tokodil.com</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-telephone-fill text-primary fs-3 me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Telepon</h6>
                                <p class="text-muted mb-0">024-3575915</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Form Pesan -->
        <div class="col-md-7 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-primary fw-bold">Kirim Pesan</h5>
                    <form action="#" method="GET"> <!-- Action dikosongkan karena ini sekadar UI -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" placeholder="Masukkan nama...">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Alamat Email</label>
                                <input type="email" class="form-control" placeholder="nama@email.com">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subjek</label>
                            <input type="text" class="form-control" placeholder="Topik pesan...">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Pesan Anda</label>
                            <textarea class="form-control" rows="4" placeholder="Tuliskan pesan Anda secara detail..."></textarea>
                        </div>
                        <button type="button" class="btn btn-primary"><i class="bi bi-send me-1"></i> Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>