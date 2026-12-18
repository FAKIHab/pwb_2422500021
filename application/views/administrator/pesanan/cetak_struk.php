<div class="content-wrapper">
    <section class="content-header"><div class="container-fluid"><h1>Struk Pesanan #<?= htmlspecialchars($pesanan['id_pesanan']); ?></h1></div></section>
    <section class="content">
        <div class="container-fluid">
            <div class="card" id="struk-pesanan">
                <div class="card-body">
                    <h2 class="text-center">Struk Pesanan</h2>
                    <hr>
                    <p><strong>Tanggal:</strong> <?= htmlspecialchars($pesanan['tanggal_pesanan'] ?? '-'); ?></p>
                    <p><strong>Pelanggan:</strong> <?= htmlspecialchars($pesanan['nama_pelanggan'] ?? '-'); ?></p>
                    <p><strong>Alamat:</strong> <?= htmlspecialchars(trim(($pesanan['alamat'] ?? '-') . ', ' . ($pesanan['kota'] ?? ''), ', ')); ?></p>
                    <p><strong>Status pembayaran:</strong> <?= htmlspecialchars($pembayaran['status'] ?? 'Menunggu Pembayaran'); ?></p>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead><tr><th>No</th><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
                            <tbody>
                                <?php $hitung = 0; ?>
                                <?php foreach ($items as $index => $item): ?>
                                    <?php $subtotal = (int) ($item['harga'] ?? 0) * (int) ($item['jumlah'] ?? 0); $hitung += $subtotal; ?>
                                    <tr>
                                        <td><?= $index + 1; ?></td>
                                        <td><?= htmlspecialchars($item['nama_produk'] ?? '-'); ?></td>
                                        <td>Rp <?= number_format($item['harga'] ?? 0, 0, ',', '.'); ?></td>
                                        <td><?= (int) ($item['jumlah'] ?? 0); ?></td>
                                        <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot><tr><th colspan="4" class="text-right">Total</th><th>Rp <?= number_format($pesanan['total_pesanan'] ?? $hitung, 0, ',', '.'); ?></th></tr></tfoot>
                        </table>
                    </div>
                    <p class="text-center mt-4 mb-0">Terima kasih telah berbelanja.</p>
                </div>
            </div>
            <a href="<?= base_url('admin/pesanan'); ?>" class="btn btn-secondary">Kembali</a>
            <button type="button" onclick="window.print()" class="btn btn-success">Cetak</button>
        </div>
    </section>
</div>
<style>
@media print {
    .main-header, .main-sidebar, .main-footer, .content-header, .content > .container-fluid > .btn,
    .content > .container-fluid > button { display: none !important; }
    .content-wrapper { margin: 0 !important; min-height: 0 !important; }
    #struk-pesanan { border: 0 !important; box-shadow: none !important; }
}
</style>
