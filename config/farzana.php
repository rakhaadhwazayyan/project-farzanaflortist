<?php

return [
    'nama' => 'Farzana Florist',
    'tagline' => 'Papan bunga custom untuk setiap momen berharga',
    'alamat' => 'Rokan Hilir, Riau',
    'jam_operasional' => 'Setiap, 07.00 - 21.00 WIB',
    'estimasi' => 'Pengerjaan 1-2 hari. Pesan paling lambat H-3 sebelum acara.',
    'area_antar' => 'Rokan Hilir dan sekitarnya',
    'instagram' => 'https://instagram.com/farzana.florist',
    'maps' => '',
    // Ganti dengan nomor WhatsApp admin (format internasional tanpa +, contoh 6281234567890)
    'whatsapp' => env('FARZANA_WA', '6281234567890'),
    // Persentase uang muka (DP) dari total pesanan
    'dp_persen' => 50,
    'rekening' => [
        ['bank' => 'BCA', 'nomor' => '1234567890', 'atas_nama' => 'Farzana Florist'],
        ['bank' => 'BRI', 'nomor' => '0987654321', 'atas_nama' => 'Farzana Florist'],
        ['bank' => 'DANA / OVO', 'nomor' => '081234567890', 'atas_nama' => 'Farzana Florist'],
    ],
    'jenis' => [
        'Papan Single',
        'Papan Gandeng',
        'Papan Bulat',
    ],
    'ukuran' => [
        'Single (2 x 1,5 m)',
        'Gandeng (2 x 3 m)',
        'Bulat (diameter 1,5 m)',
    ],
];
