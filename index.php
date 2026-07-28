<?php

// Class adalah Blueprint

class Kereta
{

    //Cara Menulis Properties

    //1. PROPERTIES (Maklumat / Data)
    public $jenama;
    public $warna;

    //2. METHODS (Tindakan / Fungsi)
    public function bunyikanHon()
    {
        return "Hon bunyi: Bep! Bep!";
    }
}

//Cara Menggunakan Object

//Object adalah hasil daripada Class (Bluperint)
$keretaSaya = new Kereta();

// Menetapkan nilai pada Property
$keretaSaya->jenama = "Proton";
$keretaSaya->warna = "Merah";

// Membaca / Mengambil nilai dari Property
echo "Kereta saya jenama " . $keretaSaya->jenama; // Output: Kereta saya jenama Proton

echo "<br>";

//Memanggil Method (Tindakan)
echo $keretaSaya->bunyikanHon(); // Output: Hon bunyi: Bep! Bep!
