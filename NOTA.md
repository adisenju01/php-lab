# Nota Lengkap PHP OOP: Static Methods, Properties & Scope ($this vs self::)

## 1. Pengenalan Konsep Static

Dalam PHP OOP (Object-Oriented Programming), secara normal kita perlu mencipta **objek (instance)** terlebih dahulu menggunakan kata kunci `new` sebelum boleh mengakses properties atau methods.

Namun, untuk **static**, properties dan methods adalah **milik class itu sendiri**, bukan milik objek spesifik.

> **Analogi Ringkas:**
> - **Instance (Normal):** Cat dinding rumah anda. Setiap rumah yang dibina daripada pelan yang sama boleh mempunyai warna cat yang berbeza.
> - **Static:** Saiz ukuran pada pelan rumah itu sendiri. Pelan tersebut mengandungi maklumat tersendiri tanpa perlu membina rumah fizikal terlebih dahulu.

---

## 2. Perbandingan Sintaks (Syntax)

| Ciri | Normal (Instance) | Static |
| :--- | :--- | :--- |
| **Panggilan dari luar class** | `$objek->namaMethod()` | `NamaClass::namaMethod()` |
| **Panggilan dari dalam class** | `$this->namaProperty` | `self::$namaProperty` |
| **Instantiat (`new`)** | **Wajib** (`$x = new Class`) | **Tidak Perlu** |
| **Penyimpanan Memori** | Unik bagi setiap objek | Berkongsi 1 nilai untuk seluruh class |

---

## 3. Contoh Kod Asas PHP

Berikut ialah contoh penggunaan static helper class:

```php
<?php

class MatematikHelper {
    // 1. Static Property
    public static $pi = 3.14159;

    // 2. Static Method
    public static function kiraLuasBulatan($jejari) {
        // Guna 'self::$pi' untuk capai static property di dalam class
        return self::$pi * ($jejari * $jejari);
    }
}

// --- CARA GUNA ---
// Tiada '$helper = new MatematikHelper();' dilakukan!
// Kita guna Scope Resolution Operator (::) terus pada nama class.

echo "Nilai PI: " . MatematikHelper::$pi . "\n";
// Output: Nilai PI: 3.14159

echo "Luas Bulatan: " . MatematikHelper::kiraLuasBulatan(7) . "\n";
// Output: Luas Bulatan: 153.93791