<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-6 col-lg-5">
        
        <div class="text-center mb-4">
            <h3 class="fw-bold mb-0">Input Pesanan</h3>
            <p class="small" style="color: var(--text-muted);">Masukkan data cucian pelanggan baru.</p>
        </div>

        <div class="glass glass-tilt p-5 position-relative overflow-hidden">
            
            <div style="position: absolute; top: -50px; left: 50%; transform: translateX(-50%); width: 150px; height: 150px; background: var(--primary-glow); filter: blur(80px); opacity: 0.4;"></div>

            <form action="index.php?act=store" method="POST" style="transform: translateZ(20px);">
                
                <div class="mb-4">
                    <label class="small mb-2 fw-bold" style="color: var(--text-muted); letter-spacing: 1px;">NAMA PELANGGAN</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text border-end-0"><i class="fas fa-user"></i></span>
                        <input type="text" name="name" class="form-control border-start-0" placeholder="Contoh: Budi Santoso" required autofocus>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="small mb-2 fw-bold" style="color: var(--text-muted); letter-spacing: 1px;">BERAT LAUNDRY (Rp. 7.000/KG)</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text border-end-0"><i class="fas fa-weight-hanging"></i></span>
                        <input type="number" step="0.1" name="weight" class="form-control border-start-0" placeholder="0.0" required>
                    </div>
                </div>

                <div class="d-grid gap-3 mt-5">
                    <button type="submit" class="btn btn-lg fw-bold text-white shadow-lg" 
                            style="background: linear-gradient(135deg, var(--primary-glow), var(--accent-glow)); border:none; border-radius: 15px;">
                        <i class="fas fa-save me-2"></i> SIMPAN PESANAN
                    </button>
                    
                    <a href="index.php" class="btn btn-outline-secondary border-0" style="color: var(--text-muted);">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>