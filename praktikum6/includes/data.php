<?php

//Data Pengguna : Password yang disimpan dalam bentuk hash

$pengguna = [
    "admin" => [
        "nama" => "Admin Toko",
        "password" => '$2y$10$cXcUQP0ViC2jbFjOugY4kuUv9C6H.vBidhr8g8kpCqyQO46EYElUG',
    ],
    "rio" => [
        "nama" => "Rio Rinaldi Suan",
        "password" => '$2y$10$YCIGnjDiRVYxo91yRxx0K.CRoEFou/M8LQ//D3S4KPoamtvdq7ovq',
    ],
];


// Nama toko
$namaToko = "Rio Store";

// Data produk
$produk = [
    "P001" => [
        "nama" => "Tas Ransel Laptop",
        "harga" => 250000,
        "diskon" => 10,
        "stok" => 12,
        "ikon" => "🎒",
    ],
    "P002" => [
        "nama" => "Cooling Pad Kipas",
        "harga" => 175000,
        "diskon" => 5,
        "stok" => 15,
        "ikon" => "❄️",
    ],
    "P003" => [
        "nama" => "USB Hub Type-C",
        "harga" => 120000,
        "diskon" => 0,
        "stok" => 20,
        "ikon" => "🔌",
    ],
];
