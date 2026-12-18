<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid"><h1>Laporan Penjualan</h1></div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <form method="post">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="date" class="form-control" name="tgl_mulai" value="<?= htmlspecialchars($tgl_mulai ?? ''); ?>">
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" name="tgl_akhir" value="<?= htmlspecialchars($tgl_akhir ?? ''); ?>">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">Tampil</button>
                                <button onclick="window.print()" type="button" class="btn btn-success">Cetak</button>
                            </div>
                        </div>
                    </form>
                    <br>
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr><th>No</th><th>Tanggal</th><th>Nama</th><th>Total Pesanan</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($list_laporan)): ?>
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada data. Silakan pilih tanggal mulai dan tanggal akhir.</td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; $total = 0; foreach ($list_laporan as $laporan): $total += (int) ($laporan['total_pesanan'] ?? 0); ?>
                                    <tr>
                                        <td><?= $no; ?></td>
                                        <td><?= htmlspecialchars($laporan['tanggal_pesanan']); ?></td>
                                        <td><?= htmlspecialchars($laporan['nama_pelanggan'] ?? '-'); ?></td>
                                        <td>Rp. <?= number_format($laporan['total_pesanan'] ?? 0); ?></td>
                                    </tr>
                                    <?php $no++; endforeach; ?>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
                                    <td><strong>Rp. <?= number_format($total); ?></strong></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
<style>
@media print {
    .content-header {
        display: block !important;
    }

    .main-header,
    .main-sidebar,
    .main-footer,
    form {
        display: none !important;
    }

    .content-wrapper {
        margin: 0 !important;
        min-height: 0 !important;
    }

    .card {
        border: 0 !important;
        box-shadow: none !important;
    }
}
</style>
