## 3. Perbandingan: Tanpa Constructor vs Ada Constructor

### Perbezaan Cara Penulisan Kod

#### A. Tanpa Constructor (Set Manual di Luar Class)

```php
<?php

class Book
{
    public $tajuk;
    public $penulis;
    public $harga;
}

// 1. Cipta objek kosong dulu
$book1 = new Book();

// 2. Isi data satu per satu dari luar secara manual
$book1->tajuk = "Dharmawijaya";
$book1->penulis = "Asrul Effendi";
$book1->harga = 35.00;

$book2 = new Book();
$book2->tajuk = "Hero Kampung Talang";
$book2->penulis = "Adi Irman";
$book2->harga = 28.00;
```

**Masalah / Kelemahan:**
- **Baris kod panjang:** Jika ada 10 properties, korang kena tulis 10 baris `$book->prop = val` untuk setiap objek.
- **Berisiko terlupa data:** Mudah terlupa memasukkan nilai penting (contoh: terlupa set `$book1->harga`), yang boleh menyebabkan bug atau error dalam aplikasi.

---

#### B. Ada Constructor (Serentak & Automatic Setup)

```php
<?php

class Book
{
    public $tajuk;
    public $penulis;
    public $harga;

    // Pintu masuk automatik semasa instantiation
    public function __construct($tajuk, $penulis, $harga)
    {
        $this->tajuk = $tajuk;
        $this->penulis = $penulis;
        $this->harga = $harga;
    }
}

// Cipta objek DAN hantar data serentak dalam 1 baris sahaja!
$book1 = new Book("Dharmawijaya", "Asrul Effendi", 35.00);
$book2 = new Book("Hero Kampung Talang", "Adi Irman", 28.00);
```

**Kelebihan / Kebaikannya:**
- **Kod lebih bersih (Clean Code):** Menjimatkan masa dan mengurangkan baris kod secara drastik.
- **Lebih selamat (Data Enforcement):** PHP akan memaparkan error serta-merta jika korang terlupa menghantar parameter wajib semasa memanggil `new Book()`.

---

### Jadual Perbandingan Ringkas

| Kriteria | Tanpa Constructor | Ada Constructor |
| :--- | :--- | :--- |
| **Instantiation** | `$b = new Book();` | `$b = new Book("Tajuk", "Penulis", 30);` |
| **Pengisian Data** | Diisi berasingan di luar class | Diisi terus serentak semasa `new` |
| **Panjang Kod** | Banyak baris (bergantung jumlah property) | 1 baris sahaja per objek |
| **Keselamatan Data** | Berisiko tinggi terlupa isi data wajib | Selamat (PHP paksa hantar data) |