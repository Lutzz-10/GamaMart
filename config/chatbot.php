<?php

return [
    'groq' => [
        'api_key' => env('GROQ_API_KEY'),
        'model' => env('GROQ_MODEL', 'llama-3.1-8b-instant'),
        'endpoint' => env('GROQ_API_ENDPOINT', 'https://api.groq.com/openai/v1/chat/completions'),
        'timeout' => (int) env('CHATBOT_TIMEOUT', 10),
        'max_tokens' => (int) env('CHATBOT_MAX_TOKENS', 450),
        'temperature' => (float) env('CHATBOT_TEMPERATURE', 0.4),
    ],

    'fallback_message' => 'Maaf, asisten AI sedang sibuk atau mengalami gangguan koneksi. Silakan pilih salah satu pertanyaan cepat di bawah ini untuk mendapatkan jawaban instan:',

    'templates' => [
        [
            'id' => 'cara_belanja',
            'question' => 'Bagaimana cara belanja di GAMA MART?',
            'keywords' => ['cara belanja', 'cara pesan', 'cara beli', 'order', 'checkout', 'keranjang'],
            'answer' => "Cara belanja di GAMA MART:\n1. Pilih produk di halaman Katalog.\n2. Untuk produk GAMA MART, pilih jumlah/ukuran lalu klik Tambah ke Keranjang.\n3. Buka Keranjang dan lanjutkan ke Checkout untuk mengisi alamat pengiriman.\n4. Lakukan pembayaran dan unggah bukti transfer pada halaman pesanan.\n\nUntuk produk Affiliate, klik tombol beli untuk langsung diarahkan ke marketplace resmi terkait.",
        ],
        [
            'id' => 'metode_pembayaran',
            'question' => 'Apa saja metode pembayarannya?',
            'keywords' => ['bayar', 'pembayaran', 'transfer', 'rekening', 'bukti transfer', 'metode'],
            'answer' => 'Saat ini transaksi produk GAMA MART menggunakan metode Transfer Bank Manual. Setelah membuat pesanan di halaman Checkout, Anda dapat melihat nomor rekening tujuan dan mengunggah bukti transfer agar pesanan segera diverifikasi oleh admin.',
        ],
        [
            'id' => 'produk_affiliate',
            'question' => 'Apa bedanya produk GAMA MART dan Affiliate?',
            'keywords' => ['affiliate', 'afiliasi', 'beda', 'perbedaan', 'marketplace', 'shopee', 'tokopedia'],
            'answer' => "GAMA MART menyediakan dua jenis produk:\n• Produk GAMA MART: Stok dikelola langsung oleh kami, dibeli lewat keranjang & checkout di website ini.\n• Produk Affiliate: Produk pilihan terkurasi dari marketplace terpercaya. Saat diklik, Anda akan diarahkan ke toko resmi di marketplace tersebut untuk menyelesaikan transaksi.",
        ],
        [
            'id' => 'cek_pesanan',
            'question' => 'Bagaimana cara cek status pesanan?',
            'keywords' => ['status', 'cek pesanan', 'riwayat', 'lacak', 'tracking', 'dikirim', 'pesanan saya'],
            'answer' => 'Untuk melihat status pesanan, silakan login ke akun Anda lalu buka menu Akun > Riwayat Pesanan (/account/orders). Di sana Anda bisa memantau status verifikasi pembayaran hingga pengiriman.',
        ],
        [
            'id' => 'ukuran_fashion',
            'question' => 'Apakah ada panduan ukuran untuk produk fashion?',
            'keywords' => ['ukuran', 'size', 'size chart', 'baju', 'celana', 'fashion', 'stok ukuran'],
            'answer' => 'Ya! Pada halaman detail produk fashion, Anda dapat melihat ketersediaan stok per ukuran serta gambar Panduan Ukuran (Size Chart) jika tersedia, sehingga Anda bisa memilih ukuran yang paling pas sebelum menambahkannya ke keranjang.',
        ],
        [
            'id' => 'akun_login',
            'question' => 'Apakah harus login untuk belanja?',
            'keywords' => ['login', 'daftar', 'register', 'akun', 'google', 'masuk'],
            'answer' => 'Anda bebas menjelajahi katalog dan produk affiliate tanpa login. Namun, untuk menambahkan produk GAMA MART ke keranjang, melakukan checkout, dan melihat riwayat pesanan, Anda perlu login terlebih dahulu (tersedia juga login cepat dengan Google).',
        ],
    ],
];
