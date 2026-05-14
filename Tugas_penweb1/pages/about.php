<!-- Halaman Tentang Saya dengan Komponen Accordion -->
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-user"></i> Tentang Saya
        </h2>
        
        <div class="accordion" id="aboutAccordion">
            <!-- Hobbies Accordion Item -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="hobbiesHeading">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#hobbiesCollapse">
                        <i class="fas fa-heart text-danger me-2"></i>
                        <strong>Hobi Saya</strong>
                    </button>
                </h2>
                <div id="hobbiesCollapse" class="accordion-collapse collapse show" data-bs-parent="#aboutAccordion">
                    <div class="accordion-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5><i class="fas fa-code"></i> Pemrograman & Coding</h5>
                                <p>Saya suka menjelajahi bahasa pemrograman dan framework baru. Saat ini bekerja dengan PHP, JavaScript, Python, dan menjelajahi Go dan Rust.</p>
                                
                                <h5><i class="fas fa-book"></i> Membaca</h5>
                                <p>Buku teknis, fiksi ilmiah, dan literatur pengembangan pribadi adalah favorit saya. Saya percaya pembelajaran berkelanjutan adalah kunci pertumbuhan.</p>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="fas fa-music"></i> Futsal</h5>
                                <p>Bermain futsal dan sepak bola membantu saya bersantai. Saya menikmati bermain dengan teman-teman</p>
                                
                                <h5><i class="fas fa-hiking"></i> Aktivitas Outdoor</h5>
                                <p>berlari dan fotografi membantu saya terhubung dengan alam dan menemukan inspirasi untuk karya kreatif saya.</p>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <span class="badge bg-primary me-2">Coding</span>
                            <span class="badge bg-success me-2">Reading</span>
                            <span class="badge bg-info me-2">Music</span>
                            <span class="badge bg-warning me-2">Photography</span>
                            <span class="badge bg-danger me-2">Futsal</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Menu Favorit Accordion Item -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="foodHeading">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#foodCollapse">
                        <i class="fas fa-utensils text-warning me-2"></i>
                        <strong>Menu Favorit</strong>
                    </button>
                </h2>
                <div id="foodCollapse" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
                    <div class="accordion-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card mb-3">
                                    <img src="https://img.freepik.com/free-photo/single-avocado-sushi-maki-isolated-white-background_839833-19801.jpg?semt=ais_hybrid&w=740&q=80" class="card-img-top" alt="Sushi">
                                    <div class="card-body">
                                        <h6 class="card-title">Sushi Jepang</h6>
                                        <p class="card-text small">Segar dan sehat, sempurna untuk makan siang.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card mb-3">
                                    <img src="https://png.pngtree.com/png-vector/20250124/ourmid/pngtree-mouth-watering-pepperoni-pizza-slice-png-image_15317290.png" class="card-img-top" alt="Pizza">
                                    <div class="card-body">
                                        <h6 class="card-title">Pizza Italia</h6>
                                        <p class="card-text small">Makanan nyaman klasik untuk sesi coding.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card mb-3">
                                    <img src="https://img.freepik.com/free-vector/top-view-coffee-cup-with-realistic-design_23-2147915319.jpg?semt=ais_hybrid&w=740&q=80" class="card-img-top" alt="Coffee">
                                    <div class="card-body">
                                        <h6 class="card-title">Kopi Spesial</h6>
                                        <p class="card-text small">Bahan bakar penting untuk hari produktif.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <h5><i class="fas fa-star"></i> Pilihan Terbaik:</h5>
                        <ul>
                            <li><strong>Sarapan:</strong> Roti alpukat dengan telur poached dan kopi spesial</li>
                            <li><strong>Makan Siang:</strong> Sushi segar atau hidangan pasta yang mengenyangkan</li>
                            <li><strong>Makan Malam:</strong> Salmon panggang dengan sayuran atau pizza buatan sendiri</li>
                            <li><strong>Cemilan:</strong> Cokelat hitam, kacang, dan buah segar</li>
                            <li><strong>Minuman:</strong> Teh hijau, jus segar, dan kopi artisanal</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Pengalaman Organisasi Accordion Item -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="organizationHeading">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#organizationCollapse">
                        <i class="fas fa-users text-info me-2"></i>
                        <strong>Pengalaman Organisasi</strong>
                    </button>
                </h2>
                <div id="organizationCollapse" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
                    <div class="accordion-body">
                        <div class="timeline">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6><i class="fas fa-building"></i> Komunitas Pengembangan Web - Lead Developer</h6>
                                    <small class="text-muted">2022 - Sekarang</small>
                                </div>
                                <div class="card-body">
                                    <p>Memimpin komunitas 500+ developer, mengorganisir meetup bulanan, dan mentoring junior developers.</p>
                                    <ul>
                                        <li>Mengorganisir 12 workshop teknis dan hackathon</li>
                                        <li>Mentoring 20+ junior developer</li>
                                        <li>Membangun website komunitas dengan 10,000+ pengunjung bulanan</li>
                                    </ul>
                                </div>
                            </div>
                        
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6><i class="fas fa-handshake"></i> Kontributor Open Source</h6>
                                    <small class="text-muted">2019 - Sekarang</small>
                                </div>
                                <div class="card-body">
                                    <p>Kontributor aktif untuk berbagai proyek open source dan repositori GitHub.</p>
                                    <ul>
                                        <li>Berkontribusi ke 15+ proyek open source</li>
                                        <li>Maintainer dari 3 paket PHP populer</li>
                                        <li>500+ commits ke berbagai repositori</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-success mt-3">
                            <h6><i class="fas fa-trophy"></i> Pencapaian</h6>
                            <ul class="mb-0">
                                <li>Penghargaan Pemimpin Komunitas Terbaik 2023</li>
                                <li>Kontributor Open Source Bulan Ini (3 kali)</li>
                                <li>Berhasil mengorganisir 50+ acara teknis</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Nilai Pribadi Accordion Item -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="valuesHeading">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#valuesCollapse">
                        <i class="fas fa-lightbulb text-success me-2"></i>
                        <strong>Nilai Pribadi & Filosofi</strong>
                    </button>
                </h2>
                <div id="valuesCollapse" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
                    <div class="accordion-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5><i class="fas fa-heart"></i> Nilai Inti</h5>
                                <ul>
                                    <li><strong>Integritas:</strong> Selalu melakukan hal yang benar, bahkan ketika tidak ada yang melihat</li>
                                    <li><strong>Inovasi:</strong> Menerima perubahan dan berpikir di luar kotak</li>
                                    <li><strong>Kolaborasi:</strong> Kesuksesan lebih baik ketika dibagikan dengan orang lain</li>
                                    <li><strong>Pembelajaran Berkelanjutan:</strong> Jangan pernah berhenti tumbuh dan meningkat</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="fas fa-bullseye"></i> Tujuan Hidup</h5>
                                <ul>
                                    <li>Membangun produk yang berdampak positif pada jutaan pengguna</li>
                                    <li>Berkontribusi membuat teknologi dapat diakses oleh semua orang</li>
                                    <li>Menginspirasi generasi developer berikutnya</li>
                                    <li>Mempertahankan keseimbangan kerja-hidup sambil mengejar keunggulan</li>
                                </ul>
                            </div>
                        </div>
                        
                        <blockquote class="blockquote mt-3">
                            <p class="mb-0">"The only way to do great work is to love what you do. If you haven't found it yet, keep looking. Don't settle."</p>
                            <footer class="blockquote-footer">Steve Jobs</footer>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
