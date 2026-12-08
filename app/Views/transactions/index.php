<?= $this->include('navbar') ?>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

<?php if (session()->getFlashdata('error')): ?>
    <div class="max-w-7xl mx-auto px-6 pt-6">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline"><?= session()->getFlashdata('error') ?></span>
        </div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="max-w-7xl mx-auto px-6 pt-6">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative" role="alert">
            <strong class="font-bold">Berhasil!</strong>
            <span class="block sm:inline"><?= session()->getFlashdata('success') ?></span>
        </div>
    </div>
<?php endif; ?>

<div class="max-w-7xl mx-auto px-6 py-8">
    <!-- HEADER -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <!-- Judul dengan warna tegas agar terlihat -->
            <h1 class="text-3xl font-extrabold text-blue-900 dark:text-white">Riwayat Transaksi</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Catatan barang masuk dan keluar.</p>
        </div>
        <button onclick="toggle_modal()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl shadow-lg transition flex items-center gap-2 font-semibold">
            <span class="material-icons">add</span> Tambah Transaksi
        </button>
    </div>

    <!-- TABEL RIWAYAT -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-slate-700">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-700 to-indigo-700 text-white">
                        <th class="py-4 px-6 text-left font-semibold">Tanggal</th>
                        <th class="py-4 px-6 text-left font-semibold">Nama Barang</th>
                        <th class="py-4 px-6 text-center font-semibold">Tipe</th>
                        <th class="py-4 px-6 text-center font-semibold">Jumlah</th>
                        <th class="py-4 px-6 text-center font-semibold">Harga Satuan</th>
                        <th class="py-4 px-6 text-left font-semibold">Keterangan</th>
                        <th class="py-4 px-6 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-10 text-gray-500 dark:text-gray-400">
                                <span class="material-icons text-5xl mb-2 text-gray-300">receipt_long</span>
                                <br>Belum ada data transaksi.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $t): ?>
                            <tr class="border-b border-gray-100 dark:border-slate-700 hover:bg-blue-50 dark:hover:bg-slate-700 transition duration-200">
                                <td class="px-6 py-4 text-gray-700 dark:text-gray-300 whitespace-nowrap">
                                    <?= date('d/m/Y H:i', strtotime($t['created_at'])) ?>
                                </td>
                                <td class="px-6 py-4 font-bold text-slate-800 dark:text-white">
                                    <?= esc($t['nama_barang']) ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php if ($t['type'] == 'masuk'): ?>
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Masuk</span>
                                    <?php else: ?>
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Keluar</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-center font-bold <?= $t['type'] == 'masuk' ? 'text-green-600' : 'text-red-600' ?>">
                                    <?= $t['type'] == 'masuk' ? '+' : '-' ?><?= esc($t['qty']) ?>
                                </td>
                                <td class="px-6 py-4 text-center text-gray-700 dark:text-gray-300">
                                    Rp <?= number_format($t['harga_satuan'], 0, ',', '.') ?>
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                    <?= esc($t['keterangan']) ?>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <?php if (((session('user')['role'] ?? '') === 'admin')): ?>
                                        <form action="<?= base_url('transactions/cancel/' . $t['id']) ?>" method="POST" class="inline" onsubmit="return confirm('Yakin ingin membatalkan transaksi ini? Stok akan dikembalikan seperti semula.')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white rounded-lg p-2 shadow transition" title="Batalkan Transaksi">
                                                <span class="material-icons text-sm">cancel</span>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL FORM TRANSAKSI -->
<div id="modal-transaksi" class="fixed inset-0 hidden items-center justify-center bg-black/60 backdrop-blur-sm z-50 px-4 transition-all duration-300">
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-2xl w-full max-w-md overflow-hidden transform scale-100 transition-transform">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-white">Tambah Transaksi</h2>
                <p class="text-blue-100 mt-1 text-sm">Catat barang masuk atau keluar.</p>
            </div>
            <button type="button" onclick="toggle_modal()" class="text-white hover:bg-white/20 rounded-full p-2 transition">
                <span class="material-icons">close</span>
            </button>
        </div>

        <form action="<?= base_url('transactions/store') ?>" method="POST" class="p-6 space-y-5">
            <?= csrf_field() ?>

            <div>
                <label class="block mb-2 font-bold text-gray-700 dark:text-gray-300 text-sm">Tipe Transaksi</label>
                <select name="type" required class="w-full rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition">
                    <option value="masuk">Barang Masuk (+)</option>
                    <option value="keluar">Barang Keluar (-)</option>
                </select>
            </div>

            <div>
                <label class="block mb-2 font-bold text-gray-700 dark:text-gray-300 text-sm">Pilih Produk</label>
                <select name="product_id" required class="w-full rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition">
                    <option value="">-- Pilih Produk --</option>
                    <?php foreach ($products as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= esc($p['nama_barang']) ?> (Sisa: <?= $p['stok'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block mb-2 font-bold text-gray-700 dark:text-gray-300 text-sm">Jumlah (Qty)</label>
                <input type="number" name="qty" required min="1" class="w-full rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Masukkan jumlah...">
            </div>

            <div>
                <label class="block mb-2 font-bold text-gray-700 dark:text-gray-300 text-sm">Keterangan (Opsional)</label>
                <textarea name="keterangan" rows="2" class="w-full rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-3 resize-none focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Cth: Beli dari supplier..."></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-gray-100 dark:border-slate-700 mt-2">
                <button type="button" onclick="toggle_modal()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-3 rounded-xl transition font-semibold">Batal</button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl shadow-lg transition font-semibold flex items-center gap-2">
                    <span class="material-icons text-sm">save</span> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggle_modal() {
        const modal = document.getElementById('modal-transaksi');
        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        } else {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }
</script>