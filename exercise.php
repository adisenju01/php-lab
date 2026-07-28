<?php

class EWallet
{
    public $pemilik;
    public $baki = 0;

    public function tambahBaki(float $jumlah)
    {
        $this->baki += $jumlah;
        return "RM" . $jumlah . "berjaya ditambah. <br>";
    }

    public function bayar(float $jumlah)
    {
        $this->baki -= $jumlah;
        return "Pembayaran" . $jumlah . "berjaya";
    }

    public function semakBaki()
    {
        return "Baki akaun ialah " . $this->pemilik . "ialah RM" . $this->baki . ".<br>";
    }
}

// Cara Penggunaan

$akaun = new EWallet();
$akaun->pemilik = "Adi";
$akaun->tambahBaki(100);
$akaun->bayar(30);
$akaun->semakBaki();
