<?php
include_once 'config/database.php';
include_once 'models/TransaksiModel.php';

class TransaksiController {
    private $model;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->model = new TransaksiModel($db);
    }

    // Halaman Dashboard (Ringkasan & Tabel)
    public function index() {
        $transaksi = $this->model->getAll();
        
        // Hitung Statistik Sederhana untuk Dashboard
        $total_orders = count($transaksi);
        $total_income = 0;
        $active_orders = 0;

        foreach($transaksi as $t) {
            $total_income += $t['total_price']; // Total tagihan (omset)
            $sisa = $t['total_price'] - $t['total_paid'];
            if($sisa > 0) $active_orders++;
        }

        $view = 'views/dashboard.php';
        include('views/layout.php');
    }

    // Halaman Input Pesanan (Halaman Baru)
    public function create() {
        $view = 'views/create.php'; // Kita akan buat file ini
        include('views/layout.php');
    }

    // Proses Simpan
    public function store() {
        if ($_POST) {
            $this->model->create($_POST['name'], $_POST['weight'], 7000);
            header("Location: index.php"); // Kembali ke dashboard setelah simpan
        }
    }

    // ... (Fungsi detail, pay, laporan tetap sama seperti sebelumnya) ...
    public function pay() {
        if ($_POST) {
            $this->model->addPayment($_POST['transaction_id'], $_POST['amount']);
            header("Location: index.php");
        }
    }

    public function laporan() {
        $start = $_GET['start'] ?? date('Y-m-d');
        $end   = $_GET['end'] ?? date('Y-m-d');
        $data_laporan = $this->model->getLaporan($start, $end);

        // Hitung total pendapatan riil (uang masuk)
        $total_pendapatan = 0;
        foreach ($data_laporan as $row) $total_pendapatan += $row['amount'];

        $view = 'views/laporan.php';
        include('views/layout.php');
    }
}
?>