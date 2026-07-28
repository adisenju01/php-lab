<?php

class Pengguna
{
    // Public: Boleh dicapai dari luar secara terus
    public $nama;

    // Private: Rahsia internal, tidak boleh dicapai terus dari luar
    private $password;

    // SETTER: Method untuk kemaskini password secara selamat
    public function setPassword($passwordBaru)
    {
        // Kawalan keselamatan (validation)
        if (strlen($passwordBaru) >= 6) {
            $this->password = $passwordBaru;
            return "Kata laluan berjaya dikemaskini!";
        }
        return "Ralat: Kata laluan mestilah sekurang-kurangnya 6 aksara!";
    }

    // GETTER: Method untuk semak jika password telah ditetapkan
    public function getPasswordStatus()
    {
        if ($this->password) {
            return "Kata laluan sudah ditetapkan.";
        }
        return "Kata laluan belum ditetapkan.";
    }
}

// --- PENGGUNAAN ---
$user = new Pengguna();

// 1. Property PUBLIC (Boleh terus diubah)
$user->nama = "Siti";

// 2. Property PRIVATE (ERROR jika dicapai terus seperti ini)
// $user->password = "123456"; // Fatal Error!

// 3. Cara betul menggunakan SETTER & GETTER
echo $user->setPassword("123456"); // Output: Kata laluan berjaya dikemaskini!
echo "<br>";
echo $user->getPasswordStatus();  // Output: Kata laluan sudah ditetapkan.