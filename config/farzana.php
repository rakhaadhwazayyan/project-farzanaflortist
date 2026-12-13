<?php

return [
    'nama' => 'Farzana Florist',
    'tagline' => 'Papan bunga custom untuk setiap momen berharga',
    'alamat' => 'Rokan Hilir, Riau',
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
        'Papan Bunga Standar',
        'Papan Bunga Premium (Styrofoam)',
        'Papan Bunga Akrilik',
        'Papan Bunga Mini',
        'Standing Flower',
    ],
    'ukuran' => [
        'Kecil (1 x 1,5 m)',
        'Standar (2 x 1,5 m)',
        'Besar (2,5 x 2 m)',
        'Jumbo (3 x 2 m)',
    ],
];
