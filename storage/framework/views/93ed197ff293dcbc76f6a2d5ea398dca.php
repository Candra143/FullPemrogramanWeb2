<nav class="bg-white shadow-sm border-b border-slate-100">
    <div class="w-full px-6 py-4 flex items-center justify-between">
        <!-- Bagian Kiri: Judul & Menu Navigasi -->
        <div class="flex items-center gap-8">
            <a href="<?php echo e(route('products.index')); ?>" class="text-lg font-bold text-blue-600 tracking-wide flex items-center gap-2">
                <span>Web Konter Pulsa</span>
            </a>

            <div class="flex items-center gap-5 text-sm font-medium">
                <!-- Menu Item / Products -->
                <a
                    href="<?php echo e(route('products.index')); ?>"
                    class="flex items-center gap-1.5 transition-colors <?php echo e(request()->routeIs('products.*') ? 'text-blue-600 border-b-2 border-blue-500 pb-1' : 'text-slate-500 hover:text-blue-600'); ?>">
                    <span class="material-icons text-base">inventory_2</span>
                    <span>Item</span>
                </a>

                <!-- Menu Transaksi -->
                <a
                    href="<?php echo e(route('transactions.index')); ?>"
                    class="flex items-center gap-1.5 transition-colors <?php echo e(request()->routeIs('transactions.index') ? 'text-blue-600 border-b-2 border-blue-500 pb-1' : 'text-slate-500 hover:text-blue-600'); ?>">
                    <span class="material-icons text-base">receipt_long</span>
                    <span>Transaksi</span>
                </a>

                <!-- Menu Riwayat -->
                <a
                    href="<?php echo e(route('transactions.history')); ?>"
                    class="flex items-center gap-1.5 transition-colors <?php echo e(request()->routeIs('transactions.history') ? 'text-blue-600 border-b-2 border-blue-500 pb-1' : 'text-slate-500 hover:text-blue-600'); ?>">
                    <span class="material-icons text-base">history</span>
                    <span>Riwayat</span>
                </a>
            </div>
        </div>

        <!-- Bagian Kanan: Tombol Logout dengan Konfirmasi -->
        <form
            action="<?php echo e(route('logout')); ?>"
            method="POST"
            onsubmit="return confirm('Apakah Anda sangat yakin ingin keluar?')"
            class="m-0">
            <?php echo csrf_field(); ?>
            <button
                type="submit"
                class="flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-rose-600 transition-colors">
                <span class="material-icons text-base">logout</span>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</nav><?php /**PATH C:\xampp\htdocs\TOKOBUNGA\laravel-project\resources\views/navbar.blade.php ENDPATH**/ ?>