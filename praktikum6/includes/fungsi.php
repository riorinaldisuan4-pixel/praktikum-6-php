<?php

//Fungsi Session


//Pindah Halaman
function pindahke(string $alamatHalaman) : void
{
    header("Location: $alamatHalaman");
    exit;
}

//Menyimpan pesan sekali tampil (flash message)
function aturFlash(string $pesan, string $jenis = "Sukses") : void
{
    $_SESSION["flash"] = [
        "pesan" => $pesan,
        "jenis" => $jenis,
    ];
}

//ambil nilai flash
function ambilFlash(): ? array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

//Pengaman halaman agar wajib login
function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])){
        aturFlash(
            "Silakan melakukan proses login terlebih dahulu",
            "gagal"
        );
        pindahke("login.php");
    }
} 


//Menghitung jumlah seluruh barang yang ada di keranjang

function jumlahDikeranjang(): int
{
    return array_sum($_SESSION["keranjang"] ?? []);
}

// Menghitung harga setelah diskon produk
function hargaSetelahDiskon(float $harga, float $diskon): float
{
    return $harga - ($harga * $diskon / 100);
}

// Mengubah angka menjadi format Rupiah
function formatRupiah(float $angka): string
{
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Menghitung diskon tambahan berdasarkan total belanja
function diskonBelanja(float $totalBelanja): float
{
    if ($totalBelanja >= 500000) {
        return $totalBelanja * 0.10;
    }

    return 0;
}

// Mengamankan output HTML
function e(string $teks): string
{
    return htmlspecialchars(
        $teks,
        ENT_QUOTES,
        'UTF-8'
    );
}