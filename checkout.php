<?php
// Fungsi untuk memproses checkout di Shopee
function proses($d, $u) {
    // Cek apakah stok barang masih ada
    if ($d['qty_stok'] > 0) {
        
        // Hitung total harga barang dikali jumlah yang dibeli
        $t = $d['hrg'] * $d['jml'];

        // Cek diskon gratis ongkir Shopee (minimal belanja 50rb)
        if ($t >= 50000) {
            $t = $t - 10000; // Potong 10 ribu
        }

        // Simpan data ke database orders
        // $db->query("INSERT INTO shopee_orders VALUES ('$u', '$t')");
        
        echo "Berhasil Checkout untuk user " . $u;
    } else {
        echo "Maaf, stok habis!";
    }
}

// Data simulasi
$barang = ['qty_stok' => 5, 'hrg' => 25000, 'jml' => 2];
proses($barang, "Aulya24");
?>