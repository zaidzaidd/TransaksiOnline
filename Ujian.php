<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian OOP PHP</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 20px;
    }
    /* Pembungkus utama luar agar form dan hasil bisa berdampingan (Kiri & Kanan) */
    .main-wrapper {
        display: flex;
        max-width: 1200px;
        margin: auto;
        gap: 20px;
        align-items: flex-start;
    }
    .container {
        flex: 1;
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    /* Box khusus untuk hasil transaksi di sebelah kanan */
    .result-container {
        flex: 1;
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #333;
    }
    .form-group {
        margin-bottom: 15px;
    }
    label {
        display: block;
        margin-bottom: 5px;
        color: #555;
    }
    input[type="text"],
    input[type="number"],
    select {
        width: 100%;
        padding: 8px;
        box-sizing: border-box;
        border-radius: 4px;
        border: 1px solid #ccc;
    }
    button {
        width: 100%;
        padding: 10px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }
    button:hover {
        background-color: #218838;
    }
</style>
<body>
    <div class="main-wrapper">
        
        <div class="container">
            <h2>Input Data Transaksi</h2>
            <form action="" method="POST">
                <div class="form-group">
                    <label>Nama Pelanggan:</label>
                    <input type="text" name="nama">
                </div>

                <div class="form-group">
                    <label>Nomor HP:</label>
                    <input type="number" name="noHP">
                </div>

                <div class="form-group">
                    <label>Jenis Layanan:</label>
                    <select name="jenisLayanan">
                        <option value="GoRide Reguler">GoRide Reguler (Rp 2.500/km)</option>
                        <option value="GoRide Prioritas">GoRide Prioritas (Rp 3.000/km)</option>
                        <option value="GoCar">GoCar (Rp 4.500/km)</option>
                        <option value="GoCar XL">GoCar XL (Rp 6.000/km)</option>
                        <option value="GoFood">GoFood (Rp 2.000/km)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jarak Tempuh (KM):</label>
                    <input type="number" step="0.1" name="jarakTempuh">
                </div>

                <div class="form-group">
                    <label>Metode Pembayaran:</label>
                    <select name="metodePembayaran">
                        <option value="Cash">Cash (Admin: Rp 0)</option>
                        <option value="Ewallet">E-Wallet (Admin: Rp 1.000)</option>
                        <option value="TransferBank">Transfer Bank (Admin: Rp 2.500)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Kode Voucher:</label>
                    <select name="kodeVoucher">
                        <option value="">Tidak Pakai Voucher</option>
                        <option value="HEMAT10">HEMAT10 (Diskon 10%)</option>
                        <option value="HEMAT20">HEMAT20 (Diskon 20%)</option>
                        <option value="HEMAT30">HEMAT30 (Diskon 30%)</option>
                    </select>
                </div>

                <button type="submit" name="proses">Hitung Transaksi</button>
            </form>
        </div>

        <?php
        class User {
            protected $nama;
            protected $noHP;
         
            public function __construct($nama, $noHP) {
                if (empty($nama)) {
                    die("Nama tidak boleh kosong.");
                }
                if (strlen($noHP) < 10 ){
                    die("Nomor HP minimal 10 digit!");
                }
                $this->nama = $nama;
                $this->noHP = $noHP;
            }
            public function getNomor() {
                return $this->noHP;
            }
            public function getNama(){
                return $this->nama; 
            }
            public function getStatus() {
                return "User";              
            }
        }
        class Pelanggan extends User {
            private $poin = 0;
            public function tambahPoin($totalBayar) { 
                $this->poin += floor($totalBayar / 10000);
            }
            public function getPoin() { 
                return $this->poin; 
            }
            public function getStatus() { 
                return "Pelanggan"; 
            }
        }
        class Layanan {
            private $jenisLayanan;
            private $tarif;

            public function __construct($jenisLayanan) {
                if ($jenisLayanan == "GoRide Reguler") {
                    $this->tarif = 2500;
                } elseif ($jenisLayanan == "GoRide Prioritas") {
                    $this->tarif = 3000;
                } elseif ($jenisLayanan == "GoCar") {
                    $this->tarif = 4500;
                } elseif ($jenisLayanan == "GoCar XL") {
                    $this->tarif = 6000;   
                } elseif ($jenisLayanan == "GoFood") {
                    $this->tarif = 2000;
                } else {
                    die("Jenis layanan tidak valid.");
                }
                $this->jenisLayanan = $jenisLayanan;
            }

            public function getTarif() { 
                return $this->tarif; 
            }
            public function getJenisLayanan() { 
                return $this->jenisLayanan; 
            }
        }
        class Voucher {
            private $kodeVoucher;
            private $diskonPersen;

            public function __construct($kodeVoucher) {
                if (empty($kodeVoucher)) {
                    $this->diskonPersen = 0;
                    return;
                }
                if($kodeVoucher == "HEMAT10") {
                    $this->diskonPersen = 10;
                } elseif ($kodeVoucher == "HEMAT20") {
                    $this->diskonPersen = 20;
                } elseif ($kodeVoucher == "HEMAT30") {
                    $this->diskonPersen = 30;
                } else {
                    die("Voucher harus sesuai dengan daftar voucher");
                    $this->diskonPersen = 0;
                }
                $this->kodeVoucher = $kodeVoucher;
            }

            public function hitungDiskon($subtotal) { 
                return $subtotal * ($this->diskonPersen / 100); 
            }
          
        }
        class Pembayaran {
            public function getMethod() {
                return "Pembayaran";
            }
            public function getBiayaAdmin() {
                return 0;
            }
        }
        class Ewallet extends Pembayaran {
            public function getMethod() {
                return "E-wallet";
            }

            public function getBiayaAdmin() {
                return 1000;
            }
        }
        class TransferBank extends Pembayaran {
            public function getMethod() {
                return "Transfer Bank";
            }
            public function getBiayaAdmin() {
                return 2500;
            }
        }
        class Cash extends Pembayaran {
            public function getMethod() {
                return "Cash";
            }
            public function getBiayaAdmin() {
                return 0;
            }
        }

        class Transaksi {
            private $pelanggan;
            private $layanan;
            private $pembayaran;
            private $voucher;
            private $jarakTempuh;
            private static $totalTransaksi = 0;

            public function __construct ($pelanggan, $layanan, $pembayaran, $voucher, $jarakTempuh) {
                if ($jarakTempuh <= 0) {
                    die("Jarak harus lebih dari 0");
                }
                $this->pelanggan = $pelanggan;
                $this->layanan = $layanan;
                $this->pembayaran = $pembayaran;
                $this->voucher = $voucher;
                $this->jarakTempuh = $jarakTempuh;
                self::$totalTransaksi++;

            }
            public function hitungSubtotal() {
                return $this->jarakTempuh * $this->layanan->getTarif();
            }
            public function hitungDiskonMember() {
                $subtotal = $this->hitungSubtotal();
                return ($subtotal >  50000) ? $subtotal * 0.05 : 0;
            }
            public function hitungDiskonVoucher() {
            if ($this->voucher) {
                return $this->voucher->hitungDiskon($this->hitungSubtotal());
            }
            return 0;
        }
            public function hitungDiskon() {
                return $this->hitungDiskonMember() + $this->hitungDiskonVoucher();
            }
            public function hitungBiayaAdmin() { 
                return $this->pembayaran->getBiayaAdmin(); 
            }
            public function hitungTotal() {
                return $this->hitungSubtotal() - $this->hitungDiskon() - $this->hitungDiskonVoucher() + $this->hitungBiayaAdmin();
            }
            public static function getTotalTransaksi() {
                return self::$totalTransaksi;
            }
        }

        if (isset($_POST['proses'])) {

            $nama = $_POST['nama'];
            $noHP = $_POST['noHP'];
            $jenisLayanan = $_POST['jenisLayanan'];
            $jarakTempuh = $_POST['jarakTempuh'];
            $metodePembayaran = $_POST['metodePembayaran'];
            $kodeVoucher = $_POST['kodeVoucher'];

            $pelanggan = new Pelanggan($nama, $noHP);
            $layanan = new Layanan($jenisLayanan);
            if ($metodePembayaran == "Cash") {
                $pembayaran = new Cash();
            } elseif ($metodePembayaran == "Ewallet") {
                $pembayaran = new Ewallet();
            } elseif ($metodePembayaran == "TransferBank") {
                $pembayaran = new TransferBank();
            }
            $voucher = new Voucher($kodeVoucher);
            $transaksi = new Transaksi($pelanggan, $layanan, $pembayaran, $voucher, $jarakTempuh);
            $pelanggan->tambahPoin($transaksi->hitungTotal());
            
            echo "<div class='result-container'>";
            echo "<h3>Rincian Transaksi</h3>";
            echo "Nama Pelanggan: " . $pelanggan->getNama() . "<br>";
            echo "Nomor HP :". $pelanggan->getNomor(). "<br>";
            echo "Jenis Layanan: " . $layanan->getJenisLayanan() . "<br>Jarak Tempuh: " . $jarakTempuh . " km<br>";
            echo "Subtotal: Rp " . number_format($transaksi->hitungSubtotal(), 0, ',', '.') . "<br>";
            echo "Diskon Member: Rp " . number_format($transaksi->hitungDiskonMember(), 0, ',', '.') . "<br>";
            echo "Diskon Voucher: Rp " . number_format($transaksi->hitungDiskonVoucher(), 0, ',', '.') . "<br>";
            echo "Biaya Admin: Rp " . number_format($transaksi->hitungBiayaAdmin(), 0, ',', '.') . "<br>";
            echo "<b>Total Bayar: Rp " . number_format($transaksi->hitungTotal(), 0, ',', '.') . "</b><br>";
            echo "Poin Pelanggan: " . $pelanggan->getPoin() . "<br>";
            echo "Total Transaksi: " . Transaksi::getTotalTransaksi() . "<br>";   
            echo "</div>";
            
        }
        ?>

    </div>
</body>
</html>