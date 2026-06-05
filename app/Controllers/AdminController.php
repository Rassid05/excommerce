<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ProdukModel;
use App\Models\KategoriModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use App\Models\PesananModel;

class AdminController extends BaseController
{
    // ==========================================
    // MENU UTAMA: DASHBOARD OVERVIEW
    // ==========================================
    public function __construct()
    {
        // Inisialisasi model yang sudah Anda gunakan
        $this->pesananModel = new PesananModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $role = session()->get('role');
        
        // 1. Data Kategori
        $kategoriModel = new KategoriModel();
        $data['kategori'] = $kategoriModel->orderBy('id', 'DESC')->paginate(10, 'kategori');
        $data['pager_kategori'] = $kategoriModel->pager;

        // 2. Data Transaksi dengan Pager
        $page = $this->request->getVar('page_transaksi') ? (int)$this->request->getVar('page_transaksi') : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $data['transaksi_terbaru'] = $db->table('pesanan')
            ->select('pesanan.*, users.nama_lengkap as nama_akun')
            ->join('users', 'users.id = pesanan.user_id', 'left')
            ->orderBy('pesanan.id', 'DESC')
            ->limit($limit, $offset)
            ->get()
            ->getResultArray();

        // DEFINISIKAN VARIABLE DISINI agar tidak error
        $totalTrx = $db->table('pesanan')->countAllResults();
        $pager = \Config\Services::pager();
        $data['pager_transaksi'] = $pager->makeLinks($page, $limit, $totalTrx, 'default_full', 0, 'transaksi');

        $data['total_penjualan'] = $this->_getPenjualanData('bulanan');
        $data['total_pesanan_baru'] = $db->table('pesanan')->whereIn('status_pesanan', ['pending', 'dipacking'])->countAllResults();
        $data['stok_menipis'] = $db->table('produk')->selectSum('stok')->get()->getRowArray()['stok'] ?? 0;

        // Analisis Produk Terlaris (Khusus Superadmin)
        if ($role === 'super_admin') {
            $data['produk_laris'] = $db->table('detail_pesanan')
                ->select('produk.nama_produk, 
                        SUM(detail_pesanan.jumlah) as total_terjual, 
                        SUM(detail_pesanan.jumlah * detail_pesanan.harga_saat_beli) as omzet')
                ->join('produk', 'produk.id = detail_pesanan.produk_id', 'left')
                ->groupBy('detail_pesanan.produk_id')
                ->orderBy('total_terjual', 'DESC')
                ->limit(5)
                ->get()
                ->getResultArray();
            
            $data['sumber_grafik'] = json_encode($this->_getChartData(date('Y')));
        }

        return view('dashboard', $data);
    }

    public function exportLaporan()
    {
        $db = \Config\Database::connect();
        $range = $this->request->getGet('range') ?? 'bulanan';

        $pesananBuilder = $db->table('pesanan')
            ->where('status_pesanan !=', 'pending');

        $detailBuilder = $db->table('detail_pesanan')
            ->join('pesanan', 'pesanan.id = detail_pesanan.pesanan_id')
            ->where('pesanan.status_pesanan !=', 'pending');

        if ($range == 'harian') {
            $pesananBuilder->where('DATE(pesanan.created_at)', date('Y-m-d'));
            $detailBuilder->where('DATE(pesanan.created_at)', date('Y-m-d'));
            $judul = 'Laporan Harian';
        } elseif ($range == 'mingguan') {
            $tanggalAwal = date('Y-m-d', strtotime('-7 days'));
            $pesananBuilder->where('pesanan.created_at >=', $tanggalAwal);
            $detailBuilder->where('pesanan.created_at >=', $tanggalAwal);
            $judul = 'Laporan Mingguan';
        } else {
            $pesananBuilder->where('MONTH(pesanan.created_at)', date('m'));
            $pesananBuilder->where('YEAR(pesanan.created_at)', date('Y'));
            $detailBuilder->where('MONTH(pesanan.created_at)', date('m'));
            $detailBuilder->where('YEAR(pesanan.created_at)', date('Y'));
            $judul = 'Laporan Bulanan';
        }

        $omset = (clone $pesananBuilder)->selectSum('total_harga')->get()->getRowArray();
        $barang = (clone $detailBuilder)->selectSum('jumlah')->get()->getRowArray();
        $totalOmset = $omset['total_harga'] ?? 0;
        $totalBarang = $barang['jumlah'] ?? 0;

        $produkBuilder = $db->table('detail_pesanan')
            ->select('produk.nama_produk, SUM(detail_pesanan.jumlah) as total_terjual, SUM(detail_pesanan.jumlah * detail_pesanan.harga_saat_beli) as omzet')
            ->join('produk', 'produk.id = detail_pesanan.produk_id')
            ->join('pesanan', 'pesanan.id = detail_pesanan.pesanan_id')
            ->where('pesanan.status_pesanan !=', 'pending');

        if ($range == 'harian') {
            $produkBuilder->where('DATE(pesanan.created_at)', date('Y-m-d'));
        } elseif ($range == 'mingguan') {
            $produkBuilder->where('pesanan.created_at >=', date('Y-m-d', strtotime('-7 days')));
        } else {
            $produkBuilder->where('MONTH(pesanan.created_at)', date('m'));
            $produkBuilder->where('YEAR(pesanan.created_at)', date('Y'));
        }

        $detailProduk = $produkBuilder->groupBy('detail_pesanan.produk_id')->orderBy('total_terjual', 'DESC')->get()->getResultArray();

        // ─────────────────────────────────────────────────────
        // EXCEL SETUP
        // ─────────────────────────────────────────────────────
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan');

        // Helper closures
        $fill = fn($hex) => (new \PhpOffice\PhpSpreadsheet\Style\Fill())
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB($hex);

        $applyStyle = function($cells, array $opts) use ($sheet) {
            $style = $sheet->getStyle($cells);
            if (isset($opts['bold']) || isset($opts['size']) || isset($opts['color']) || isset($opts['italic'])) {
                $font = $style->getFont()->setName('Arial');
                if (isset($opts['bold']))   $font->setBold($opts['bold']);
                if (isset($opts['size']))   $font->setSize($opts['size']);
                if (isset($opts['color']))  $font->getColor()->setRGB($opts['color']);
                if (isset($opts['italic'])) $font->setItalic($opts['italic']);
            }
            if (isset($opts['bg'])) {
                $style->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB($opts['bg']);
            }
            if (isset($opts['align'])) {
                $style->getAlignment()->setHorizontal($opts['align'])->setVertical('center');
            }
            if (isset($opts['border'])) {
                $bc = $opts['border'];
                $side = (new \PhpOffice\PhpSpreadsheet\Style\Border())->setBorderStyle('thin')->getColor()->setRGB($bc);
                $style->getBorders()->getAllBorders()->setBorderStyle('thin')->getColor()->setRGB($bc);
            }
        };

        // Palette
        $NAVY   = '1F3864';
        $BLUE   = '2E75B6';
        $LBLUE  = 'D6E4F0';
        $WHITE  = 'FFFFFF';
        $RODD   = 'EBF3FB';
        $REVEN  = 'FFFFFF';

        // ─── Column widths ───────────────────────────────────
        $sheet->getColumnDimension('A')->setWidth(4);
        $sheet->getColumnDimension('B')->setWidth(34);
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getColumnDimension('D')->setWidth(24);
        $sheet->getColumnDimension('E')->setWidth(4);

        // ─── Row heights ─────────────────────────────────────
        foreach ([1=>8, 2=>46, 3=>8, 4=>24, 5=>26, 6=>22, 7=>8, 8=>28, 9=>26, 10=>8] as $r => $h) {
            $sheet->getRowDimension($r)->setRowHeight($h);
        }

        // ─── HEADER BANNER ───────────────────────────────────
        $sheet->mergeCells('B2:D2');
        $sheet->setCellValue('B2', '  📊  ' . strtoupper($judul));
        $applyStyle('B2:D2', ['bold'=>true, 'size'=>20, 'color'=>$WHITE, 'bg'=>$NAVY, 'align'=>'left']);

        // ─── SUMMARY CARDS (baris 4-6) ───────────────────────
        $periodeLabel = $range == 'harian' ? date('d/m/Y') : ($range == 'mingguan' ? date('d/m/Y', strtotime('-7 days')).' s/d '.date('d/m/Y') : date('F Y'));

        // Card Periode
        $sheet->setCellValue('B4', 'PERIODE');
        $sheet->setCellValue('B5', ucfirst($range));
        $sheet->setCellValue('B6', $periodeLabel);
        foreach (['B4','B5','B6'] as $c) {
            $applyStyle($c, ['bg'=>$LBLUE, 'align'=>'left']);
        }
        $applyStyle('B4', ['bold'=>true, 'size'=>8, 'color'=>'6B7280']);
        $applyStyle('B5', ['bold'=>true, 'size'=>14, 'color'=>$BLUE]);
        $applyStyle('B6', ['size'=>8, 'color'=>'6B7280']);
        $sheet->getStyle('B4:B6')->getBorders()->getAllBorders()->setBorderStyle('thin')->getColor()->setRGB('BDD7EE');

        // Card Total Barang
        $sheet->setCellValue('C4', 'TOTAL BARANG TERJUAL');
        $sheet->setCellValue('C5', $totalBarang);
        $sheet->setCellValue('C6', 'unit produk');
        foreach (['C4','C5','C6'] as $c) {
            $applyStyle($c, ['bg'=>$LBLUE, 'align'=>'center']);
        }
        $applyStyle('C4', ['bold'=>true, 'size'=>8, 'color'=>'6B7280']);
        $applyStyle('C5', ['bold'=>true, 'size'=>18, 'color'=>'16A34A']);
        $applyStyle('C6', ['size'=>8, 'color'=>'6B7280']);
        $sheet->getStyle('C4:C6')->getBorders()->getAllBorders()->setBorderStyle('thin')->getColor()->setRGB('BDD7EE');

        // Card Omset
        $sheet->setCellValue('D4', 'TOTAL OMSET');
        $sheet->setCellValue('D5', 'Rp ' . number_format($totalOmset, 0, ',', '.'));
        $sheet->setCellValue('D6', 'pendapatan kotor');
        foreach (['D4','D5','D6'] as $c) {
            $applyStyle($c, ['bg'=>$LBLUE, 'align'=>'center']);
        }
        $applyStyle('D4', ['bold'=>true, 'size'=>8, 'color'=>'6B7280']);
        $applyStyle('D5', ['bold'=>true, 'size'=>14, 'color'=>'DC2626']);
        $applyStyle('D6', ['size'=>8, 'color'=>'6B7280']);
        $sheet->getStyle('D4:D6')->getBorders()->getAllBorders()->setBorderStyle('thin')->getColor()->setRGB('BDD7EE');

        // ─── SECTION TITLE ───────────────────────────────────
        $sheet->mergeCells('B8:D8');
        $sheet->setCellValue('B8', '  DETAIL PRODUK TERJUAL');
        $applyStyle('B8:D8', ['bold'=>true, 'size'=>11, 'color'=>$WHITE, 'bg'=>$BLUE, 'align'=>'left']);

        // ─── TABLE HEADER ────────────────────────────────────
        $sheet->setCellValue('B9', '  Nama Produk');
        $sheet->setCellValue('C9', 'Jumlah Terjual');
        $sheet->setCellValue('D9', 'Omset (Rp)');
        $applyStyle('B9:D9', ['bold'=>true, 'size'=>10, 'color'=>$WHITE, 'bg'=>$NAVY, 'align'=>'center']);
        $sheet->getStyle('B9:D9')->getBorders()->getAllBorders()->setBorderStyle('thin')->getColor()->setRGB($WHITE);

        // ─── TABLE ROWS ──────────────────────────────────────
        $row = 11;
        foreach ($detailProduk as $i => $produk) {
            $bg = ($i % 2 === 0) ? $RODD : $REVEN;
            $sheet->getRowDimension($row)->setRowHeight(22);

            $sheet->setCellValue("B{$row}", '  ' . $produk['nama_produk']);
            $sheet->setCellValue("C{$row}", $produk['total_terjual']);
            $sheet->setCellValue("D{$row}", 'Rp ' . number_format($produk['omzet'], 0, ',', '.'));

            $applyStyle("B{$row}", ['size'=>10, 'bg'=>$bg, 'align'=>'left']);
            $applyStyle("C{$row}", ['size'=>10, 'bg'=>$bg, 'align'=>'center']);
            $applyStyle("D{$row}", ['size'=>10, 'bg'=>$bg, 'align'=>'right']);

            $sheet->getStyle("B{$row}:D{$row}")->getBorders()->getAllBorders()
                ->setBorderStyle('thin')->getColor()->setRGB('BDD7EE');
            $row++;
        }

        // ─── TOTAL ROW ───────────────────────────────────────
        $totalRow = $row + 1;
        $sheet->getRowDimension($totalRow)->setRowHeight(24);
        $sheet->setCellValue("B{$totalRow}", '  TOTAL');
        $sheet->setCellValue("C{$totalRow}", "=SUM(C11:C" . ($row - 1) . ")");
        $sheet->setCellValue("D{$totalRow}", 'Rp ' . number_format($totalOmset, 0, ',', '.'));
        $applyStyle("B{$totalRow}:D{$totalRow}", ['bold'=>true, 'size'=>10, 'color'=>$WHITE, 'bg'=>$NAVY, 'align'=>'center']);
        $applyStyle("B{$totalRow}", ['align'=>'left']);
        $applyStyle("D{$totalRow}", ['align'=>'right']);

        // ─── FOOTER ──────────────────────────────────────────
        $footerRow = $totalRow + 2;
        $sheet->mergeCells("B{$footerRow}:D{$footerRow}");
        $sheet->setCellValue("B{$footerRow}", 'Digenerate otomatis  •  ' . date('d/m/Y H:i'));
        $applyStyle("B{$footerRow}", ['size'=>8, 'color'=>'9CA3AF', 'italic'=>true, 'align'=>'right']);

        // ─── OUTPUT ──────────────────────────────────────────
        $tanggal  = date('d_m_Y');
        $fileName = str_replace(' ', '_', $judul) . '_' . $tanggal . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    // ==========================================
    // ENDPOINT API: FILTER CARD & CHART (AJAX)
    // ==========================================
    public function filterPenjualan()
    {
        $range = $this->request->getGet('range') ?? 'bulanan';
        $total = $this->_getPenjualanData($range);

        return $this->response->setJSON([
            'status' => 'success',
            'total_harga' => 'Rp ' . number_format($total, 0, ',', '.')
        ]);
    }

    public function filterChart()
    {
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $chartData = $this->_getChartData($tahun);

        return $this->response->setJSON([
            'status' => 'success',
            'data' => $chartData
        ]);
    }

    private function _getPenjualanData($range)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pesanan')->where('status_pesanan !=', 'pending');

        if ($range == 'harian') {
            $builder->where('DATE(created_at)', date('Y-m-d'));
        } elseif ($range == 'mingguan') {
            $builder->where('created_at >=', date('Y-m-d', strtotime('-7 days')));
        } elseif ($range == 'bulanan') {
            $builder->where('MONTH(created_at)', date('m'))->where('YEAR(created_at)', date('Y'));
        } elseif ($range == 'tahunan') {
            $builder->where('YEAR(created_at)', date('Y'));
        }

        $result = $builder->selectSum('total_harga')->get()->getRowArray();
        return $result['total_harga'] ?? 0;
    }

    private function _getChartData($tahun)
    {
        $db = \Config\Database::connect();
        $chartData = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $omzetBulan = $db->table('pesanan')
                ->where('status_pesanan !=', 'pending')
                ->where('YEAR(created_at)', $tahun)
                ->where('MONTH(created_at)', $bulan)
                ->selectSum('total_harga')
                ->get()
                ->getRowArray();
                
            $chartData[] = (int)($omzetBulan['total_harga'] ?? 0);
        }
        return $chartData;
    }

