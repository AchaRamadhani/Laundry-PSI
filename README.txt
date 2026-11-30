FITUR TOMBOL WHATSAPP PROMO SEGMENTASI

Salin file berikut ke proyek Laravel:

SegmentasiController.php
  app/Http/Controllers/SegmentasiController.php

index.blade.php
  resources/views/segmentasi/index.blade.php

admin.css
  public/css/admin.css

Di tabel Segmentasi akan muncul kolom Aksi dengan tombol WhatsApp aktif untuk semua segmen: Loyal mendapat draf pesan reward, Potensial mendapat sapaan dan info layanan/promo, dan Kurang Aktif mendapat draf ajakan kembali. Tombol nonaktif hanya muncul jika nomor telepon tidak tersedia atau tidak valid. Nomor Indonesia berawalan 0 atau 8 diubah ke format internasional untuk tautan wa.me.

Klik tombol membuka chat WhatsApp dengan pesan yang sudah disiapkan. Admin tetap memeriksa dan menekan Kirim sendiri; aplikasi tidak mengirim pesan otomatis.
