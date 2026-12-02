<?php

// Pengaturan toko. Ubah nilainya lewat file .env, bukan di sini.
return [
    'name'    => env('SHOP_NAME', 'Preset Studio'),
    'tagline' => env('SHOP_TAGLINE', 'Preset foto siap pakai, bayar langsung, unduh seketika'),

    // Kontak penjual (N7: sebaiknya nomor/email khusus jualan).
    // WhatsApp format internasional tanpa + dan tanpa 0 di depan, contoh: 6281234567890
    'whatsapp'     => env('SHOP_WHATSAPP', '6281234567890'),
    'seller_email' => env('SHOP_SELLER_EMAIL', 'penjual@example.com'),
    'hours'        => env('SHOP_HOURS', 'Setiap hari, 08.00 - 21.00 WITA'),

    // Masa berlaku link unduhan setelah lunas (N9).
    'download_days'  => (int) env('SHOP_DOWNLOAD_DAYS', 7),
    // Maksimal berapa kali file boleh diunduh per pesanan (mengurangi penyebaran link).
    'download_limit' => (int) env('SHOP_DOWNLOAD_LIMIT', 5),

    // Akun admin awal (dipakai AdminSeeder). Tidak ada password bawaan: wajib diisi di .env.
    'admin_email'    => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),

    // 'simulation' = pembayaran palsu untuk demo/tugas (tanpa akun gateway).
    // 'midtrans'   = pembayaran sungguhan via Midtrans Snap.
    'payment_driver' => env('PAYMENT_DRIVER', 'simulation'),

    'midtrans' => [
        'server_key'    => env('MIDTRANS_SERVER_KEY'),
        'client_key'    => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
    ],

    // Metode pembayaran + instruksinya (F6). Ditampilkan di halaman pembayaran dan halaman info.
    'payment_methods' => [
        'qris' => [
            'label' => 'QRIS',
            'steps' => [
                'Pilih QRIS dari pilihan pembayaran yang tersedia pada payment gateway.',
                'Pindai kode QR yang ditampilkan, periksa nominal, lalu konfirmasi pembayaran.',
            ],
        ],
        'virtual_account' => [
            'label' => 'Virtual Account (Transfer Bank)',
            'steps' => [
                'Pilih bank pada payment gateway dan salin nomor virtual account yang ditampilkan.',
                'Transfer sesuai nominal yang tertera; status pesanan diperbarui setelah pembayaran terverifikasi.',
            ],
            'accounts' => [
                'BCA'     => ['code' => '8808 0812 3456 7890', 'holder' => 'Preset Studio', 'logo' => 'images/pay/bca.svg'],
                'BNI'     => ['code' => '8812 0812 3456 7890', 'holder' => 'Preset Studio', 'logo' => 'images/pay/bni.svg'],
                'BRI'     => ['code' => '8881 0812 3456 7890', 'holder' => 'Preset Studio', 'logo' => 'images/pay/bri.svg'],
                'Mandiri' => ['code' => '8950 8081 2345 6789', 'holder' => 'Preset Studio', 'logo' => 'images/pay/mandiri.svg'],
                'Permata' => ['code' => '8528 0812 3456 7890', 'holder' => 'Preset Studio', 'logo' => 'images/pay/permata.svg'],
            ],
        ],
        'ewallet' => [
            'label' => 'Dompet Digital (GoPay, ShopeePay, DANA, dll.)',
            'steps' => [
                'Pilih dompet digital pada payment gateway dan ikuti instruksi yang ditampilkan.',
                'Periksa nominal dan konfirmasi pembayaran melalui aplikasi dompet digital.',
            ],
            'accounts' => [
                'GoPay'     => ['code' => '0812-3456-7890', 'holder' => 'Preset Studio', 'logo' => 'images/pay/gopay.svg'],
                'ShopeePay' => ['code' => '0812-3456-7890', 'holder' => 'Preset Studio', 'logo' => 'images/pay/shopeepay.svg'],
                'DANA'      => ['code' => '0812-3456-7890', 'holder' => 'Preset Studio', 'logo' => 'images/pay/dana.svg'],
                'OVO'       => ['code' => '0812-3456-7890', 'holder' => 'Preset Studio', 'logo' => 'images/pay/ovo.svg'],
            ],
        ],
    ],
];
