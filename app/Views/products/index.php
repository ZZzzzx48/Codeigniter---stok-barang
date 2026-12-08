<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Produk | MyStok</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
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

    <?php if (session('success')): ?>
        <div class="max-w-7xl mx-auto px-6 pt-6">
            <div class="bg-green-100 border border-green-300 text-green-700 rounded-xl p-3"><?= esc(session('success')) ?></div>
        </div>
    <?php endif; ?>
    <?php if (session('errors')): ?>
        <div class="max-w-7xl mx-auto px-6 pt-6">
            <div class="bg-red-100 border border-red-300 text-red-700 rounded-xl p-3">
                <?php foreach ((array) session('errors') as $err): ?><div><?= esc($err) ?></div><?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="max-w-7xl mx-auto px-6 py-8">

        <!-- HEADER -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-slate-800 dark:text-white">Dashboard Stok Produk</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2">Kelola seluruh data Stok Produk dengan mudah.</p>
        </div>

        <!-- CARD -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">

            <!-- Kartu 1: Total Produk -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl shadow-lg p-5 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-blue-100 text-sm">Total Produk</p>
                        <h2 class="text-3xl font-bold mt-1"><?= esc(count($products)) ?></h2>
                    </div>
                    <span class="material-icons text-4xl opacity-80">inventory_2</span>
                </div>
            </div>

            <!-- Kartu 2: Total Stok -->
            <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl shadow-lg p-5 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-green-100 text-sm">Total Stok</p>
                        <h2 class="text-3xl font-bold mt-1"><?= esc(array_sum(array_column($products, 'stok'))) ?></h2>
                    </div>
                    <span class="material-icons text-4xl opacity-80">warehouse</span>
                </div>
            </div>

            <!-- Kartu 3: Nilai Barang -->
            <div class="bg-gradient-to-r from-red-500 to-pink-500 rounded-2xl shadow-lg p-5 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-red-100 text-sm">Nilai Barang</p>
                        <h2 class="text-lg font-bold mt-2">
                            Rp <?= esc(number_format(array_sum(array_map(fn($p) => $p['harga'] * $p['stok'], $products)), 0, ',', '.')) ?>
                        </h2>
                    </div>
                    <span class="material-icons text-4xl opacity-80">payments</span>
                </div>
            </div>

            <!-- Kartu 4: Total Pendapatan (BARU) -->
            <div class="bg-gradient-to-r from-emerald-500 to-teal-600 rounded-2xl shadow-lg p-5 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-emerald-100 text-sm">Pendapatan</p>
                        <h2 class="text-lg font-bold mt-2">
                            Rp <?= esc(number_format($totalPendapatan, 0, ',', '.')) ?>
                        </h2>
                    </div>
                    <span class="material-icons text-4xl opacity-80">trending_up</span>
                </div>
            </div>

            <!-- Kartu 5: Total Pengeluaran (BARU) -->
            <div class="bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl shadow-lg p-5 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-orange-100 text-sm">Pengeluaran</p>
                        <h2 class="text-lg font-bold mt-2">
                            Rp <?= esc(number_format($totalPengeluaran, 0, ',', '.')) ?>
                        </h2>
                    </div>
                    <span class="material-icons text-4xl opacity-80">trending_down</span>
                </div>
            </div>

        </div>
        <!-- ================= GRAFIK ================= -->
        <div class="grid md:grid-cols-2 gap-6 mb-8">
            <!-- Grafik Stok per Produk -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg p-6 transition-colors duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white">Stok per Produk</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah stok setiap produk</p>
                    </div>
                    <span class="material-icons text-blue-500 text-3xl">bar_chart</span>
                </div>
                <div class="h-64">
                    <canvas id="chartStok"></canvas>
                </div>
            </div>

            <!-- Grafik Status Produk -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg p-6 transition-colors duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white">Status Produk</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Distribusi status stok</p>
                    </div>
                    <span class="material-icons text-purple-500 text-3xl">donut_large</span>
                </div>
                <div class="h-64 flex justify-center">
                    <canvas id="chartStatus"></canvas>
                </div>
            </div>
        </div>

        <!-- TOOLBAR -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg p-5 mb-6 flex flex-col lg:flex-row justify-between gap-4 transition-colors duration-300">
            <!-- Search & Filter -->
            <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                <!-- Input Search -->
                <div class="relative w-full sm:w-72">
                    <span class="material-icons absolute left-3 top-3 text-gray-400 dark:text-gray-500">search</span>
                    <input type="text" id="searchInput" placeholder="Cari Produk..."
                        class="w-full border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 rounded-xl py-3 pl-10 pr-4 outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Dropdown Filter Status -->
                <div class="relative w-full sm:w-52">
                    <span class="material-icons absolute left-3 top-3 text-gray-400 dark:text-gray-500 pointer-events-none">filter_list</span>
                    <select id="filterStatus"
                        class="w-full appearance-none border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white rounded-xl py-3 pl-10 pr-8 outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                        <option value="all">Semua Status</option>
                        <option value="tersedia">Tersedia</option>
                        <option value="hampir_habis">Hampir Habis</option>
                        <option value="habis">Habis</option>
                    </select>
                    <span class="material-icons absolute right-3 top-3 text-gray-400 dark:text-gray-500 pointer-events-none">expand_more</span>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex gap-3">
                <?php if (((session('user')['role'] ?? '') === 'admin')): ?>
                    <button onclick="toggle_modal()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl shadow-lg transition">
                        ➕ Tambah Produk
                    </button>
                <?php endif; ?>
                <?php if (((session('user')['role'] ?? '') === 'admin')): ?>
                    <a href="<?= esc(base_url('products/download-pdf')) ?>" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-2">
                        <span class="material-icons">picture_as_pdf</span> Export PDF
                    </a>
                    <a href="<?= esc(base_url('products/export-excel')) ?>" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-2 transition">
                        <span class="material-icons">table_view</span> Export Excel
                    </a>
                <?php endif; ?>
                <?php if (((session('user')['role'] ?? '') === 'admin')): ?>
                    <a href="<?= esc(base_url('products/trash')) ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-2 transition">
                        <span class="material-icons">delete_outline</span> Sampah
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- TABEL -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl overflow-hidden transition-colors duration-300">
            <table id="productTable" class="min-w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-700 to-indigo-700 text-white">

                        <th class="py-4 px-4 text-left">
                            <a href="<?= esc(base_url('products') . '?' . http_build_query(['sort' => 'nama_barang', 'direction' => $sort == 'nama_barang' && $direction == 'asc' ? 'desc' : 'asc', 'page' => 1])) ?>"
                                class="flex items-center gap-1 hover:text-yellow-300 transition">
                                Produk
                                <?php if ($sort == 'nama_barang'): ?>
                                    <span class="material-icons text-base"><?= esc($direction == 'asc' ? 'arrow_upward' : 'arrow_downward') ?></span>
                                <?php else: ?>
                                    <span class="material-icons text-base opacity-50">unfold_more</span>
                                <?php endif; ?>
                            </a>
                        </th>


                        <th class="py-4 px-4 text-center">
                            <a href="<?= esc(base_url('products') . '?' . http_build_query(['sort' => 'harga', 'direction' => $sort == 'harga' && $direction == 'asc' ? 'desc' : 'asc', 'page' => 1])) ?>"
                                class="flex items-center justify-center gap-1 hover:text-yellow-300 transition">
                                Harga
                                <?php if ($sort == 'harga'): ?>
                                    <span class="material-icons text-base"><?= esc($direction == 'asc' ? 'arrow_upward' : 'arrow_downward') ?></span>
                                <?php else: ?>
                                    <span class="material-icons text-base opacity-50">unfold_more</span>
                                <?php endif; ?>
                            </a>
                        </th>


                        <th class="py-4 px-4 text-center">
                            <a href="<?= esc(base_url('products') . '?' . http_build_query(['sort' => 'stok', 'direction' => $sort == 'stok' && $direction == 'asc' ? 'desc' : 'asc', 'page' => 1])) ?>"
                                class="flex items-center justify-center gap-1 hover:text-yellow-300 transition">
                                Stok
                                <?php if ($sort == 'stok'): ?>
                                    <span class="material-icons text-base"><?= esc($direction == 'asc' ? 'arrow_upward' : 'arrow_downward') ?></span>
                                <?php else: ?>
                                    <span class="material-icons text-base opacity-50">unfold_more</span>
                                <?php endif; ?>
                            </a>
                        </th>


                        <th class="py-4 px-4 text-center">Status</th>


                        <th class="py-4 px-4 text-center">Deskripsi</th>


                        <th class="py-4 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr class="border-b border-gray-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition duration-300"
                            data-status="<?= esc($p['stok'] == 0 ? 'habis' : ($p['stok'] <= 5 ? 'hampir_habis' : 'tersedia')) ?>">
                            <!-- Produk & Foto -->
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-xl bg-blue-100 dark:bg-slate-700 flex items-center justify-center overflow-hidden flex-shrink-0 border border-gray-200 dark:border-slate-600">
                                        <?php if ($p['foto']): ?>
                                            <img src="<?= esc(base_url('uploads/' . $p['foto'])) ?>"
                                                alt="<?= esc($p['nama_barang']) ?>"
                                                class="w-full h-full object-cover cursor-pointer hover:scale-110 transition duration-300"
                                                onclick="showImagePreview('<?= esc(base_url('uploads/' . $p['foto'])) ?>')">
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
                                Rp <?= esc(number_format($p['harga'], 0, ',', '.')) ?>
                            </td>

                            <!-- Stok -->
                            <td class="text-center font-bold text-slate-700 dark:text-slate-200">
                                <?= esc($p['stok']) ?>
                            </td>

                            <!-- Status -->
                            <td class="text-center">
                                <?php if ($p['stok'] == 0): ?>
                                    <span class="bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-300 px-3 py-1 rounded-full text-sm font-semibold">Habis</span>
                                <?php elseif ($p['stok'] <= 5): ?>
                                    <span class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-300 px-3 py-1 rounded-full text-sm font-semibold">Hampir Habis</span>
                                <?php else: ?>
                                    <span class="bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 px-3 py-1 rounded-full text-sm font-semibold">Tersedia</span>
                                <?php endif; ?>
                            </td>

                            <!-- Deskripsi -->
                            <td class="text-gray-600 dark:text-gray-400 max-w-xs">
                                <?= esc($p['deskripsi']) ?>
                            </td>

                            <!-- Tombol Aksi -->
                            <td>
                                <div class="flex justify-center gap-2">
                                    <!-- 👁️ Lihat Detail — Semua bisa -->
                                    <button onclick='toggle_detail(<?= json_encode($p, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>)' class="bg-blue-500 hover:bg-blue-600 text-white rounded-xl p-2 shadow transition" title="Lihat Detail">
                                        <span class="material-icons text-base">visibility</span>
                                    </button>

                                    <?php if (((session('user')['role'] ?? '') === 'admin')): ?>
                                        <!-- ✏️ Edit — Admin Only -->
                                        <button onclick='toggle_edit(<?= json_encode($p, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>)' class="bg-green-500 hover:bg-green-600 text-white rounded-xl p-2 shadow transition" title="Edit Produk">
                                            <span class="material-icons text-base">edit</span>
                                        </button>

                                        <!-- 🗑️ Hapus — Admin Only -->
                                        <button onclick="if(confirm('Yakin ingin menghapus produk ini?')){document.getElementById('form-delete<?= esc($p['id']) ?>').submit();}" class="bg-red-500 hover:bg-red-600 text-white rounded-xl p-2 shadow transition" title="Hapus Produk">
                                            <span class="material-icons text-base">delete</span>
                                        </button>

                                        <form id="form-delete<?= esc($p['id']) ?>" action="<?= esc(base_url('products/' . $p['id'] . '/delete')) ?>" method="POST" class="hidden">
                                            <?= csrf_field() ?>

                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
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


    <div id="modal-detail-item" class="fixed inset-0 hidden items-center justify-center bg-black/60 backdrop-blur-sm z-50 px-4">
        <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden transition-colors duration-300">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-3xl font-bold text-white">Detail Produk</h2>
                        <p class="text-blue-100 mt-2">Informasi lengkap produk</p>
                    </div>
                    <button type="button" onclick="close_detail()" class="text-white hover:bg-white/20 rounded-xl p-2">
                        <span class="material-icons text-3xl">close</span>
                    </button>
                </div>
            </div>

            <div class="p-6">

                <!-- FOTO PRODUK DETAIL -->
                <div class="flex justify-center mb-5">
                    <div class="w-32 h-32 rounded-2xl bg-blue-100 flex items-center justify-center overflow-hidden shadow border">
                        <span id="detail_icon_fallback" class="material-icons text-blue-600 text-6xl">inventory_2</span>
                        <img id="detail_img"
                            src=""
                            alt=""
                            class="w-full h-full object-cover hidden cursor-pointer hover:scale-105 transition duration-300"
                            onclick="previewDetailImage(this.src)">
                    </div>
                </div>

                <div class="text-center mb-6">
                    <h3 id="detail_nama" class="text-2xl font-bold text-slate-800">-</h3>
                    <p class="text-sm text-gray-400 mt-1">ID Produk : <span id="detail_id">-</span></p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-blue-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500">Harga</p>
                        <p id="detail_harga" class="text-lg font-bold text-blue-600">-</p>
                    </div>
                    <div class="bg-green-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500">Stok</p>
                        <p id="detail_stok" class="text-lg font-bold text-green-600">-</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500 mb-2">Status</p>
                        <span id="detail_status" class="inline-block px-3 py-1 rounded-full text-sm font-semibold">-</span>
                    </div>
                    <div class="bg-purple-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500">Ditambahkan</p>
                        <p id="detail_tanggal" class="text-sm font-semibold text-purple-600 mt-1">-</p>
                    </div>
                </div>

                <div class="mt-5">
                    <p class="text-sm font-semibold text-gray-600 mb-2">Deskripsi</p>
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p id="detail_deskripsi" class="text-gray-600 text-sm leading-relaxed">-</p>
                    </div>
                </div>

                <div class="flex justify-end mt-6">
                    <button type="button" onclick="close_detail()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-3 rounded-xl transition">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <?php if (((session('user')['role'] ?? '') === 'admin')): ?>
        <div id="modal-tambah-item" class="fixed inset-0 hidden items-center justify-center bg-black/60 backdrop-blur-sm z-50 px-4">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-xl overflow-hidden max-h-[90vh] overflow-y-auto">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-3xl font-bold text-white">Tambah Produk Baru</h2>
                            <p class="text-blue-100 mt-2">Isi data dan unggah foto produk.</p>
                        </div>
                        <span class="material-icons text-white text-6xl">inventory_2</span>
                    </div>
                </div>

                <!-- Tambahkan enctype="multipart/form-data" untuk upload file -->
                <form action="<?= esc(base_url('products')) ?>" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                    <?= csrf_field() ?>
                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Nama Produk</label>
                        <input type="text" name="nama_barang" required placeholder="Masukkan nama produk..."
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-2 font-semibold text-gray-700">Harga</label>
                            <input type="number" name="harga" required class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block mb-2 font-semibold text-gray-700">Jumlah Stok</label>
                            <input type="number" name="stok" required class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Upload Foto Produk</label>
                        <input type="file" name="foto" accept="image/*" class="w-full border border-gray-300 rounded-xl px-4 py-2 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>

                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Deskripsi</label>
                        <textarea rows="3" name="deskripsi" class="w-full rounded-xl border border-gray-300 px-4 py-3 resize-none focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Masukkan deskripsi produk..."></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-3">
                        <button type="button" onclick="toggle_modal()" class="bg-gray-300 hover:bg-gray-400 px-5 py-3 rounded-xl transition">Batal</button>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl shadow-lg transition">💾 Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <div id="modal-edit-item" class="fixed inset-0 hidden items-center justify-center bg-black/60 backdrop-blur-sm z-50 px-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-xl overflow-hidden max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-green-600 to-emerald-600 p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-3xl font-bold text-white">Edit Produk</h2>
                        <p class="text-green-100 mt-2">Perbarui data dan foto produk.</p>
                    </div>
                    <span class="material-icons text-white text-6xl">edit</span>
                </div>
            </div>

            <form id="form-edit" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                <?= csrf_field() ?>


                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Nama Produk</label>
                    <input id="edit_nama_barang" type="text" name="nama_barang" required
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-green-500 outline-none">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Harga</label>
                        <input id="edit_harga" type="number" name="harga" required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-green-500 outline-none">
                    </div>
                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Jumlah Stok</label>
                        <input id="edit_stok" type="number" name="stok" readonly class="w-full rounded-xl border border-gray-300 bg-gray-100 px-4 py-3 outline-none cursor-not-allowed text-gray-500">
                    </div>
                </div>

                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Ganti Foto Produk (Opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="w-full border border-gray-300 rounded-xl px-4 py-2 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                </div>

                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="3"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 resize-none focus:ring-2 focus:ring-green-500 outline-none"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-3">
                    <button type="button" onclick="close_edit_modal()" class="bg-gray-300 hover:bg-gray-400 px-5 py-3 rounded-xl transition">Batal</button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl shadow-lg transition">✏️ Update Produk</button>
                </div>
            </form>
        </div>
    </div>


    <div id="imagePreviewModal" class="fixed inset-0 z-[9999] hidden bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <!-- Tombol Close (X) -->
        <span class="absolute top-5 right-8 text-white text-5xl font-bold cursor-pointer hover:text-red-500 transition duration-300" onclick="closeImagePreview()">&times;</span>

        <!-- Gambar Preview -->
        <img id="previewImage" class="max-w-full max-h-[90vh] rounded-lg shadow-2xl object-contain scale-95 transition-transform duration-300" src="" alt="Preview">
    </div>

    <script>
        function toggle_modal() {
            const modal = document.getElementById('modal-tambah-item');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }

        function toggle_edit(item) {
            const modal = document.getElementById('modal-edit-item');
            document.getElementById('form-edit').action = '<?= rtrim(base_url(), '/') ?>/products/' + item.id + '/update';
            document.getElementById('edit_nama_barang').value = item.nama_barang;
            document.getElementById('edit_harga').value = item.harga;
            document.getElementById('edit_stok').value = item.stok;
            document.getElementById('edit_deskripsi').value = item.deskripsi;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function close_edit_modal() {
            const modal = document.getElementById('modal-edit-item');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }

        function toggle_detail(item) {
            const modal = document.getElementById('modal-detail-item');
            if (!modal) return;

            document.getElementById('detail_nama').innerText = item.nama_barang ?? '-';
            document.getElementById('detail_id').innerText = item.id ?? '-';
            document.getElementById('detail_harga').innerText = 'Rp ' + Number(item.harga ?? 0).toLocaleString('id-ID');
            document.getElementById('detail_stok').innerText = (item.stok ?? 0) + ' unit';
            document.getElementById('detail_deskripsi').innerText = item.deskripsi ?? 'Tidak ada deskripsi';

            // Tampilkan foto di Modal Detail
            const imgEl = document.getElementById('detail_img');
            const iconEl = document.getElementById('detail_icon_fallback');
            if (item.foto) {
                imgEl.src = '<?= rtrim(base_url(), '/') ?>/uploads/' + item.foto;
                imgEl.classList.remove('hidden');
                iconEl.classList.add('hidden');
            } else {
                imgEl.src = '';
                imgEl.classList.add('hidden');
                iconEl.classList.remove('hidden');
            }

            // Status
            const status = document.getElementById('detail_status');
            if (item.stok == 0) {
                status.innerText = 'Habis';
                status.className = 'inline-block px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700';
            } else if (item.stok <= 5) {
                status.innerText = 'Hampir Habis';
                status.className = 'inline-block px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-700';
            } else {
                status.innerText = 'Tersedia';
                status.className = 'inline-block px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700';
            }

            // Tanggal
            if (item.created_at) {
                const tanggal = new Date(item.created_at);
                document.getElementById('detail_tanggal').innerText = tanggal.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                });
            } else {
                document.getElementById('detail_tanggal').innerText = 'Tidak tersedia';
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function close_detail() {
            const modal = document.getElementById('modal-detail-item');
            if (!modal) return;
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }

        // ==== SEARCH & FILTER STATUS ====
        function filterTable() {
            const keyword = document.getElementById("searchInput").value.toLowerCase();
            const statusFilter = document.getElementById("filterStatus").value;
            const rows = document.querySelectorAll("#productTable tbody tr");

            rows.forEach(function(row) {
                const text = row.innerText.toLowerCase();
                const rowStatus = row.getAttribute("data-status");

                const matchSearch = text.includes(keyword);
                const matchStatus = (statusFilter === "all") || (rowStatus === statusFilter);

                if (matchSearch && matchStatus) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        }

        // Event listener untuk search
        document.getElementById("searchInput").addEventListener("keyup", filterTable);

        // Event listener untuk dropdown filter
        document.getElementById("filterStatus").addEventListener("change", filterTable);

        // ==== FUNGSI PREVIEW GAMBAR ====
        function showImagePreview(imageUrl) {
            const modal = document.getElementById("imagePreviewModal");
            const modalImg = document.getElementById("previewImage");

            // Tampilkan modal dengan menghapus class 'hidden'
            modal.classList.remove("hidden");

            // Set gambar dan beri sedikit efek zoom
            modalImg.src = imageUrl;
            setTimeout(() => {
                modalImg.classList.remove("scale-95");
                modalImg.classList.add("scale-100");
            }, 10);
        }

        function closeImagePreview() {
            const modal = document.getElementById("imagePreviewModal");
            const modalImg = document.getElementById("previewImage");

            // Sembunyikan modal dengan menambahkan class 'hidden'
            modal.classList.add("hidden");
            modalImg.classList.add("scale-95");
            modalImg.classList.remove("scale-100");
        }

        // Menutup modal jika area hitam di luar gambar diklik
        document.getElementById("imagePreviewModal").addEventListener("click", function(e) {
            if (e.target === this) {
                closeImagePreview();
            }
        });

        // Menutup modal jika tombol 'Escape' di keyboard ditekan
        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape") {
                closeImagePreview();
            }
        });
        // ==== AKHIR FUNGSI PREVIEW GAMBAR ====

        // ==== PREVIEW GAMBAR DARI MODAL DETAIL ====
        function previewDetailImage(imageUrl) {
            // Pastikan gambarnya ada (tidak kosong / hidden)
            if (!imageUrl || imageUrl === window.location.href || imageUrl.endsWith('/')) {
                return; // Jangan buka preview jika tidak ada gambar
            }

            // Panggil fungsi preview yang sudah ada
            showImagePreview(imageUrl);
        }

        // ==== DARK MODE TOGGLE ====
        const themeToggleBtn = document.getElementById('theme-toggle');
        if (themeToggleBtn) {
            const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
            const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

            // Cek status dark mode saat halaman dimuat
            if (document.documentElement.classList.contains('dark')) {
                themeToggleLightIcon.classList.remove('hidden');
            } else {
                themeToggleDarkIcon.classList.remove('hidden');
            }

            // Toggle saat tombol diklik
            themeToggleBtn.addEventListener('click', function() {
                document.documentElement.classList.toggle('dark');
                themeToggleDarkIcon.classList.toggle('hidden');
                themeToggleLightIcon.classList.toggle('hidden');

                if (document.documentElement.classList.contains('dark')) {
                    localStorage.setItem('theme', 'dark');
                } else {
                    localStorage.setItem('theme', 'light');
                }
            });
        }
        // ================= GRAFIK =================
        const isDark = document.documentElement.classList.contains('dark');
        const textColor = isDark ? '#e2e8f0' : '#1e293b';
        const gridColor = isDark ? 'rgba(148, 163, 184, 0.2)' : 'rgba(0, 0, 0, 0.1)';

        // ---- Grafik Stok per Produk ----
        const ctxStok = document.getElementById('chartStok').getContext('2d');
        new Chart(ctxStok, {
            type: 'bar',
            data: {
                labels: <?= json_encode($chartLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
                datasets: [{
                    label: 'Jumlah Stok',
                    data: <?= json_encode($chartStok, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
                    backgroundColor: 'rgba(59, 130, 246, 0.7)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                    hoverBackgroundColor: 'rgba(59, 130, 246, 1)',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: textColor,
                            stepSize: 5
                        },
                        grid: {
                            color: gridColor
                        }
                    },
                    x: {
                        ticks: {
                            color: textColor
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // ---- Grafik Status Produk ----
        const ctxStatus = document.getElementById('chartStatus').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: ['Tersedia', 'Hampir Habis', 'Habis'],
                datasets: [{
                    data: [<?= esc($statusTersedia) ?>, <?= esc($statusHampirHabis) ?>, <?= esc($statusHabis) ?>],
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(234, 179, 8, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderColor: '#fff',
                    borderWidth: 3,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: textColor,
                            font: {
                                size: 13
                            },
                            padding: 15,
                            usePointStyle: true,
                        }
                    }
                }
            }
        });

        // ==== NOTIFIKASI TOGGLE ====
        const notifBtn = document.getElementById('notificationBtn');
        const notifDropdown = document.getElementById('notificationDropdown');

        if (notifBtn && notifDropdown) {
            notifBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                notifDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', function(e) {
                if (!notifDropdown.contains(e.target) && !notifBtn.contains(e.target)) {
                    notifDropdown.classList.add('hidden');
                }
            });
        }

        // ==== USER DROPDOWN TOGGLE ====
        const userBtn = document.getElementById('userBtn');
        const userDropdown = document.getElementById('userDropdown');

        if (userBtn && userDropdown) {
            userBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                userDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', function(e) {
                if (!userDropdown.contains(e.target) && !userBtn.contains(e.target)) {
                    userDropdown.classList.add('hidden');
                }
            });
        }
    </script>
</body>

</html>