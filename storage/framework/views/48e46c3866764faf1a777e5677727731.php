<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk My Florist</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #f97316;
            padding-bottom: 10px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 4px 0;
            color: #0f172a;
        }
        .subtitle {
            margin: 0;
            font-size: 11px;
            color: #64748b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #f1f5f9;
            font-weight: bold;
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: left;
        }
        td {
            border: 1px solid #cbd5e1;
            padding: 8px;
        }
        .text-center {
            text-align: center;
        }
        .col-no {
            width: 5%;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="title">Laporan Data Produk Voucher Data All Provider</div>
        <p class="subtitle">Dicetak secara otomatis oleh sistem</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td class="col-no"><?php echo e($index + 1); ?></td>
                <td><?php echo e($p->nama_barang); ?></td>
                <td>Rp <?php echo e(number_format($p->harga, 0, ',', '.')); ?></td>
                <td><?php echo e($p->stok); ?> pcs</td>
                <td><?php echo e($p->deskripsi); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="text-center">Belum ada data produk.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html><?php /**PATH C:\xampp\htdocs\TOKOBUNGA\laravel-project\resources\views/products/product_pdf.blade.php ENDPATH**/ ?>