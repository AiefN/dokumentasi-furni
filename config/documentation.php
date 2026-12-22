<?php

return [
    'categories' => [
        [
            'id' => 'customer-docs',
            'label' => '01 / Pelanggan',
            'title' => 'Fitur Pelanggan',
            'description' => 'Ringkasan fitur untuk menjelajah produk, bertransaksi, dan memantau pesanan.',
            'items' => [
                ['title' => 'Halaman publik & katalog', 'description' => 'Lihat informasi toko dan produk. Cari produk dengan saran otomatis, filter halaman berisi 5 produk, lalu cek stok, ulasan, dan varian.', 'status' => 'Tersedia'],
                ['title' => 'Akun & akses', 'description' => 'Masuk dan keluar sebagai member. Akun banned ditolak; akun suspended tetap dapat menjelajah, tetapi tidak dapat checkout atau mengirim ulasan.', 'status' => 'Tersedia'],
                ['title' => 'Keranjang & checkout', 'description' => 'Kelola keranjang dan varian produk, pilih atau simpan alamat, gunakan kupon, cek ongkir, lalu pilih pembayaran bank atau QR. Pesanan menahan stok selama 30 menit.', 'status' => 'Tersedia'],
                ['title' => 'Pesanan & pembayaran', 'description' => 'Pantau status pesanan, bayar dengan QR atau unggah bukti transfer (maks. 8 MB), batalkan pesanan yang memenuhi syarat, atau beli ulang.', 'status' => 'Tersedia'],
                ['title' => 'Tracking, retur & ulasan', 'description' => 'Lacak pengiriman melalui Biteship atau mode simulasi. Ajukan retur untuk pesanan berproteksi, dan kirim ulasan dengan rating 1–5.', 'status' => 'Tersedia'],
            ],
        ],
        [
            'id' => 'admin-docs',
            'label' => '02 / Admin',
            'title' => 'Fitur Admin',
            'description' => 'Admin dan Super Admin mengelola operasional toko sesuai batas akses masing-masing.',
            'items' => [
                ['title' => 'Dashboard', 'description' => 'Lihat ringkasan penjualan, pesanan, produk, pelanggan, retur, stok rendah, dan produk terlaris.', 'status' => 'Tersedia'],
                ['title' => 'Produk', 'description' => 'Lihat, tambah, ubah, dan hapus produk serta kelola gambar (JPEG, PNG, JPG, atau WEBP; maks. 2 MB).', 'status' => 'Tersedia'],
                ['title' => 'Varian produk', 'description' => 'Lihat, tambah, ubah, dan hapus varian produk untuk menjaga pilihan produk tetap lengkap.', 'status' => 'Tersedia'],
                ['title' => 'Pesanan & pengiriman', 'description' => 'Periksa pembayaran, ubah status pesanan, kelola resi, dan lihat riwayat tracking. Perubahan status tertentu juga memperbarui stok.', 'status' => 'Tersedia'],
                ['title' => 'Kupon', 'description' => 'Buat, lihat, ubah, dan hapus kupon nominal atau persentase dengan minimum belanja dan masa berlaku.', 'status' => 'Tersedia'],
                ['title' => 'Pelanggan & akun admin', 'description' => 'Filter pelanggan dan ubah status akun. Admin biasa tidak dapat mengubah akun Admin atau Super Admin; Super Admin dapat mengelola akun admin.', 'status' => 'Tersedia'],
                ['title' => 'Retur & laporan', 'description' => 'Tinjau dan setujui atau tolak retur. Lihat laporan penjualan berdasarkan tanggal dan status, lalu ekspor ke Excel.', 'status' => 'Tersedia'],
            ],
        ],
        [
            'id' => 'super-admin-docs',
            'label' => '03 / Super Admin',
            'title' => 'Fitur Super Admin',
            'description' => 'Super Admin memiliki seluruh kemampuan Admin serta akses tambahan untuk mengelola akun dan konfigurasi sistem.',
            'items' => [
                ['title' => 'Seluruh fitur Admin', 'description' => 'Menggunakan semua fitur operasional Admin, termasuk dashboard, produk, pesanan, pelanggan, kupon, retur, laporan, dan pengaturan.', 'status' => 'Tersedia'],
                ['title' => 'Kelola akun Admin', 'description' => 'Menambah, melihat, memperbarui, dan menonaktifkan akun Admin.', 'status' => 'Tersedia'],
                ['title' => 'Kelola hak akses Admin', 'description' => 'Menentukan atau memperbarui batas akses Admin sesuai kebutuhan operasional.', 'status' => 'Tersedia'],
                ['title' => 'Pengaturan & aktivitas', 'description' => 'Mengatur tema website dan melihat seluruh catatan aktivitas sistem.', 'status' => 'Tersedia'],
                ['title' => 'Pengembalian dana otomatis', 'description' => 'Mengatur dan memantau proses pengembalian dana otomatis untuk pesanan yang memenuhi syarat.', 'status' => 'Tersedia'],
                ['title' => 'Hapus pelanggan & edit akun Admin', 'description' => 'Menghapus data pelanggan serta mengubah akun Admin. Fitur ini hanya dapat dilakukan oleh Super Admin.', 'status' => 'Tersedia'],
                ['title' => 'Konfigurasi sistem', 'description' => 'Mengelola konfigurasi sistem dan aturan operasional yang tidak dapat diubah oleh Admin biasa.', 'status' => 'Tersedia'],
            ],
        ],
        [
            'id' => 'crud-docs',
            'label' => '04 / Pengujian',
            'title' => 'Pengujian CRUD Produk',
            'description' => 'Pengujian dasar pengelolaan produk menggunakan akun Super Admin.',
            'items' => [
                ['title' => 'Create — tambah produk', 'description' => 'Isi nama, harga, stok, berat, deskripsi, dan gambar, lalu simpan produk.', 'status' => 'Berhasil'],
                ['title' => 'Read — lihat produk', 'description' => 'Pastikan produk yang tersimpan muncul di halaman daftar produk.', 'status' => 'Berhasil'],
                ['title' => 'Update — ubah produk', 'description' => 'Ubah informasi produk, simpan, lalu pastikan perubahan tampil.', 'status' => 'Berhasil'],
                ['title' => 'Delete — hapus produk', 'description' => 'Hapus produk dan pastikan produk tidak lagi muncul di daftar.', 'status' => 'Berhasil'],
            ],
        ],
        [
            'id' => 'email-notification-docs',
            'label' => '05 / Email',
            'title' => 'Notifikasi Email',
            'description' => 'Email dikirim kepada Admin saat ada pesan kontak atau pesanan baru.',
            'items' => [
                ['title' => 'Pesan dari formulir kontak', 'description' => 'Email memuat nama, alamat email, dan pesan yang dikirim melalui halaman Contact.', 'status' => 'Terimplementasi'],
                ['title' => 'Pesanan baru', 'description' => 'Email dikirim setelah checkout dan memuat nomor pesanan, data pelanggan, detail produk, serta total pembayaran.', 'status' => 'Terimplementasi'],
                ['title' => 'Cara menguji', 'description' => 'Atur email di file .env, kirim formulir kontak dan lakukan checkout, lalu periksa kotak masuk Admin.', 'status' => 'Panduan'],
            ],
        ],
    ],
];
