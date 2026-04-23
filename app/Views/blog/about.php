<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="row mb-5">
        <div class="col-md-12">
            <h1 class="display-4 mb-4"><?= esc($title) ?></h1>
            <p class="lead text-muted">Kenali lebih jauh tentang Blog Teknologi Indonesia</p>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-8">
            <!-- Tentang Website -->
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-3">
                        <i class="fas fa-info-circle text-primary"></i> Apa itu <?= esc($website_name) ?>?
                    </h3>
                    <p class="card-text">
                        <?= esc($description) ?>
                    </p>
                </div>
            </div>

            <!-- Visi dan Misi -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h4 class="card-title mb-3">
                                <i class="fas fa-eye text-info"></i> Visi
                            </h4>
                            <p class="card-text"><?= esc($vision) ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h4 class="card-title mb-3">
                                <i class="fas fa-bullseye text-success"></i> Misi
                            </h4>
                            <ul class="list-unstyled">
                                <?php foreach ($mission as $item): ?>
                                    <li class="mb-2">
                                        <i class="fas fa-check-circle text-success"></i> <?= esc($item) ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sejarah -->
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-3">
                        <i class="fas fa-history text-warning"></i> Sejarah
                    </h3>
                    <p class="card-text">
                        <?= esc($website_name) ?> didirikan pada tahun <?= esc($established) ?> dengan tujuan untuk menjadi platform 
                        berbagi pengetahuan teknologi yang terpercaya dan mudah diakses. Sejak awal berdirinya, kami terus berinovasi 
                        dan berupaya memberikan konten berkualitas tinggi kepada pembaca kami.
                    </p>
                    <p class="card-text">
                        Dengan dukungan dari komunitas developer yang solid dan tim penulis berpengalaman, kami berkomitmen untuk terus 
                        berkembang dan memberikan kontribusi positif dalam ekosistem teknologi Indonesia.
                    </p>
                </div>
            </div>

            <!-- Tim Kami -->
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-3">
                        <i class="fas fa-users text-secondary"></i> Tim Kami
                    </h3>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="text-center">
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mx-auto mb-3" 
                                     style="width: 80px; height: 80px; color: white; font-size: 32px;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <h5>John Doe</h5>
                                <p class="text-muted small">Founder & Editor</p>
                                <p class="small">Ahli dalam web development dan framework PHP</p>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="text-center">
                                <div class="rounded-circle bg-info d-flex align-items-center justify-content-center mx-auto mb-3" 
                                     style="width: 80px; height: 80px; color: white; font-size: 32px;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <h5>Jane Smith</h5>
                                <p class="text-muted small">Content Writer</p>
                                <p class="small">Spesialis dalam tutorial dan dokumentasi teknis</p>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="text-center">
                                <div class="rounded-circle bg-success d-flex align-items-center justify-content-center mx-auto mb-3" 
                                     style="width: 80px; height: 80px; color: white; font-size: 32px;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <h5>Bob Johnson</h5>
                                <p class="text-muted small">Content Writer</p>
                                <p class="small">Fokus pada keamanan dan best practice programming</p>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="text-center">
                                <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center mx-auto mb-3" 
                                     style="width: 80px; height: 80px; color: white; font-size: 32px;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <h5>Alice Brown</h5>
                                <p class="text-muted small">Security Expert</p>
                                <p class="small">Ahli dalam keamanan aplikasi dan cybersecurity</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Statistik -->
            <div class="card mb-4 shadow-sm">
                <div class="card-body text-center">
                    <h3 class="card-title mb-4">
                        <i class="fas fa-chart-bar text-primary"></i> Statistik
                    </h3>
                    <div class="row text-center">
                        <div class="col-6 mb-3 border-bottom pb-3">
                            <h4 class="text-primary">250+</h4>
                            <p class="small">Artikel</p>
                        </div>
                        <div class="col-6 mb-3 border-bottom pb-3">
                            <h4 class="text-success">15K+</h4>
                            <p class="small">Pembaca Aktif</p>
                        </div>
                        <div class="col-6">
                            <h4 class="text-info">50+</h4>
                            <p class="small">Tutorial</p>
                        </div>
                        <div class="col-6">
                            <h4 class="text-warning">100+</h4>
                            <p class="small">Tips & Trik</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hubungi Kami -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title mb-3">
                        <i class="fas fa-envelope text-danger"></i> Hubungi Kami
                    </h4>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-envelope"></i> <a href="mailto:info@blogtekno.id">info@blogtekno.id</a>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone"></i> <a href="tel:+6281234567890">+62 812-3456-7890</a>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-globe"></i> <a href="#">www.blogtekno.id</a>
                        </li>
                    </ul>

                    <h5 class="mt-4 mb-3">Ikuti Kami</h5>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-sm btn-primary" title="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="btn btn-sm btn-info" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-sm btn-danger" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="btn btn-sm btn-dark" title="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="alert alert-primary alert-dismissible fade show" role="alert">
                <h4 class="alert-heading"><i class="fas fa-lightbulb"></i> Ingin Berkontribusi?</h4>
                <p class="mb-0">
                    Kami selalu mencari penulis berbakat untuk berbagi pengetahuan. Jika Anda ingin berkontribusi, 
                    silakan hubungi kami melalui email di atas.
                </p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
