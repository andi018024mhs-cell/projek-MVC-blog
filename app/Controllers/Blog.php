<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Blog extends Controller
{
    /**
     * Data artikel dalam bentuk array statis
     */
    private $articles = [
        [
            'id' => 1,
            'title' => 'Cara Memulai Belajar CodeIgniter 4',
            'author' => 'Andi Ahmad',
            'date' => '2026-01-15',
            'content' => 'CodeIgniter 4 adalah framework PHP yang modern dan powerful. Dalam tutorial ini, kita akan mempelajari cara memulai pembelajaran CodeIgniter 4 dari dasar.',
            'excerpt' => 'Pelajari cara memulai belajar CodeIgniter 4 dari nol hingga mahir...',
            'image' => 'https://via.placeholder.com/400x300?text=CodeIgniter+4'
        ],
        [
            'id' => 2,
            'title' => 'Memahami Arsitektur MVC',
            'author' => 'Jane Smith',
            'date' => '2026-01-20',
            'content' => 'Arsitektur MVC (Model-View-Controller) adalah pola desain yang membagi aplikasi menjadi tiga komponen utama. Mari kita pelajari masing-masing komponen secara mendalam.',
            'excerpt' => 'Pahami konsep Model, View, dan Controller dalam pengembangan web...',
            'image' => 'https://via.placeholder.com/400x300?text=MVC+Architecture'
        ],
        [
            'id' => 3,
            'title' => 'Best Practice dalam Database Query',
            'author' => 'Karolus',
            'date' => '2026-02-01',
            'content' => 'Ketika bekerja dengan database, penting untuk mengikuti best practice agar kode tetap aman dan efisien. Artikel ini membahas teknik query database yang optimal.',
            'excerpt' => 'Tingkatkan performa aplikasi dengan teknik database query yang tepat...',
            'image' => 'https://via.placeholder.com/400x300?text=Database+Query'
        ],
        [
            'id' => 4,
            'title' => 'Keamanan Web: Mencegah XSS dan SQL Injection',
            'author' => 'Komarudin',
            'date' => '2026-02-05',
            'content' => 'Keamanan adalah prioritas utama dalam pengembangan web. Artikel ini membahas cara mencegah serangan XSS (Cross-Site Scripting) dan SQL Injection.',
            'excerpt' => 'Lindungi aplikasi web Anda dari serangan cyber yang umum...',
            'image' => 'https://via.placeholder.com/400x300?text=Web+Security'
        ]
    ];

    /**
     * Menampilkan daftar semua artikel
     */
    public function index()
    {
        $data = [
            'title' => 'Daftar Artikel',
            'articles' => $this->articles
        ];

        return view('blog/index', $data);
    }

    /**
     * Menampilkan isi artikel berdasarkan ID
     *
     * @param int $id ID artikel
     */
    public function detail($id = null)
    {
        // Cari artikel berdasarkan ID
        $article = null;
        foreach ($this->articles as $item) {
            if ($item['id'] == $id) {
                $article = $item;
                break;
            }
        }

        // Jika artikel tidak ditemukan, tampilkan error
        if (!$article) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Artikel tidak ditemukan');
        }

        $data = [
            'title' => $article['title'],
            'article' => $article
        ];

        return view('blog/detail', $data);
    }

    /**
     * Menampilkan halaman statis tentang website
     */
    public function about()
    {
        $data = [
            'title' => 'Tentang Blog Kami',
            'website_name' => 'Blog Teknologi Indonesia',
            'description' => 'Blog Teknologi Indonesia adalah platform berbagi pengetahuan dan pengalaman dalam dunia pemrograman, web development, dan teknologi informasi lainnya.',
            'established' => '2026',
            'vision' => 'Menjadi sumber pengetahuan teknologi yang terpercaya dan mudah diakses oleh semua kalangan',
            'mission' => [
                'Berbagi pengetahuan teknologi berkualitas',
                'Membantu pemula memulai perjalanan coding mereka',
                'Memberikan solusi praktis untuk masalah teknis',
                'Membangun komunitas developer yang solid'
            ]
        ];

        return view('blog/about', $data);
    }

    /**
     * Menampilkan form simulasi tambah artikel
     */
    public function create()
    {
        $data = [
            'title' => 'Buat Artikel Baru'
        ];

        return view('blog/create', $data);
    }
}