    // ==========================================
    // MANAGEMENT LOGISTIK & TRANSAKSI (Bisa diakses Admin & Superadmin)
    // ==========================================
    public function pelanggan() { return view('pelanggan'); }

    public function stok()
    {
        $produkModel = new ProdukModel();
        $kategoriModel = new KategoriModel();

        // 1. Ganti findAll() dengan paginate()
        // 'stok' di sini adalah nama grup pagination agar tidak bentrok dengan pagination lainnya
        $data['produk'] = $produkModel->select('produk.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left')
            ->orderBy('produk.id', 'DESC')
            ->paginate(10, 'stok'); 

        // 2. Ambil pager dari model
        $data['pager_stok'] = $produkModel->pager;
        
        $data['kategori'] = $kategoriModel->findAll();

        return view('stok', $data);
    }

    public function transaksi()
    {
        $db = \Config\Database::connect();
        
        // Mengambil data pesanan JOIN dengan tabel pembayaran
        $data['pesanan'] = $db->table('pesanan')
            ->select('pesanan.*, 
                      pembayaran.status_pembayaran, 
                      pembayaran.metode_pembayaran,
                      users.nama_lengkap as nama_akun')
            ->join('pembayaran', 'pembayaran.pesanan_id = pesanan.id', 'left')
            ->join('users', 'users.id = pesanan.user_id', 'left')
            ->orderBy('pesanan.id', 'DESC')
            ->get()
            ->getResultArray();
            
        return view('transaksi', $data);
    }

    public function updateStatus()
    {
        $pesananId        = $this->request->getPost('pesanan_id');
        $statusPesanan    = $this->request->getPost('status_pesanan');
        $statusPembayaran = $this->request->getPost('status_pembayaran');
        
        if ($pesananId) {
            $db = \Config\Database::connect();
            
            // Update status pesanan
            $db->table('pesanan')->where('id', $pesananId)->update(['status_pesanan' => $statusPesanan]);
            
            // Update status pembayaran
            $db->table('pembayaran')->where('pesanan_id', $pesananId)->update(['status_pembayaran' => $statusPembayaran]);
            
            return redirect()->to(base_url('admin/transaksi'))->with('success', 'Status transaksi berhasil diperbarui.');
        }
        return redirect()->to(base_url('admin/transaksi'))->with('error', 'Gagal update status.');
    }

    // ==========================================
    // OTORITAS SENSITIF (Hanya Bisa Diakses Super Admin)
    // ==========================================
    public function settings()
    {
        if (session()->get('role') !== 'super_admin') {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses khusus Super Admin ditolak!');
        }

        $db = \Config\Database::connect();
        $data['daftar_admin'] = $db->table('users')->whereIn('role', ['admin', 'super_admin'])->orderBy('id', 'DESC')->get()->getResultArray();
        $data['daftar_user'] = $db->table('users')->where('role', 'user')->orderBy('id', 'DESC')->get()->getResultArray();

        return view('settings', $data);
    }

    public function deleteUser($id)
    {
        if (session()->get('role') !== 'super_admin') return redirect()->to(base_url('dashboard'));

        $db = \Config\Database::connect();
        $db->table('users')->where('id', $id)->where('role', 'user')->delete();
        return redirect()->to(base_url('settings'))->with('success', 'Akun pelanggan berhasil dihapus secara permanen.');
    }

    public function addAdmin()
    {
        if (session()->get('role') !== 'super_admin') return redirect()->to(base_url('dashboard'));

        $db = \Config\Database::connect();
        $dataInsert = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email'        => $this->request->getPost('email'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'         => 'admin',
            'created_at'   => date('Y-m-d H:i:s')
        ];

        $db->table('users')->insert($dataInsert);
        return redirect()->to(base_url('settings'))->with('success', 'Admin staf baru berhasil didaftarkan!');
    }

    public function deleteAdmin($id)
    {
        if (session()->get('role') !== 'super_admin') return redirect()->to(base_url('dashboard'));

        $db = \Config\Database::connect();
        if ($id == session()->get('user_id')) {
            return redirect()->to(base_url('settings'))->with('error', 'Gagal, Anda sedang menggunakan akun ini!');
        }

        $db->table('users')->where('id', $id)->delete();
        return redirect()->to(base_url('settings'))->with('success', 'Akun admin berhasil dihapus.');
    }
}