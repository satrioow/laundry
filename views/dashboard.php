<div class="row g-4">
    <div class="col-12 d-flex justify-content-between align-items-end">
        <div>
            <h3 class="fw-bold mb-0">Dashboard Overview</h3>
            <p class="small" style="color: var(--text-muted);">Monitoring aktivitas laundry real-time.</p>
        </div>
        <div>
            <a href="index.php?act=create" class="btn text-white fw-bold px-4 py-2 shadow-lg" 
               style="background: linear-gradient(135deg, var(--primary-glow), var(--accent-glow)); border-radius: 12px; border:none;">
                <i class="fas fa-plus-circle me-2"></i> Input Pesanan Baru
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="glass glass-tilt p-4 position-relative overflow-hidden h-100">
            <div style="position: absolute; right: -20px; top: -20px; font-size: 5rem; opacity: 0.1; color: var(--primary-glow);">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <h6 class="text-uppercase small fw-bold" style="color: var(--primary-glow);">Total Orders</h6>
            <h2 class="fw-bold mb-0" style="transform: translateZ(20px);"><?= $total_orders ?></h2>
            <small style="color: var(--text-muted);">Transaksi tercatat</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="glass glass-tilt p-4 position-relative overflow-hidden h-100">
            <div style="position: absolute; right: -20px; top: -20px; font-size: 5rem; opacity: 0.1; color: #10b981;">
                <i class="fas fa-wallet"></i>
            </div>
            <h6 class="text-uppercase small fw-bold" style="color: #10b981;">Est. Revenue</h6>
            <h2 class="fw-bold mb-0" style="transform: translateZ(20px);">Rp <?= number_format($total_income/1000, 0) ?>k</h2>
            <small style="color: var(--text-muted);">Total nilai tagihan</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="glass glass-tilt p-4 position-relative overflow-hidden h-100">
            <div style="position: absolute; right: -20px; top: -20px; font-size: 5rem; opacity: 0.1; color: #f59e0b;">
                <i class="fas fa-clock"></i>
            </div>
            <h6 class="text-uppercase small fw-bold" style="color: #f59e0b;">Pending / Cicilan</h6>
            <h2 class="fw-bold mb-0" style="transform: translateZ(20px);"><?= $active_orders ?></h2>
            <small style="color: var(--text-muted);">Pesanan belum lunas</small>
        </div>
    </div>

    <div class="col-12">
        <div class="glass p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0">Recent Transactions</h5>
                <span class="badge rounded-pill" style="background: var(--input-bg); color: var(--text-main); border: 1px solid var(--border-glass);">
                    Latest Data
                </span>
            </div>
            
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="small text-uppercase" style="color: var(--text-muted); border-bottom: 1px solid var(--border-glass);">
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Berat (KG)</th> <th>Total Tagihan</th>
                            <th>Sisa Tagihan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaksi as $row): 
                            $sisa = $row['total_price'] - $row['total_paid'];
                        ?>
                        <tr>
                            <td><span class="small opacity-50">#<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex justify-content-center align-items-center me-2" 
                                         style="width:30px; height:30px; background: var(--input-bg); border: 1px solid var(--border-glass);">
                                        <span class="small fw-bold opacity-75"><?= strtoupper(substr($row['customer_name'], 0, 1)) ?></span>
                                    </div>
                                    <span class="fw-bold"><?= htmlspecialchars($row['customer_name']) ?></span>
                                </div>
                            </td>
                            
                            <td>
                                <span class="badge rounded-pill" style="background: rgba(139, 92, 246, 0.2); color: #a78bfa; border: 1px solid rgba(139, 92, 246, 0.4);">
                                    <i class="fas fa-weight-hanging me-1"></i> <?= $row['weight'] ?> Kg
                                </span>
                            </td>

                            <td>Rp <?= number_format($row['total_price'], 0) ?></td>
                            <td class="fw-bold text-danger">Rp <?= number_format($sisa, 0) ?></td>
                            <td>
                                <?php if($sisa <= 0): ?>
                                    <span class="badge rounded-pill px-3" style="background: rgba(16, 185, 129, 0.2); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.4);">Lunas</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill px-3" style="background: rgba(245, 158, 11, 0.2); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.4);">Belum Lunas</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if($sisa > 0): ?>
                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" 
                                            style="color: var(--text-main); border-color: var(--border-glass);"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modal<?= $row['id'] ?>">
                                        Bayar <i class="fas fa-coins ms-1"></i>
                                    </button>
                                <?php else: ?>
                                    <i class="fas fa-check-circle text-success fs-5 me-3"></i>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php foreach ($transaksi as $row): 
    $sisa = $row['total_price'] - $row['total_paid'];
    if($sisa > 0):
?>
<div class="modal fade" id="modal<?= $row['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold">Execute Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?act=pay" method="POST">
                <div class="modal-body pt-0">
                    <div class="p-3 rounded-3 mb-3" style="background: var(--input-bg); border: 1px solid var(--border-glass);">
                        <div class="d-flex justify-content-between">
                            <span class="small opacity-75">Customer</span>
                            <span class="fw-bold"><?= $row['customer_name'] ?></span>
                        </div>
                         <div class="d-flex justify-content-between mt-1">
                            <span class="small opacity-75">Weight</span>
                            <span><?= $row['weight'] ?> Kg</span>
                        </div>
                        <div class="d-flex justify-content-between mt-1">
                            <span class="small opacity-75">Remaining Balance</span>
                            <span class="fw-bold text-danger">Rp <?= number_format($sisa) ?></span>
                        </div>
                    </div>
                    <input type="hidden" name="transaction_id" value="<?= $row['id'] ?>">
                    <div class="form-group">
                        <label class="small mb-1 opacity-75">Amount</label>
                        <div class="input-group">
                            <span class="input-group-text fw-bold">Rp</span>
                            <input type="number" name="amount" class="form-control fw-bold" max="<?= $sisa ?>" required placeholder="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="submit" class="btn w-100 fw-bold text-white" 
                            style="background: var(--primary-glow); border-radius: 10px;">Confirm Transaction</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; endforeach; ?>