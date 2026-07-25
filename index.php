<?php

// 1. Define Class (Blueprint)

class Product
{

    // Properties (Sifat / Data)
    public $nama;
    public $harga;

    // Define Method (Tindakan / Fungsi)
    public function paparkanMaklumat()
    {
        // Guna $this untuk access property dalam class ini
        return "Produk: " . $this->nama . " | Harga: RM" . $this->harga;
    }
}

// ==========================================
// 2. MENCIPTA OBJEK (Instantiation)
// ==========================================

//Objek Pertama
$product1 = new Product();
$product1->nama = "Kopi Latte";
$product1->harga = 10.50;

//Objek Kedua (Guna Blueprint yang sama, data berbeza)
$product2 = new Product();
$product2->nama = "Creme bulee";
$product2->harga = 10.00;

// ==========================================
// 3. MENGGUNAKAN OBJEK
// ==========================================

echo $product1->paparkanMaklumat() . "\n";
// Output: Produk: Kopi Latte | Harga: RM12

echo $product2->paparkanMaklumat() . "\n";
// Output: Produk: Creme bulee | Harga: RM12
