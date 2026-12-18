<div class="container mt-4 mb-5">
    <h2 class="mb-4">Pembayaran Pesanan</h2>

    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php if (!empty($error_upload)): ?>
        <?= $error_upload; ?>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <strong>Pesanan #<?= htmlspecialchars($pesanan['id_pesanan']); ?></strong>
        </div>
        <div class="card-body">
            <p>
                <strong>Total tagihan:</strong>
                <span class="text-primary fw-bold">Rp <?= number_format($total, 0, ',', '.'); ?></span>
            </p>

            <?php if (!empty($pembayaran)): ?>
                <p>
                    <strong>Status:</strong>
                    <?php if ($pembayaran['status'] === 'Bayar'): ?>
                        <span class="badge bg-success">Sudah Dibayar</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                    <?php endif; ?>
                </p>
                <?php if (!empty($pembayaran['bukti_bayar'])): ?>
                    <p class="text-muted">Bukti pembayaran sudah diunggah.</p>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (empty($pembayaran) || $pembayaran['status'] !== 'Bayar'): ?>
                <hr>
                <form action="<?= base_url('pembayaran/' . rawurlencode((string) $pesanan['id_pesanan'])); ?>"
                    method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="bukti_bayar" class="form-label">Bukti Pembayaran</label>
                        <input type="file" name="bukti_bayar" id="bukti_bayar" class="form-control"
                            accept=".jpg,.jpeg,.png,.pdf" required>
                        <small class="form-text text-muted">Format JPG, JPEG, PNG, atau PDF; maksimal 2 MB.</small>
                    </div>
                    <button type="submit" class="btn btn-success">Unggah Bukti Pembayaran</button>
                    <a href="<?= base_url('pesanan'); ?>" class="btn btn-secondary">Kembali</a>
                </form>
            <?php else: ?>
                <div class="alert alert-success mb-0">Pembayaran pesanan ini sudah dikonfirmasi.</div>
                <a href="<?= base_url('pesanan'); ?>" class="btn btn-secondary mt-3">Kembali ke Histori Pesanan</a>
            <?php endif; ?>
        </div>
    </div>
</div>
