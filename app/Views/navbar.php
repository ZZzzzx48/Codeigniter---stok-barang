<?php
// Produk dengan stok rendah (<= 5)
$lowStockProducts = (new \App\Models\ProductModel())->where('stok <=', 5)->orderBy('stok', 'asc')->findAll(5);
$lowStockCount    = (new \App\Models\ProductModel())->where('stok <=', 5)->countAllResults();
?>


<nav class="bg-gradient-to-r from-blue-700 to-indigo-700 shadow-lg">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-10">
            <div class="flex items-center gap-2 text-white font-bold text-2xl">
                <span class="material-icons">inventory</span> Stok Produk
            </div>
            <div class="flex gap-6">
                <a href="<?= esc(base_url('products')) ?>"
                class="text-white hover:text-yellow-300 font-semibold flex items-center gap-1">
                <span class="material-icons text-base">inventory_2</span>
                Produk
                </a>
                <a href="#" class="text-white hover:text-yellow-300 font-semibold flex items-center gap-1">
                <span class="material-icons text-base">receipt_long</span>
                    Transaksi
                </a>
            </div>
            </div>

                        <div class="flex items-center gap-3">
                <!-- 🔔 Notifikasi Stok Rendah -->
                <div class="relative">
                    <button id="notificationBtn" type="button" class="p-2 rounded-xl bg-white/20 hover:bg-white/30 text-white transition relative">
                        <span class="material-icons text-base">notifications</span>
                        <?php if ($lowStockCount > 0): ?>
                            <span class="absolute -top-1 -right-1 bg-yellow-400 text-yellow-900 text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">
                                <?= esc($lowStockCount > 9 ? '9+' : $lowStockCount) ?>
                            </span>
                        <?php endif; ?>
                    </button>

                    <!-- Dropdown Notifikasi -->
                    <div id="notificationDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-slate-700 overflow-hidden z-50">
                        <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-4 py-3">
                            <h3 class="text-white font-bold flex items-center gap-2">
                                <span class="material-icons text-base">warning</span>
                                Peringatan Stok Rendah
                            </h3>
                        </div>

                        <div class="max-h-80 overflow-y-auto">
                            <?php foreach ($lowStockProducts as $product): ?>
                                <div class="px-4 py-3 border-b border-gray-100 dark:border-slate-700 hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl <?= esc($product['stok'] == 0 ? 'bg-red-100 dark:bg-red-900/40' : 'bg-yellow-100 dark:bg-yellow-900/40') ?> flex items-center justify-center flex-shrink-0">
                                            <span class="material-icons <?= esc($product['stok'] == 0 ? 'text-red-600 dark:text-red-300' : 'text-yellow-600 dark:text-yellow-300') ?> text-lg">
                                                <?= esc($product['stok'] == 0 ? 'error' : 'warning') ?>
                                            </span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-semibold text-slate-800 dark:text-white text-sm truncate"><?= esc($product['nama_barang']) ?></p>
                                            <p class="text-xs <?= esc($product['stok'] == 0 ? 'text-red-600 dark:text-red-400' : 'text-yellow-600 dark:text-yellow-400') ?> font-semibold">
                                                <?= esc($product['stok'] == 0 ? 'Stok habis!' : 'Stok tersisa: ' . $product['stok'] . ' unit') ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; if (empty($lowStockProducts)): ?>
                                <div class="px-4 py-8 text-center">
                                    <span class="material-icons text-5xl text-gray-300 dark:text-gray-600">check_circle</span>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Semua stok aman! ✅</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($lowStockCount > 0): ?>
                            <a href="<?= esc(base_url('products')) ?>" class="block bg-gray-50 dark:bg-slate-900 px-4 py-3 text-center text-sm font-semibold text-blue-600 dark:text-blue-400 hover:bg-gray-100 dark:hover:bg-slate-700 transition">
                                Lihat Semua Produk →
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tombol Dark Mode -->
                <button id="theme-toggle" type="button" class="p-2 rounded-xl bg-white/20 hover:bg-white/30 text-white transition" title="Ganti Tema">
                    <span id="theme-toggle-dark-icon" class="material-icons text-base hidden">dark_mode</span>
                    <span id="theme-toggle-light-icon" class="material-icons text-base hidden">light_mode</span>
                </button>

                                <!-- 👤 User Dropdown -->
                <div class="relative">
                    <button id="userBtn" type="button" class="flex items-center gap-2 px-3 py-2 rounded-xl bg-white/20 hover:bg-white/30 text-white transition">
                        <span class="material-icons text-base">account_circle</span>
                        <span class="hidden md:inline text-sm font-semibold"><?= esc(session('user')['name']) ?></span>
                        <span class="material-icons text-base">expand_more</span>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="userDropdown" class="hidden absolute right-0 mt-2 w-64 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-slate-700 overflow-hidden z-50">
                        <!-- Info User -->
                        <div class="px-4 py-4 bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center">
                                    <span class="material-icons text-2xl">person</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-bold truncate"><?= esc(session('user')['name']) ?></p>
                                    <p class="text-xs text-blue-100 truncate"><?= esc(session('user')['email']) ?></p>
                                </div>
                            </div>
                            <div class="mt-3 flex items-center gap-2">
                                <span class="px-2 py-1 rounded-full text-xs font-bold <?= esc(((session('user')['role'] ?? '') === 'admin') ? 'bg-yellow-400 text-yellow-900' : 'bg-blue-300 text-blue-900') ?>">
                                    <?= esc(ucfirst(session('user')['role'])) ?>
                                </span>
                            </div>
                        </div>

                        <!-- Menu -->
                        <div class="py-2">
                            <?php if (((session('user')['role'] ?? '') === 'admin')): ?>
                                <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 dark:text-slate-200 hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                                    <span class="material-icons text-base text-blue-500">group</span>
                                    Kelola User
                                </a>
                            <?php endif; ?>

                            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 dark:text-slate-200 hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                                <span class="material-icons text-base text-green-500">person</span>
                                Profil Saya
                            </a>

                            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 dark:text-slate-200 hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                                <span class="material-icons text-base text-purple-500">lock</span>
                                Ganti Password
                            </a>
                        </div>

                        <!-- Logout -->
                        <div class="border-t border-gray-200 dark:border-slate-700">
                            <form action="<?= esc(base_url('logout')) ?>" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-semibold text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition">
                                    <span class="material-icons text-base">logout</span>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            </div>
</nav>
