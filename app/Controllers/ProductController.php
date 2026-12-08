<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\TransactionModel;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ProductController extends BaseController
{
    protected $helpers = ['url', 'form', 'security'];

    // folder foto (di dalam public/)
    private const FOTO_DIR = 'uploads/product-photos';

    private ProductModel $products;

    public function __construct()
    {
        $this->products = new ProductModel();
    }

    // aturan validasi tambah/edit (sama seperti di Laravel)
    private function rules(): array
    {
        $rules = [
            'nama_barang' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'deskripsi'   => 'required',
        ];

        // foto bersifat opsional: aturannya hanya dipakai kalau ada file yang diunggah
        $file = $this->request->getFile('foto');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['foto'] = 'is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto,2048]';
        }

        return $rules;
    }

    // simpan file foto, return path relatif (mis. product-photos/abc.jpg) atau null
    private function simpanFoto(): ?string
    {
        $file = $this->request->getFile('foto');

        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $nama = $file->getRandomName();
            $file->move(FCPATH . self::FOTO_DIR, $nama);

            return 'product-photos/' . $nama;
        }

        return null;
    }

    private function hapusFoto(?string $foto): void
    {
        if ($foto) {
            $path = FCPATH . 'uploads/' . $foto;
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    // ========== DAFTAR PRODUK ==========
    public function index()
    {
        $sort      = $this->request->getGet('sort') ?? 'id';
        $direction = $this->request->getGet('direction') ?? 'asc';

        // whitelist kolom yang boleh di-sort
        if (! in_array($sort, ['id', 'nama_barang', 'harga', 'stok'], true)) {
            $sort = 'id';
        }
        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        $products = $this->products->orderBy($sort, $direction)->paginate(10);
        $pager    = $this->products->pager;

        // data grafik (semua produk)
        $all = (new ProductModel())->findAll();

        // --- TAMBAHAN: HITUNG PENDAPATAN & PENGELUARAN ---
        // Gunakan backslash (\) di depan App agar terbaca dengan aman
        $transactionModel = new \App\Models\TransactionModel();

        // Menggunakan select() dengan raw string (false) untuk perkalian
        $totalPendapatan = $transactionModel->select('SUM(qty * harga_satuan) as total', false)
            ->where('type', 'keluar')
            ->get()->getRow()->total ?? 0;

        $totalPengeluaran = $transactionModel->select('SUM(qty * harga_satuan) as total', false)
            ->where('type', 'masuk')
            ->get()->getRow()->total ?? 0;
        // -------------------------------------------------

        return view('products/index', [
            'products'          => $products,
            'pager'             => $pager,
            'pagerHtml'         => view('pager', [
                'pager' => $pager,
                'extra' => ['sort' => $sort, 'direction' => $direction],
                'url'   => base_url('products'),
            ]),
            'sort'              => $sort,
            'direction'         => $direction,
            'chartLabels'       => array_column($all, 'nama_barang'),
            'chartStok'         => array_map('intval', array_column($all, 'stok')),
            'statusTersedia'    => count(array_filter($all, fn($p) => $p['stok'] > 5)),
            'statusHampirHabis' => count(array_filter($all, fn($p) => $p['stok'] >= 1 && $p['stok'] <= 5)),
            'statusHabis'       => count(array_filter($all, fn($p) => (int) $p['stok'] === 0)),

            // TAMBAHAN: Kirim data ke view
            'totalPendapatan'   => $totalPendapatan,
            'totalPengeluaran'  => $totalPengeluaran,
        ]);
    }

    // ========== TAMBAH ==========
    public function store()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->to('products')->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost(['nama_barang', 'harga', 'stok', 'deskripsi']);

        if ($foto = $this->simpanFoto()) {
            $data['foto'] = $foto;
        }

        $this->products->insert($data);

        return redirect()->to('products')->with('success', 'barang berhasil ditambahkan');
    }

    // ========== EDIT (khusus admin) ==========
    public function update($id)
    {
        $product = $this->products->find($id);
        if (! $product) {
            return redirect()->to('products')->with('errors', ['Produk tidak ditemukan']);
        }

        if (! $this->validate($this->rules())) {
            return redirect()->to('products')->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost(['nama_barang', 'harga', 'stok', 'deskripsi']);

        if ($foto = $this->simpanFoto()) {
            $this->hapusFoto($product['foto']);   // hapus foto lama
            $data['foto'] = $foto;
        }

        $this->products->update($id, $data);

        return redirect()->to('products')->with('success', 'barang berhasil diupdate');
    }

    // ========== HAPUS (soft delete, khusus admin) ==========
    public function delete($id)
    {
        $this->products->delete($id);   // soft delete, foto tetap aman

        return redirect()->to('products')->with('success', 'barang berhasil dihapus');
    }

    // ========== TONG SAMPAH ==========
    public function trash()
    {
        $products = $this->products->onlyDeleted()->orderBy('deleted_at', 'DESC')->paginate(10);

        return view('products/trash', [
            'products' => $products,
            'pager'    => $this->products->pager,
            'pagerHtml' => view('pager', [
                'pager' => $this->products->pager,
                'extra' => [],
                'url'   => base_url('products/trash'),
            ]),
        ]);
    }

    public function restore($id)
    {
        $this->products->builder()->where('id', $id)->update(['deleted_at' => null]);

        return redirect()->to('products/trash')->with('success', 'Produk berhasil dipulihkan!');
    }

    public function forceDelete($id)
    {
        $product = $this->products->onlyDeleted()->find($id);

        if ($product) {
            $this->hapusFoto($product['foto']);
            $this->products->delete($id, true);   // true = hapus permanen
        }

        return redirect()->to('products/trash')->with('success', 'Produk berhasil dihapus permanen!');
    }

    // ========== PDF ==========
    public function downloadPdf()
    {
        $html = view('products/product_pdf', ['products' => $this->products->findAll()]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="Laporan-Data-Product-MyToko.pdf"')
            ->setBody($dompdf->output());
    }

    // ========== EXCEL ==========
    public function exportExcel()
    {
        $products = $this->products->orderBy('id', 'asc')->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();

        $sheet->fromArray(['No', 'Nama Barang', 'Harga', 'Stok', 'Status', 'Deskripsi', 'Tanggal Dibuat'], null, 'A1');

        $baris = 2;
        foreach ($products as $i => $p) {
            if ((int) $p['stok'] === 0) {
                $status = 'Habis';
            } elseif ($p['stok'] <= 5) {
                $status = 'Hampir Habis';
            } else {
                $status = 'Tersedia';
            }

            $sheet->fromArray([
                $i + 1,
                $p['nama_barang'],
                'Rp ' . number_format($p['harga'], 0, ',', '.'),
                $p['stok'],
                $status,
                $p['deskripsi'],
                date('d/m/Y H:i', strtotime($p['created_at'])),
            ], null, 'A' . $baris);
            $baris++;
        }

        // gaya header
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '3B82F6']],
            'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
        ]);
        foreach (range('A', 'G') as $kolom) {
            $sheet->getColumnDimension($kolom)->setAutoSize(true);
        }

        ob_start();
        (new Xlsx($spreadsheet))->save('php://output');
        $isi = ob_get_clean();

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="Laporan-Produk-MyStok.xlsx"')
            ->setBody($isi);
    }
}
