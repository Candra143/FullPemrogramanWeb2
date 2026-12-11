<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="bg-slate-100 font-sans antialiased text-slate-800">

    <!-- Navigation Bar -->
    <?php echo $__env->make('navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="max-w-xl mx-auto mt-8 bg-white p-6 rounded-xl shadow-sm border border-slate-100">
        <h1 class="text-xl font-bold mb-5 text-slate-800 flex items-center gap-2">
            <span class="material-icons text-blue-600">shopping_cart</span>
            <span>Input Transaksi</span>
        </h1>

        <?php if(session('success')): ?>
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-2.5 rounded-lg text-sm mb-4">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php $__errorArgs = ['quantity_error'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="bg-rose-100 border border-rose-400 text-rose-800 px-4 py-2.5 rounded-lg text-sm mb-4">
                <?php echo e($message); ?>

            </div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <?php if(session('quantity_error')): ?>
            <div class="bg-rose-100 border border-rose-400 text-rose-800 px-4 py-2.5 rounded-lg text-sm mb-4">
                <?php echo e(session('quantity_error')); ?>

            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('transactions.store')); ?>" method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>

            <div>
                <label for="product_id" class="block text-sm font-medium text-gray-800 mb-1">
                    Pilih Item
                </label>
                <select
                    id="product_id"
                    name="product_id"
                    class="w-full border border-slate-300 p-2 rounded-lg mb-2 bg-amber-100 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                    required>
                    <option value="">-- Pilih Item --</option>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($p->id); ?>" <?php echo e(old('product_id') == $p->id ? 'selected' : ''); ?>>
                            <?php echo e($p->nama_barang); ?> (Stok: <?php echo e($p->stok); ?>) - Rp <?php echo e(number_format($p->harga, 0, ',', '.')); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label for="quantity" class="block text-sm font-medium text-gray-800 mb-1">
                    Quantity
                </label>
                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    min="1"
                    value="<?php echo e(old('quantity', 1)); ?>"
                    class="w-full border border-slate-300 p-2 rounded-lg mb-2 bg-amber-100 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                    required>
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-emerald-700 text-white py-2.5 rounded-lg font-medium flex items-center justify-center gap-1.5 transition-colors">
                <span class="material-icons text-base">save</span>
                <span>Simpan Transaksi</span>
            </button>
        </form>
    </div>

</body>
</html><?php /**PATH C:\xampp\htdocs\TOKOBUNGA\laravel-project\resources\views/transactions/index.blade.php ENDPATH**/ ?>