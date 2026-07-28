<?php

class Book
{
    public $tajuk;
    public $penulis;

    //1. CONSTRUCTOR - Berjalan automatik bila 'new Book()' dipanggil
    public function __construct($tajukAwal, $penulisAwal)
    {
        $this->tajuk = $tajukAwal;
        $this->penulis = $penulisAwal;
        echo "[Construct] Objek '{$this->tajuk}' telah dicipta!\n";
    }

    public function getSummary()
    {
        return "Buku: " . $this->tajuk . " | Penulis: " . $this->penulis;
    }

    // 2. DESTRUCTOR - Berjalan automatik bila skrip PHP tamat
    public function __destruct()
    {
        echo "[Destruct] Objek '{$this->tajuk}' telah dipadam dari memori.\n";
    }
}

// ==========================================
// PENGGUNAAN (Lihat betapa bersihnya kod sekarang!)
// ==========================================

// Kita hantar terus data dalam kurungan new Book()
$book1 = new Book("Dharmawijaya", "Asrul Effendi");
$book2 = new Book("Hero Kampung Talang", "Adi Irman");

echo $book1->getSummary() . "\n";
echo $book2->getSummary() . "\n";

echo "--- Skrip Hampir Tamat ---\n";

// Apabila skrip melepasi baris terakhir, __destruct() akan dipanggil automatik!
