<div class="row g-4">
    <div class="col-12">
        <h3 class="fw-bold mb-0">Laporan Keuangan</h3>
        <p class="small" style="color: var(--text-muted);">Transparansi arus kas on-chain.</p>
    </div>

    <div class="col-12">
        <div class="glass p-4">
            <form action="index.php" method="GET" class="row g-3 align-items-end" id="filterForm">
                <input type="hidden" name="act" value="laporan">
                
                <div class="col-md-3">
                    <label class="small mb-1" style="color: var(--text-muted);">Dari Tanggal</label>
                    <input type="date" name="start" id="startDate" class="form-control" value="<?= $start ?>">
                </div>
                
                <div class="col-md-3">
                    <label class="small mb-1" style="color: var(--text-muted);">Sampai Tanggal</label>
                    <input type="date" name="end" id="endDate" class="form-control" value="<?= $end ?>">
                </div>
                
                <div class="col-md-6 d-flex gap-2">
                    <button type="submit" class="btn text-white fw-bold px-4 shadow" 
                            style="background: var(--primary-glow); border: none; border-radius: 10px;">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    
                    <button type="button" class="btn btn-outline-secondary" onclick="setLastWeek()" 
                            style="color: var(--text-main); border-color: var(--border-glass);">
                        7 Hari Terakhir
                    </button>

                    <button type="button" class="btn btn-outline-secondary" onclick="window.print()" 
                            style="color: var(--text-main); border-color: var(--border-glass);">
                        <i class="fas fa-print"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-12">
        <div class="glass glass-tilt p-5 text-center position-relative overflow-hidden">
            <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); width:300px; height:300px; background: var(--primary-glow); filter: blur(100px); opacity: 0.2; z-index:-1;"></div>
            
            <h6 class="text-uppercase letter-spacing-2 mb-3" style="color: var(--primary-glow); font-weight: 700; transform: translateZ(30px);">Total Revenue</h6>
            
            <h1 class="display-2 fw-bold mb-2" style="text-shadow: 0 0 30px rgba(99, 102, 241, 0.3); transform: translateZ(50px);">
                Rp <?= number_format($total_pendapatan, 0, ',', '.') ?>
            </h1>
            
            <p class="small" style="color: var(--text-muted); transform: translateZ(30px);">
                Periode: <span style="color: var(--text-main);"><?= date('d M Y', strtotime($start)) ?></span> s/d <span style="color: var(--text-main);"><?= date('d M Y', strtotime($end)) ?></span>
            </p>
        </div>
    </div>

    <div class="col-12">
        <div class="glass p-4">
            <h5 class="fw-bold mb-4">Transaction History</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="small text-uppercase" style="color: var(--text-muted); border-bottom: 1px solid var(--border-glass);">
                            <th class="py-3">Waktu</th>
                            <th class="py-3">Pelanggan</th>
                            <th class="py-3 text-end">Incoming</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data_laporan as $row): ?>
                        <tr>
                            <td class="py-3">
                                <div class="d-flex align-items-center">
                                    <div class="rounded p-2 me-3 d-flex align-items-center justify-content-center" 
                                         style="width:40px; height:40px; background: var(--input-bg); border:1px solid var(--border-glass)">
                                        <i class="fas fa-arrow-down text-success"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold"><?= date('d M Y', strtotime($row['payment_date'])) ?></div>
                                        <div class="small opacity-50"><?= date('H:i', strtotime($row['payment_date'])) ?> WIB</div>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-bold opacity-75">
                                <?= htmlspecialchars($row['customer_name']) ?>
                            </td>
                            <td class="text-end fw-bold fs-5 text-success">
                                + Rp <?= number_format($row['amount'], 0) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($data_laporan)): ?>
                            <tr>
                                <td colspan="3" class="text-center py-5" style="color: var(--text-muted);">
                                    <i class="fas fa-box-open fs-1 mb-3 opacity-50"></i><br>
                                    Tidak ada data transaksi.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function setLastWeek() {
        // 1. Hitung Tanggal
        const todayDate = new Date();
        const weekAgoDate = new Date();
        weekAgoDate.setDate(todayDate.getDate() - 6); // Mundur 6 hari

        // 2. Format YYYY-MM-DD (Manual agar akurat)
        const formatDate = (date) => {
            let year = date.getFullYear();
            let month = (date.getMonth() + 1).toString().padStart(2, '0');
            let day = date.getDate().toString().padStart(2, '0');
            return `${year}-${month}-${day}`;
        };

        // 3. Isi ke Input Form
        document.getElementById('startDate').value = formatDate(weekAgoDate);
        document.getElementById('endDate').value = formatDate(todayDate);

        // 4. OTOMATIS SUBMIT FORM (Ini yang sebelumnya kurang)
        document.getElementById('filterForm').submit();
    }
</script>