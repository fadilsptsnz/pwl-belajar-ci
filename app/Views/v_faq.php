<?= $this->extend('layout'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid mt-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title text-primary fw-bold">Frequently Asked Questions (F.A.Q)</h5>
            <p class="text-muted">Temukan jawaban untuk pertanyaan yang paling sering diajukan seputar layanan toko kami.</p>
            
            <div class="accordion" id="faqAccordion">
                
                <!-- Pertanyaan 1 (Relevan dengan Promo UAS) -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                            Bagaimana cara menggunakan kode Voucher Promo Akhir Tahun?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Anda dapat memasukkan kode voucher (seperti <strong>AKHIRTAHUN</strong>, <strong>PROMO2026</strong>) pada kolom yang tersedia di halaman <strong>Checkout</strong>. Sistem kami akan otomatis memotong total belanja Anda dan menghitung kelayakan Anda untuk mendapatkan hadiah <em>Free Mouse</em>.
                        </div>
                    </div>
                </div>

                <!-- Pertanyaan 2 (Relevan dengan RajaOngkir) -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                            Apakah pengiriman bisa menjangkau seluruh daerah di Indonesia?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Tentu saja! Kami telah terintegrasi dengan layanan <strong>RajaOngkir</strong> untuk memberikan perhitungan biaya pengiriman domestik secara <em>real-time</em> ke seluruh provinsi dan kabupaten/kota di Indonesia.
                        </div>
                    </div>
                </div>

                <!-- Pertanyaan 3 (Relevan dengan Hardware/Tech) -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                            Apakah spesifikasi laptop yang dikirim dipastikan akurat dan bergaransi?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Ya, kami menjamin akurasi setiap varian perangkat keras yang dijual, mulai dari kapasitas RAM, ROM, hingga generasi prosesor keras (misalnya varian intel i7). Semua unit laptop bergaransi resmi dari pabrik.
                        </div>
                    </div>
                </div>

                <!-- Pertanyaan 4 (Relevan dengan Keamanan/Cybersecurity) -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                            Apakah data pribadi dan transaksi saya aman?
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Keamanan sistem adalah prioritas kami. Aplikasi toko kami telah mengimplementasikan sistem <em>routing filter</em>, sanitasi <em>input</em>, serta enkripsi <em>password</em> untuk melindungi data pengguna dari berbagai risiko kerentanan keamanan siber.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>