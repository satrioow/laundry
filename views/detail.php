<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header bg-info text-white">Info Laundry</div>
            <div class="card-body">
                <h5><?= htmlspecialchars($data['customer_name']) ?></h5>
                <p>Total Tagihan: <strong>Rp <?= number_format($data['total_price'], 0) ?></strong></p>
                <p>Status: <?= $status_bayar ?></p>
                
                <?php if($sisa_tagihan > 0): ?>
                <hr>
                <h6>Form Pembayaran / Cicilan</h6>
                <form action="index.php?act=pay" method="POST">
                    <input type="hidden" name="transaction_id" value="<?= $data['id'] ?>">
                    <div class="input-group mb-3">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="amount" class="form-control" max="<?= $sisa_tagihan ?>" placeholder="Masukkan jumlah bayar" required>
                        <button class="btn btn-success" type="submit">Bayar</button>
                    </div>
                    <small class="text-muted">Maksimal bayar: Rp <?= number_format($sisa_tagihan, 0) ?></small>
                </form>
                <?php else: ?>
                    <div class="alert alert-success">Pesanan ini sudah LUNAS.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Riwayat Pembayaran</div>
            <ul class="list-group list-group-flush">
                <?php foreach($payments as $p): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Rp <?= number_format($p['amount'], 0) ?>
                        <span class="text-muted" style="font-size: 0.8rem"><?= $p['payment_date'] ?></span>
                    </li>
                <?php endforeach; ?>
                <?php if(empty($payments)) echo '<li class="list-group-item text-center text-muted">Belum ada pembayaran.</li>'; ?>
            </ul>
        </div>
    </div>
</div>
<a href="index.php" class="btn btn-secondary mt-3">Kembali</a>