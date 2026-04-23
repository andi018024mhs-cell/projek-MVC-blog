<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="row mb-5">
        <div class="col-md-12">
            <h1 class="display-4 mb-2"><?= esc($title) ?></h1>
            <p class="lead text-muted">Buat artikel baru dan bagikan pengetahuan Anda dengan komunitas</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <form method="POST" action="#" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <!-- Judul Artikel -->
                        <div class="mb-4">
                            <label for="title" class="form-label">
                                <strong>Judul Artikel</strong>
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg" 
                                   id="title" 
                                   name="title" 
                                   placeholder="Masukkan judul artikel Anda"
                                   required>
                            <small class="text-muted">Judul harus ringkas dan menarik</small>
                        </div>

                        <!-- Nama Penulis -->
                        <div class="mb-4">
                            <label for="author" class="form-label">
                                <strong>Nama Penulis</strong>
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg" 
                                   id="author" 
                                   name="author" 
                                   placeholder="Masukkan nama Anda"
                                   required>
                        </div>

                        <!-- Kategori -->
                        <div class="mb-4">
                            <label for="category" class="form-label">
                                <strong>Kategori</strong>
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-lg" id="category" name="category" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="tutorial">Tutorial</option>
                                <option value="tips-tricks">Tips & Trik</option>
                                <option value="news">Berita Teknologi</option>
                                <option value="review">Review</option>
                                <option value="others">Lainnya</option>
                            </select>
                        </div>

                        <!-- Gambar -->
                        <div class="mb-4">
                            <label for="image" class="form-label">
                                <strong>Gambar Artikel</strong>
                            </label>
                            <div class="input-group">
                                <input type="file" 
                                       class="form-control" 
                                       id="image" 
                                       name="image" 
                                       accept="image/*">
                            </div>
                            <small class="text-muted">Format: JPG, PNG, GIF (Max 5MB)</small>
                        </div>

                        <!-- Ringkasan -->
                        <div class="mb-4">
                            <label for="excerpt" class="form-label">
                                <strong>Ringkasan Artikel</strong>
                                <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" 
                                      id="excerpt" 
                                      name="excerpt" 
                                      rows="3" 
                                      placeholder="Tulis ringkasan artikel Anda"
                                      required></textarea>
                            <small class="text-muted">Ringkasan yang baik akan meningkatkan pembaca</small>
                        </div>

                        <!-- Isi Artikel -->
                        <div class="mb-4">
                            <label for="content" class="form-label">
                                <strong>Isi Artikel</strong>
                                <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" 
                                      id="content" 
                                      name="content" 
                                      rows="8" 
                                      placeholder="Tulis isi artikel Anda di sini. Anda bisa menggunakan format plain text."
                                      required></textarea>
                            <small class="text-muted">Minimal 100 karakter dan maksimal 5000 karakter</small>
                        </div>

                        <!-- Tags -->
                        <div class="mb-4">
                            <label for="tags" class="form-label">
                                <strong>Tags</strong>
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="tags" 
                                   name="tags" 
                                   placeholder="Pisahkan dengan koma: PHP, CodeIgniter, Web Development">
                            <small class="text-muted">Tags membantu pembaca menemukan artikel Anda</small>
                        </div>

                        <!-- Checkbox -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="publish" name="publish" checked>
                                <label class="form-check-label" for="publish">
                                    Publikasikan artikel ini setelah dibuat
                                </label>
                            </div>

                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="notify" name="notify">
                                <label class="form-check-label" for="notify">
                                    Beri notifikasi ke subscriber tentang artikel ini
                                </label>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
                            <a href="<?= base_url('blog') ?>" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Buat Artikel
                            </button>
                        </div>

                        <!-- Alert Info -->
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <h4 class="alert-heading"><i class="fas fa-info-circle"></i> Panduan</h4>
                            <p class="mb-0">
                                Pastikan artikel Anda original, informatif, dan bebas dari kesalahan penulisan. 
                                Tim kami akan melakukan review sebelum publikasi.
                            </p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Preview -->
            <div class="mt-5">
                <h4 class="mb-3">Format Penulisan Artikel</h4>
                <div class="card bg-light">
                    <div class="card-body">
                        <h6><i class="fas fa-code"></i> Tips Penulisan:</h6>
                        <ul>
                            <li>Gunakan heading yang jelas untuk membagi bagian</li>
                            <li>Tulis dalam bahasa yang mudah dipahami</li>
                            <li>Berikan contoh kode jika diperlukan</li>
                            <li>Sertakan referensi atau sumber yang Anda gunakan</li>
                            <li>Review artikel sebelum publikasi</li>
                        </ul>

                        <h6 class="mt-3"><i class="fas fa-pencil-alt"></i> Contoh Struktur Artikel:</h6>
                        <pre><code>Pendahuluan
- Jelaskan topik dengan singkat
- Tunjukkan relevansi dengan pembaca

Isi Utama
- Bagian 1
- Bagian 2
- Bagian 3

Contoh Praktik
- Berikan contoh kode atau implementasi

Kesimpulan
- Rangkum poin-poin penting
- Berikan saran atau call-to-action</code></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control:focus,
    .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    .card {
        border: none;
    }
</style>

<?= $this->endSection() ?>
