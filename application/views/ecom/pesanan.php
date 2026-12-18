<style>
.product-img {
    width: 60px;
    height: auto;
}
</style>

<div class="container mb-3 mt-4">
    <h2 class="mb-4">Histori Pesanan</h2>
    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php if (!empty($pesanan)): ?>
        <?php foreach ($pesanan as $order): ?>
            <?php $jumlah_jenis = count($order['produk']); ?>
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-start py-3">
                    <div>
                        <h5 class="mb-1">Pesanan #<?= htmlspecialchars($order['id_pesanan']); ?></h5>
                        <small class="text-muted">
                            Tanggal: <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])); ?>
                        </small>
                    </div>
                    <span class="badge bg-primary">
                        <?= $jumlah_jenis; ?> jenis produk
                    </span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Produk</th>
                                    <th scope="col">Harga</th>
                                    <th scope="col">Jumlah</th>
                                    <th scope="col">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['produk'] as $item): ?>
                                    <?php
                                    $harga = $item['harga'] ?? 0;
                                    $jumlah = $item['jumlah'] ?? 0;
                                    $subtotal = $harga * $jumlah;
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?= $item['gambar']; ?>"
                                                    alt="<?= htmlspecialchars($item['nama_produk']); ?>"
                                                    class="me-3 product-img">
                                                <div>
                                                    <strong><?= htmlspecialchars($item['nama_produk']); ?></strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Rp <?= number_format($harga, 0, ',', '.'); ?></td>
                                        <td><?= $jumlah; ?></td>
                                        <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <?php if (isset($order['status_pembayaran']) && $order['status_pembayaran'] === 'Bayar'): ?>
                            <?php if (!empty($order['pengiriman'])): ?>
                                <small class="text-muted">Pengiriman:</small><br>
                                <span class="badge bg-info">
                                    <?= htmlspecialchars($order['pengiriman']['ekspedisi'] ?? '-'); ?> - <?= htmlspecialchars($order['pengiriman']['no_resi'] ?? '-'); ?>
                                </span>
                                <small class="text-muted">(<?= htmlspecialchars($order['pengiriman']['tanggal_kirim'] ?? '-'); ?>)</small>
                            <?php else: ?>
                                <small class="text-muted">Sudah bayar, menunggu pengiriman.</small>
                            <?php endif; ?>
                        <?php else: ?>
                            <small class="text-muted">Status kirim muncul setelah bayar.</small>
                        <?php endif; ?>
                    </div>
                    <div>
                        <?php if (isset($order['status_pembayaran']) && $order['status_pembayaran'] === 'Bayar'): ?>
                            <button type="button" class="btn btn-secondary btn-sm" disabled>
                                <i class="fas fa-check-circle"></i> Sudah dibayar
                            </button>
                        <?php else: ?>
                            <a href="<?= base_url('pembayaran/' . $order['id_pesanan']); ?>" class="btn btn-success btn-sm">
                                <i class="fas fa-money-bill-wave"></i> Bayar Pesanan
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-info">Belum ada histori pesanan.</div>
    <?php endif; ?>
</div>
