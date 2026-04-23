<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('blog') ?>">Blog</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?= esc($article['title']) ?>
                    </li>
                </ol>
            </nav>

            <!-- Artikel -->
            <article class="mb-5">
                <!-- Header Artikel -->
                <div class="mb-4">
                    <img src="<?= esc($article['image']) ?>" 
                         class="img-fluid rounded mb-4" 
                         alt="<?= esc($article['title']) ?>">
                    
                    <h1 class="display-5 mb-3"><?= esc($article['title']) ?></h1>
                    
                    <div class="article-meta text-muted mb-4 pb-4 border-bottom">
                        <span class="me-3">
                            <i class="fas fa-user-circle"></i>
                            <strong><?= esc($article['author']) ?></strong>
                        </span>
                        <span class="me-3">
                            <i class="fas fa-calendar-alt"></i>
                            <?= date('d F Y', strtotime($article['date'])) ?>
                        </span>
                        <span>
                            <i class="fas fa-clock"></i>
                            Waktu baca: ~5 menit
                        </span>
                    </div>
                </div>

                <!-- Isi Artikel -->
                <div class="article-content mb-5 lead">
                    <p><?= nl2br(esc($article['content'])) ?></p>
                    
                    <div class="alert alert-info mt-4" role="alert">
                        <i class="fas fa-lightbulb"></i>
                        <strong>Tips:</strong> Pelajari konsep dengan cermat dan coba praktik sendiri untuk memaksimalkan pemahaman Anda.
                    </div>

                    <h3 class="mt-5 mb-3">Kesimpulan</h3>
                    <p>
                        Itulah penjelasan lengkap mengenai topik artikel ini. Semoga informasi yang kami bagikan dapat membantu 
                        Anda dalam mengembangkan skill programming. Jangan ragu untuk mengaplikasikan pengetahuan ini dalam proyek Anda.
                    </p>
                </div>

                <!-- Tags -->
                <div class="mb-5">
                    <h5>Tags:</h5>
                    <div class="d-flex gap-2 flex-wrap">
                        <span class="badge bg-primary">CodeIgniter 4</span>
                        <span class="badge bg-secondary">PHP</span>
                        <span class="badge bg-info">Web Development</span>
                        <span class="badge bg-success">Tutorial</span>
                    </div>
                </div>
            </article>

            <!-- Tombol Navigasi -->
            <div class="row mb-5">
                <div class="col-md-6">
                    <a href="<?= base_url('blog') ?>" class="btn btn-outline-primary btn-lg w-100">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Artikel
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="<?= base_url('blog/create') ?>" class="btn btn-outline-success btn-lg w-100">
                        <i class="fas fa-plus"></i> Buat Artikel Baru
                    </a>
                </div>
            </div>

            <!-- Artikel Lainnya (Related Articles) -->
            <hr class="my-5">
            
            <div>
                <h4 class="mb-4">Artikel Lainnya</h4>
                <div class="list-group">
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">Cara Memulai Belajar CodeIgniter 4</h6>
                            <small>15 Jan 2026</small>
                        </div>
                        <p class="mb-1">CodeIgniter 4 adalah framework PHP yang modern dan powerful...</p>
                        <small>John Doe</small>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">Memahami Arsitektur MVC</h6>
                            <small>20 Jan 2026</small>
                        </div>
                        <p class="mb-1">Arsitektur MVC adalah pola desain yang membagi aplikasi menjadi tiga komponen utama...</p>
                        <small>Jane Smith</small>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
