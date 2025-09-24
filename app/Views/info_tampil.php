<!DOCTYPE html>
<html>

<head>
    <title>Sistem Informasi dengan CodeIgniter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h1 class="mb-4">Sistem Informasi dengan CodeIgniter</h1>
        <a href="<?= base_url('crud/tambah') ?>" class="btn btn-primary mb-3">Tambah Data</a>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($products as $product) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $product->produk ?></td>
                            <td><?= $product->harga ?></td>
                            <td><?= $product->jumlah ?></td>
                            <td>
                                <a href="<?= base_url('crud/edit/' . $product->id) ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="<?= base_url('crud/hapus/' . $product->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>