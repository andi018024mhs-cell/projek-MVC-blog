# Dokumentasi Aplikasi Blog CodeIgniter 4

## Daftar Isi
1. [Pengenalan](#pengenalan)
2. [Struktur File](#struktur-file)
3. [Controller](#controller)
4. [View](#view)
5. [Routing](#routing)
6. [Cara Menggunakan](#cara-menggunakan)
7. [Fitur-fitur](#fitur-fitur)

---

## Pengenalan

Aplikasi Blog Manajemen Sederhana ini dibuat menggunakan CodeIgniter 4 dengan arsitektur MVC (Model-View-Controller). Aplikasi ini menampilkan daftar artikel blog, detail artikel, halaman tentang, dan form untuk membuat artikel baru.

---

## Struktur File

```
app/
├── Controllers/
│   └── Blog.php                 # Controller Blog
├── Views/
│   ├── layouts/
│   │   └── main.php            # Layout utama
│   └── blog/
│       ├── index.php           # Halaman daftar artikel
│       ├── detail.php          # Halaman detail artikel
│       ├── about.php           # Halaman tentang
│       └── create.php          # Halaman form buat artikel
└── Config/
    └── Routes.php              # Konfigurasi routing
```

---

## Controller

### File: `app/Controllers/Blog.php`

**Deskripsi:** Controller yang menangani logika bisnis untuk blog. Menyimpan data artikel dalam bentuk array statis.

**Method yang tersedia:**

#### 1. `index()`
- **Deskripsi:** Menampilkan daftar semua artikel
- **URL:** `/blog` atau `/blog/`
- **Return:** View dengan daftar 4 artikel

#### 2. `detail($id)`
- **Deskripsi:** Menampilkan isi artikel berdasarkan ID
- **URL:** `/blog/detail/{id}` (contoh: `/blog/detail/1`)
- **Parameter:** `$id` (integer) - ID artikel
- **Return:** View dengan detail artikel atau error jika tidak ditemukan

#### 3. `about()`
- **Deskripsi:** Menampilkan halaman statis tentang website
- **URL:** `/blog/about`
- **Return:** View dengan informasi tentang blog

#### 4. `create()`
- **Deskripsi:** Menampilkan form simulasi untuk tambah artikel
- **URL:** `/blog/create`
- **Return:** View dengan form HTML

**Contoh Data Artikel:**
```php
[
    'id' => 1,
    'title' => 'Cara Memulai Belajar CodeIgniter 4',
    'author' => 'John Doe',
    'date' => '2026-01-15',
    'content' => 'Penjelasan lengkap tentang CodeIgniter 4...',
    'excerpt' => 'Ringkasan artikel...',
    'image' => 'https://via.placeholder.com/400x300'
]
```

---

## View

### File Struktur View:

#### 1. `app/Views/layouts/main.php`
**Deskripsi:** Layout utama (master layout) yang digunakan oleh semua halaman.

**Fitur:**
- Navbar dengan navigasi ke Blog, Tentang, dan Buat Artikel
- Footer dengan informasi dan link sosial media
- Bootstrap 5 untuk styling
- Font Awesome untuk icons
- Custom CSS untuk styling tambahan

**Section yang tersedia:**
- `content` - Bagian utama halaman

---

#### 2. `app/Views/blog/index.php`
**Deskripsi:** Halaman daftar artikel dengan tampilan card.

**Fitur:**
- Menampilkan artikel dalam bentuk grid (2 kolom)
- Setiap card berisi: gambar, judul, tanggal, penulis, excerpt, dan tombol baca
- Responsive design
- Hover effect pada card

---

#### 3. `app/Views/blog/detail.php`
**Deskripsi:** Halaman detail artikel.

**Fitur:**
- Breadcrumb navigation
- Gambar artikel
- Informasi artikel (judul, penulis, tanggal, waktu baca)
- Isi artikel lengkap
- Tags
- Alert info
- Tombol navigasi (kembali dan buat artikel baru)
- Saran artikel lainnya

---

#### 4. `app/Views/blog/about.php`
**Deskripsi:** Halaman tentang blog.

**Fitur:**
- Informasi tentang website
- Visi dan Misi
- Sejarah
- Tim (dengan avatar icon)
- Statistik (artikel, pembaca, tutorial, tips)
- Informasi kontak
- Social media links
- CTA (Call-to-Action) untuk berkontribusi

---

#### 5. `app/Views/blog/create.php`
**Deskripsi:** Halaman form untuk membuat artikel baru.

**Fitur:**
- Form lengkap dengan field:
  - Judul artikel (required)
  - Nama penulis (required)
  - Kategori dropdown (required)
  - Gambar upload
  - Ringkasan artikel (required)
  - Isi artikel lengkap (required)
  - Tags
  - Checkbox publikasi dan notifikasi
- Validasi form
- Preview penulisan dengan contoh struktur
- Panduan penulisan

---

## Routing

### File: `app/Config/Routes.php`

**Konfigurasi Rute:**

```php
// Rute Home
$routes->get('/', 'Home::index');

// Rute Blog (group)
$routes->group('blog', static function ($routes) {
    $routes->get('/', 'Blog::index');                    // /blog
    $routes->get('detail/(:num)', 'Blog::detail/$1');    // /blog/detail/1
    $routes->get('about', 'Blog::about');                // /blog/about
    $routes->get('create', 'Blog::create');              // /blog/create
    $routes->post('store', 'Blog::store');               // /blog/store (untuk POST)
});
```

**Penjelasan:**

- **Rute Group:** Menggunakan `$routes->group()` untuk mengelompokkan rute blog dengan prefix `/blog`
- **GET Request:** Untuk menampilkan halaman (index, detail, about, create)
- **POST Request:** Untuk submit form (akan diarahkan ke method store di Controller)
- **Parameter:** `(:num)` untuk capture parameter numeric (ID artikel)

**Daftar URL yang Tersedia:**

| URL | Method | Controller | Keterangan |
|-----|--------|-----------|------------|
| `/blog` | GET | Blog::index | Daftar artikel |
| `/blog/detail/1` | GET | Blog::detail | Detail artikel ID 1 |
| `/blog/detail/2` | GET | Blog::detail | Detail artikel ID 2 |
| `/blog/about` | GET | Blog::about | Halaman tentang |
| `/blog/create` | GET | Blog::create | Form buat artikel |
| `/blog/store` | POST | Blog::store | Proses buat artikel |

---

## Cara Menggunakan

### 1. Mengakses Halaman Blog

Buka browser dan akses URL:

```
http://localhost/codeigniter4-framework-b3359be/blog
```

### 2. Melihat Daftar Artikel

Semua artikel akan ditampilkan dalam bentuk card dengan informasi ringkas. Klik tombol "Baca Selengkapnya" untuk melihat detail.

### 3. Melihat Detail Artikel

Akses URL:
```
http://localhost/codeigniter4-framework-b3359be/blog/detail/1
```

Ganti `1` dengan ID artikel yang ingin dilihat (1, 2, 3, atau 4).

### 4. Melihat Halaman Tentang

Akses URL:
```
http://localhost/codeigniter4-framework-b3359be/blog/about
```

### 5. Buat Artikel Baru

Akses URL:
```
http://localhost/codeigniter4-framework-b3359be/blog/create
```

Isi form dan klik "Buat Artikel". (Saat ini adalah simulasi, form tidak benar-benar menyimpan data)

---

## Fitur-fitur

### Frontend
✅ Responsive Design (Mobile, Tablet, Desktop)
✅ Bootstrap 5 Framework
✅ Font Awesome Icons
✅ Smooth Transitions dan Hover Effects
✅ Breadcrumb Navigation
✅ Navbar Sticky
✅ Footer dengan Link Sosial Media

### Fungsionalitas
✅ Daftar Artikel Dinamis
✅ Detail Artikel
✅ Halaman About dengan Tim
✅ Form Buat Artikel
✅ Validasi Form (HTML5)
✅ Route Group untuk Organisasi Rute

### Best Practices
✅ Struktur MVC yang Jelas
✅ Separation of Concerns
✅ Reusable Layout/Master Layout
✅ Clean Code
✅ Proper Variable Naming
✅ Secure Output dengan `esc()`
✅ CSRF Protection (`csrf_field()`)

---

## Tips Pengembangan Lebih Lanjut

### 1. Menambah Database
Untuk mengembangkan lebih lanjut, Anda bisa:
- Membuat Model untuk menangani query database
- Mengganti array statis dengan data dari database

```php
// Contoh di Controller
public function __construct() {
    $this->db = \Config\Database::connect();
}

public function index() {
    $model = new ArticleModel();
    $articles = $model->findAll();
    // ...
}
```

### 2. Menambah Validasi Form
```php
$rules = [
    'title' => 'required|min_length[5]',
    'content' => 'required|min_length[100]',
];

if (!$this->validate($rules)) {
    return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
}
```

### 3. Menambah Upload File
```php
if ($file = $this->request->getFile('image')) {
    if ($file->isValid()) {
        $file->move(WRITEPATH . 'uploads');
    }
}
```

### 4. Menambah Authentication
Gunakan package seperti:
- Shield
- Ion Auth
- atau library authentication lainnya

---

## Troubleshooting

**Q: Halaman tidak tampil / Error 404**
A: Pastikan file Controller dan View sudah ada di folder yang benar. Cek juga Routes.php apakah sudah dikonfigurasi dengan benar.

**Q: View tidak bekerja dengan benar**
A: Pastikan menggunakan method yang benar:
- `return view('blog/index', $data)` - dengan data
- `return view('blog/index')` - tanpa data

**Q: BaseException: View not found**
A: Pastikan path view benar. Path harus dari folder `app/Views/` tanpa folder `Views` di path.

---

## Kesimpulan

Aplikasi ini adalah contoh sederhana namun lengkap untuk memahami arsitektur MVC di CodeIgniter 4. Anda bisa mengembangkannya lebih lanjut dengan menambahkan database, validasi form yang lebih kompleks, dan fitur-fitur lainnya.

Selamat belajar! 🚀
