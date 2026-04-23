<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="row mb-5">
        <div class="col-md-12">
            <h1 class="display-4 mb-4"><?= esc($title) ?></h1>
            <p class="lead text-muted">Jelajahi koleksi artikel terbaru kami tentang teknologi dan pemrograman</p>
        </div>
    </div>

    <div class="row">
        <?php if (!empty($articles)): ?>
            <?php foreach ($articles as $article): ?>
                <div class="col-md-6 col-lg-6 mb-4">
                    <div class="card h-100 shadow-sm hover-shadow transition">
                        <img src="<?= esc($article['image']) ?>" class="card-img-top" alt="<?= esc($article['title']) ?>">
                        
                        <div class="card-body d-flex flex-column">
                            <small class="text-muted mb-2">
                                <i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($article['date'])) ?>
                                | <i class="fas fa-user"></i> <?= esc($article['author']) ?>
                            </small>
                            
                            <h5 class="card-title">
                                <a href="<?= base_url('blog/detail/' . $article['id']) ?>" class="text-decoration-none text-dark">
                                    <?= esc($article['title']) ?>
                                </a>
                            </h5>
                            
                            <p class="card-text text-muted flex-grow-1">
                                <?= esc(substr($article['excerpt'], 0, 100)) ?>...
                            </p>
                            
                            <a href="<?= base_url('blog/detail/' . $article['id']) ?>" class="btn btn-primary btn-sm align-self-start">
                                <i class="fas fa-arrow-right"></i> Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-md-12">
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle"></i> Belum ada artikel. Silakan kembali lagi nanti.
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="row mt-5">
        <div class="col-md-12 text-center">
            <a href="<?= base_url('blog/create') ?>" class="btn btn-success btn-lg">
                <i class="fas fa-plus"></i> Buat Artikel Baru
            </a>
        </div>
    </div>
</div>

<style>
    .hover-shadow {
        transition: box-shadow 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
    }

    .transition {
        transform: translateY(0);
        transition: transform 0.3s ease;
    }

    .card:hover .transition {
        transform: translateY(-5px);
    }
</style>

<?= $this->endSection() ?>
