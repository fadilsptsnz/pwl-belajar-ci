<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>

<!-- Pastikan CSS & JS Select2 dimuat -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold text-primary mb-3">Detail Pesanan</h5>
                    <form action="<?= base_url('buy') ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" name="username" value="<?= session()->get('username') ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Alamat (Kota Tujuan)</label>
                            <select class="form-control" id="selectAlamat" required></select>
                            <input type="hidden" name="alamat" id="namaAlamat">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Layanan Kurir (JNE dari Semarang)</label>
                            <select class="form-select" id="selectLayanan" disabled required>
                                <option value="">Pilih Kota Terlebih Dahulu...</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ongkir</label>
                            <input type="number" class="form-control bg-light" id="inputOngkir" name="ongkir" value="0" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kode Voucher</label>
                            <input type="text" class="form-control" id="inputVoucher" name="voucher_code" placeholder="Cth: PROMO2026">
                        </div>
                        
                        <input type="hidden" id="valSubtotal" name="subtotal" value="<?= $total ?>">
                        
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary" id="btnSubmit">Buat Pesanan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold text-primary mb-3">Ringkasan Pesanan</h5>

                   <div class="mb-4">
    <h6 class="text-secondary fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05rem;">
        Item yang dibeli
    </h6>
    <hr class="my-2">
    
    <div class="list-unstyled">
        <?php foreach ($items as $item): ?>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <!-- Nama Produk dan Qty -->
                <div class="text-truncate" style="max-width: 70%;">
                    <span class="text-dark fw-medium"><?= $item['name'] ?></span>
                    <small class="text-muted ms-1 fw-bold">x<?= $item['qty'] ?></small>
                </div>
                
                <!-- Harga -->
                <div class="text-end text-dark">
                    IDR <?= number_format($item['subtotal'], 0, ',', '.') ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

    <!-- Pemisah sebelum Subtotal -->
    <hr class="my-3">

    <div class="row mb-2">
        <div class="col-6 text-end text-muted">Subtotal Produk</div>
        <div class="col-6 text-end fw-bold">IDR <span id="txtSubtotalAwal"><?= number_format($total, 0, ',', '.') ?></span></div>
    </div>
                    
                    <div class="row mb-2">
                        <div class="col-6 text-end">Subtotal Produk</div>
                        <div class="col-6 text-end fw-bold">IDR <span id="txtSubtotalAwal"><?= number_format($total, 0, ',', ',') ?></span></div>
                    </div>
                    <div class="row mb-2 text-danger">
                        <div class="col-6 text-end">Diskon Voucher <span id="txtPersen"></span></div>
                        <div class="col-6 text-end" id="txtDiskon">-IDR 0</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-6 text-end">Biaya Jasa</div>
                        <div class="col-6 text-end" id="txtJasa">IDR 0</div>
                    </div>
                    <div class="row mb-3 text-info">
                        <div class="col-6 text-end">Free Mouse</div>
                        <div class="col-6 text-end" id="txtMouse">-IDR 0</div>
                    </div>
                    
                    <hr>
                    
                    <div class="row mb-3 fw-bold text-primary">
                        <div class="col-6 text-end">Subtotal</div>
                        <div class="col-6 text-end fs-5" id="txtSubtotalAkhir">IDR 0</div>
                    </div>
                    <div class="row fw-bold bg-light p-2 rounded">
                        <div class="col-6 text-end">Grand Total</div>
                        <div class="col-6 text-end fs-5 text-dark" id="txtGrandTotal">IDR 0</div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pastikan jQuery dimuat agar AJAX dan Select2 berfungsi -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    const formatIDR = (angka) => new Intl.NumberFormat('en-US').format(angka);
    
    function kalkulasiPromo() {
        let formData = new FormData();
        formData.append('subtotal', $('#valSubtotal').val());
        formData.append('voucher', $('#inputVoucher').val());
        formData.append('ongkir', $('#inputOngkir').val());

        // URL sudah diperbaiki menjadi 'kalkulasi_promo' (sesuai nama fungsi di controller)
        fetch('<?= base_url('checkout/kalkulasi') ?>', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            $('#txtPersen').text(data.persen_diskon > 0 ? `(${data.persen_diskon}%)` : '');
            $('#txtDiskon').text(`-IDR ${formatIDR(data.diskon_voucher)}`);
            $('#txtJasa').text(`IDR ${formatIDR(data.biaya_jasa)}`);
            $('#txtMouse').text(`-IDR ${formatIDR(data.free_mouse)}`);
            $('#txtSubtotalAkhir').text(`IDR ${formatIDR(data.subtotal_akhir)}`);
            $('#txtGrandTotal').text(`IDR ${formatIDR(data.grand_total)}`);
        });
    }

    kalkulasiPromo();

    let timeout = null;
    $('#inputVoucher').on('keyup', function() {
        clearTimeout(timeout);
        timeout = setTimeout(kalkulasiPromo, 500);
    });

    $('#selectAlamat').select2({
        placeholder: 'Ketik nama kota/kabupaten tujuan...',
        minimumInputLength: 3,
        ajax: {
            // URL sudah diperbaiki menjadi 'destinations'
            url: '<?= base_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { q: params.term };
            },
            processResults: function (data) {
                return { results: data.results };
            },
            cache: true
        }
    });

    $('#selectAlamat').on('change', function() {
        let cityId = $(this).val();
        let cityName = $(this).select2('data')[0].text;
        
        $('#namaAlamat').val(cityName);
        $('#selectLayanan').prop('disabled', true).html('<option>Menghitung ongkir...</option>');
        $('#inputOngkir').val(0);
        kalkulasiPromo();

        $.ajax({
            // URL sudah diperbaiki menjadi 'costs'
            url: '<?= base_url('ajax/costs') ?>',
            type: 'GET',
            data: { destination: cityId },
            success: function(data) {
                $('#selectLayanan').empty().append('<option value="">-- Pilih Layanan JNE --</option>');
                
                $.each(data, function(index, res) {
                    let text = `JNE ${res.service} (${res.description}) - Estimasi ${res.etd} Hari`;
                    $('#selectLayanan').append($('<option>', {
                        value: res.cost,
                        text: text
                    }));
                });
                
                $('#selectLayanan').prop('disabled', false);
            }
        });
    });

    $('#selectLayanan').on('change', function() {
        let tarif = $(this).val();
        if(tarif) {
            $('#inputOngkir').val(tarif);
        } else {
            $('#inputOngkir').val(0);
        }
        
        kalkulasiPromo();
    });
});
</script>

<?= $this->endSection(); ?>