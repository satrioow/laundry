<div class="d-flex justify-content-between mb-3">
    <h3>Daftar Transaksi</h3>
    <a href="index.php?act=create" class="btn btn-success">Buat Transaksi Baru</a>
</div>

<table class="table table-bordered table-striped bg-white">
    <thead>
        <tr>
            <th>ID</th>
            <th>Pelanggan</th>
            <th>Total Tagihan</th>
            <th>Sudah Dibayar</th>
            <th>Sisa Tagihan</th>
            <th>Status Bayar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($transaksi as $row): 
            $sisa = $row['total_price'] - $row['total_paid'];
            $status = ($sisa <= 0) ? '<span class="badge bg-success">Lunas</span>' : '<span class="badge bg-warning text-dark">Cicilan/Belum</span>';
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['customer_name']) ?></td>
            <td>Rp <?= number_format($row['total_price'], 0) ?></td>
            <td>Rp <?= number_format($row['total_paid'], 0) ?></td>
            <td class="fw-bold text-danger">Rp <?= number_format($sisa, 0) ?></td>
            <td><?= $status ?></td>
            <td>
                <a href="index.php?act=detail&id=<?= $row['id'] ?>" class="btn btn-sm btn-info text-white">Detail & Bayar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>