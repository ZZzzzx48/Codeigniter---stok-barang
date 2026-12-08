<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\ProductModel;

class TransactionController extends BaseController
{
    protected $transactionModel;
    protected $productModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->productModel     = new ProductModel();
    }

    // Menampilkan halaman riwayat transaksi (Bisa diakses Admin & Staff)
    public function index()
    {
        $data = [
            'transactions' => $this->transactionModel
                ->select('transactions.*, products.nama_barang')
                ->join('products', 'products.id = transactions.product_id')
                ->orderBy('transactions.created_at', 'DESC')
                ->findAll(),
            'products'     => $this->productModel->findAll()
        ];

        return view('transactions/index', $data);
    }

    // Fungsi untuk menyimpan transaksi (Bisa diakses Admin & Staff)
    public function store()
    {
        $product_id = $this->request->getPost('product_id');
        $type       = $this->request->getPost('type');
        $qty        = (int) $this->request->getPost('qty');

        $product = $this->productModel->find($product_id);

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        if ($type == 'keluar' && $product['stok'] < $qty) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi! Sisa stok: ' . $product['stok']);
        }

        // 1. Simpan ke tabel transactions
        $this->transactionModel->save([
            'product_id'   => $product_id,
            'type'         => $type,
            'qty'          => $qty,
            'harga_satuan' => $product['harga'],
            'keterangan'   => $this->request->getPost('keterangan') ?? '-',
        ]);

        // 2. Update stok di tabel products
        $newStok = ($type == 'masuk') ? ($product['stok'] + $qty) : ($product['stok'] - $qty);

        $this->productModel->update($product_id, [
            'stok' => $newStok
        ]);

        return redirect()->to(base_url('transactions'))->with('success', 'Transaksi berhasil disimpan dan stok telah diperbarui.');
    }

    // ==========================================
    // FUNGSI BATALKAN TRANSAKSI (KHUSUS ADMIN)
    // ==========================================
    public function cancel($id)
    {
        // Proteksi ketat: Hanya admin yang bisa membatalkan
        $role = session('user')['role'] ?? '';
        if ($role !== 'admin') {
            return redirect()->to(base_url('transactions'))->with('error', 'Hanya Admin yang bisa membatalkan transaksi.');
        }

        // 1. Cari data transaksi
        $transaction = $this->transactionModel->find($id);
        if (!$transaction) {
            return redirect()->to(base_url('transactions'))->with('error', 'Transaksi tidak ditemukan.');
        }

        // 2. Cari data produk terkait
        $product = $this->productModel->find($transaction['product_id']);

        if ($product) {
            // 3. Kembalikan stok (Logika pembalik)
            $newStok = ($transaction['type'] == 'masuk')
                ? ($product['stok'] - $transaction['qty'])
                : ($product['stok'] + $transaction['qty']);

            // Update stok produk
            $this->productModel->update($product['id'], ['stok' => $newStok]);
        }

        // 4. Hapus data transaksi
        $this->transactionModel->delete($id);

        return redirect()->to(base_url('transactions'))->with('success', 'Transaksi berhasil dibatalkan dan stok telah dikembalikan.');
    }
}
