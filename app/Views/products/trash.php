<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sampah Produk | MyStok</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
    <script>
        if (localStorage.getItem('theme') === 'dark' || 
            (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>

<body class="bg-slate-100 dark:bg-slate-900 transition-colors duration-300">

<?= $this->include('navbar') ?>

<div class="max-w-7xl mx-auto px-6 py-8">

    <!-- HEADER -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold text-slate-800 dark:text-white">Sampah Produk</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2">Produk yang dihapus dapat dipulihkan dari sini.</p>
        </div>
        <a href="<?= esc(base_url('products')) ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-2 transition">
            <span class="material-icons">arrow_back</span> Kembali
        </a>
    </div>

    <!-- ALERT -->
    <?php if (session('success')): ?>
        <div class="bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 px-5 py-3 rounded-xl mb-6 flex items-center gap-2">
            <span class="material-icons">check_circle</span>
            <?= esc(session('success')) ?>
        </div>
    <?php endif; ?>

    <!-- TABEL -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl overflow-hidden transition-colors duration-300">
        <table class="min-w-full">
            <thead>
                <tr class="bg-gradient-to-r from-red-700 to-pink-700 text-white">
                    <th class="py-4 px-4 text-left">Produk</th>
                    <th class="py-4 px-4 text-center">Harga</th>
                    <th class="py-4 px-4 text-center">Stok</th>
                    <th class="py-4 px-4 text-center">Dihapus</th>
                    <th class="py-4 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr class="border-b border-gray-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition duration-300">
                    <!-- Produk -->
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-xl bg-blue-100 dark:bg-slate-700 flex items-center justify-center overflow-hidden flex-shrink-0 border border-gray-200 dark:border-slate-600">
                                <?php if ($p['foto']): ?>
                                    <img src="<?= esc(base_url('uploads/' . $p['foto'])) ?>" alt="<?= esc($p['nama_barang']) ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <span class="material-icons text-blue-600 dark:text-blue-400 text-3xl">inventory</span>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h2 class="font-bold text-slate-800 dark:text-white text-lg"><?= esc($p['nama_barang']) ?></h2>
                                <p class="text-xs text-gray-400 dark:text-gray-500">ID Produk : <?= esc($p['id']) ?></p>
                            </div>
                        </div>
                    </td>

                    <!-- Harga -->
                    <td class="font-bold text-blue-600 dark:text-blue-400 text-center">
                        Rp <?= esc(number_format($p['harga'],0,',','.')) ?>
                    </td>

                    <!-- Stok -->
                    <td class="text-center font-bold text-slate-700 dark:text-slate-200">
                        <?= esc($p['stok']) ?>
                    </td>

                    <!-- Tanggal Dihapus -->
                    <td class="text-center text-gray-600 dark:text-gray-400 text-sm">
                        <?= esc(date('d M Y, H:i', strtotime($p['deleted_at']))) ?>
                    </td>

                    <!-- Aksi -->
                    <td>
                        <div class="flex justify-center gap-2">
                            <!-- Restore -->
                            <form action="<?= esc(base_url('products/' . $p['id'] . '/restore')) ?>" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white rounded-xl p-2 shadow transition" title="Pulihkan">
                                    <span class="material-icons text-base">restore</span>
                                </button>
                            </form>

                            <!-- Force Delete -->
                            <form action="<?= esc(base_url('products/' . $p['id'] . '/force-delete')) ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus PERMANEN produk ini? Tidak bisa dikembalikan!')">
                                <?= csrf_field() ?>
                                
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white rounded-xl p-2 shadow transition" title="Hapus Permanen">
                                    <span class="material-icons text-base">delete_forever</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; if (empty($products)): ?>
                <tr>
                    <td colspan="5" class="py-12 text-center text-gray-500 dark:text-gray-400">
                        <span class="material-icons text-6xl opacity-30">delete_outline</span>
                        <p class="mt-3">Sampah kosong. Tidak ada produk yang terhapus.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <?php if ($pager->getPageCount() > 1): ?>
        <div class="mt-6 flex justify-center">
            <?= $pagerHtml ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>