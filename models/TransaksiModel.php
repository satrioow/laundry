<?php
class TransaksiModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // --- FITUR TRANSAKSI ---
    public function getAll() {
        $query = "SELECT t.*, COALESCE(SUM(p.amount), 0) as total_paid 
                  FROM transactions t 
                  LEFT JOIN payments p ON t.id = p.transaction_id 
                  GROUP BY t.id 
                  ORDER BY t.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($name, $weight, $price) {
        $total = $weight * $price;
        $query = "INSERT INTO transactions (customer_name, weight, price_per_kg, total_price) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$name, $weight, $price, $total]);
    }

    public function addPayment($id, $amount) {
        $query = "INSERT INTO payments (transaction_id, amount) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id, $amount]);
    }

    // --- FITUR LAPORAN BARU ---
    public function getLaporan($tgl_awal, $tgl_akhir) {
        // Mengambil data pembayaran join dengan nama pelanggan
        $query = "SELECT p.*, t.customer_name 
                  FROM payments p 
                  JOIN transactions t ON p.transaction_id = t.id 
                  WHERE DATE(p.payment_date) BETWEEN ? AND ? 
                  ORDER BY p.payment_date ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$tgl_awal, $tgl_akhir]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>