# Topik 4: Access Specifiers (Visibility Modifiers)

Access Specifiers ialah kawalan keselamatan (pintu kunci) yang mengawal bagaimana **Properties** dan **Methods** boleh dicapai.

---

## 3 Jenis Access Specifiers

| Specifier | Kebenaran Akses | Analogi |
| :--- | :--- | :--- |
| `public` | Boleh dicapai dari **mana-mana sahaja** (Luar class, dalam class, atau class anak). | Ruang Tamu |
| `private` | Hanya boleh dicapai dari **DALAM CLASS ITU SENDIRI**. | Bilik Tidur |
| `protected` | Boleh dicapai dari **Class itu sendiri DAN Class Anak (Inheritance)** sahaja. | Harta Pusaka |

---

## Mengapa Perlu `private`? (Encapsulation)

Menjadikan property sebagai `private` menghalang data penting diubah secara terus dari luar tanpa sebarang kawalan keselamatan (validation).

Untuk mengakses data `private`, kita menggunakan fungsi khas di dalam class:
* **Getter:** Method awam untuk **membaca/mengambil** nilai data private.
* **Setter:** Method awam untuk **mengubah/menetapkan** nilai data private.

---

## Contoh Kod: `public` vs `private` (Getter & Setter)

```php
<?php

class Pengguna {
    // Public: Boleh dicapai dari luar secara terus
    public $nama;

    // Private: Rahsia internal, tidak boleh dicapai terus dari luar
    private $password;

    // SETTER: Method untuk kemaskini password secara selamat
    public function setPassword($passwordBaru) {
        // Kawalan keselamatan (validation)
        if (strlen($passwordBaru) >= 6) {
            $this->password =$passwordBaru;
            return "Kata laluan berjaya dikemaskini!";
        }
        return "Ralat: Kata laluan mestilah sekurang-kurangnya 6 aksara!";
    }

    // GETTER: Method untuk semak jika password telah ditetapkan
    public function getPasswordStatus() {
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