<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Libraries\UploadHandler;
use App\Models\BarangModel;
use App\Models\GambarBarangModel;
use App\Models\KategoriBarangModel;
use App\Repositories\BarangRepository;
use App\Repositories\PermintaanBarangRepository;
use App\Services\StokService;

class InventarisController extends BaseController
{
    public function __construct(
        protected BarangRepository $barangRepo = new BarangRepository(),
        protected PermintaanBarangRepository $permintaanRepo = new PermintaanBarangRepository(),
        protected BarangModel $barangModel = new BarangModel(),
        protected StokService $stokService = new StokService(),
    ) {
    }

    public function index()
    {
        $jenis = (string) ($this->request->getGet('jenis') ?: 'SEMUA');
        return view('kasir/inventaris', [
            'title'          => 'Inventaris & Stok',
            'pageTitle'      => 'Manajemen Inventaris & Suku Cadang',
            'pageSubtitle'   => 'Kelola data barang, stok fisik vs dialokasikan, dan verifikasi pengembalian mekanik.',
            'activeMenu'     => 'inventaris',
            'jenis'          => $jenis,
            'barang'         => $this->barangRepo->getAllWithKategori($jenis),
            'kategori'       => (new KategoriBarangModel())->findAll(),
            'pengembalian'   => $this->permintaanRepo->getMenungguVerifikasiPengembalian(),
        ]);
    }

    public function store()
    {
        $rules = [
            'kategori_barang_id' => 'required|is_natural_no_zero',
            'kode_barang'        => 'required|max_length[30]',
            'nama_barang'        => 'required|max_length[150]',
            'jenis_barang'       => 'required|in_list[SUKU_CADANG,AKSESORIS]',
            'harga_beli'         => 'required|decimal',
            'harga_jual'         => 'required|decimal',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $stokAwal = (int) ($this->request->getPost('stok_awal') ?? 0);
            $barangId = (int) $this->barangModel->insert([
                'kategori_barang_id' => (int) $this->request->getPost('kategori_barang_id'),
                'kode_barang'        => strtoupper(trim((string) $this->request->getPost('kode_barang'))),
                'nama_barang'        => trim((string) $this->request->getPost('nama_barang')),
                'jenis_barang'       => $this->request->getPost('jenis_barang'),
                'merek'              => trim((string) $this->request->getPost('merek')),
                'deskripsi'          => trim((string) $this->request->getPost('deskripsi')),
                'harga_beli'         => (float) $this->request->getPost('harga_beli'),
                'harga_jual'         => (float) $this->request->getPost('harga_jual'),
                'stok_saat_ini'      => 0,
                'stok_dialokasikan'  => 0,
                'stok_minimum'       => (int) ($this->request->getPost('stok_minimum') ?? 5),
                'status_aktif'       => 1,
                'tampil_di_katalog'  => $this->request->getPost('tampil_di_katalog') ? 1 : 0,
            ]);

            if ($stokAwal > 0) {
                $this->stokService->catatPergerakanManual($barangId, 'STOK_AWAL', $stokAwal, 'Input barang baru', current_user_id());
            }

            $file = $this->request->getFile('gambar');
            if ($file && $file->isValid() && ! $file->hasMoved()) {
                $uploaded = (new UploadHandler())->upload($file, 'barang', 'GAMBAR_BARANG', current_user_id(), ['jpg', 'jpeg', 'png', 'webp']);
                (new GambarBarangModel())->insert([
                    'barang_id'       => $barangId,
                    'berkas_id'       => $uploaded['id'],
                    'gambar_utama'    => 1,
                    'urutan_tampilan' => 1,
                ]);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan barang.');
            }
            $db->transCommit();
            return redirect()->to('/kasir/inventaris')->with('success', 'Barang berhasil ditambahkan.');
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function update(int $id)
    {
        $barang = $this->barangModel->find($id);
        if (! $barang) {
            return redirect()->to('/kasir/inventaris')->with('error', 'Barang tidak ditemukan.');
        }

        $rules = [
            'kategori_barang_id' => 'required|is_natural_no_zero',
            'kode_barang'        => 'required|max_length[30]',
            'nama_barang'        => 'required|max_length[150]',
            'jenis_barang'       => 'required|in_list[SUKU_CADANG,AKSESORIS]',
            'harga_beli'         => 'required|decimal',
            'harga_jual'         => 'required|decimal',
            'stok_minimum'       => 'permit_empty|is_natural',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $kodeBarang = strtoupper(trim((string) $this->request->getPost('kode_barang')));
        $duplikat = $this->barangModel
            ->where('kode_barang', $kodeBarang)
            ->where('id !=', $id)
            ->first();
        if ($duplikat) {
            return redirect()->back()->withInput()->with('error', 'Kode barang "' . $kodeBarang . '" sudah digunakan oleh barang lain.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $this->barangModel->update($id, [
                'kategori_barang_id' => (int) $this->request->getPost('kategori_barang_id'),
                'kode_barang'        => $kodeBarang,
                'nama_barang'        => trim((string) $this->request->getPost('nama_barang')),
                'jenis_barang'       => $this->request->getPost('jenis_barang'),
                'merek'              => trim((string) $this->request->getPost('merek')),
                'deskripsi'          => trim((string) $this->request->getPost('deskripsi')),
                'harga_beli'         => (float) $this->request->getPost('harga_beli'),
                'harga_jual'         => (float) $this->request->getPost('harga_jual'),
                'stok_minimum'       => (int) ($this->request->getPost('stok_minimum') ?? 0),
                'status_aktif'       => $this->request->getPost('status_aktif') ? 1 : 0,
                'tampil_di_katalog'  => $this->request->getPost('tampil_di_katalog') ? 1 : 0,
            ]);

            $file = $this->request->getFile('gambar');
            if ($file && $file->isValid() && ! $file->hasMoved()) {
                $uploaded = (new UploadHandler())->upload($file, 'barang', 'GAMBAR_BARANG', current_user_id(), ['jpg', 'jpeg', 'png', 'webp']);
                $gambarModel = new GambarBarangModel();
                $gambarModel->where('barang_id', $id)->set(['gambar_utama' => 0])->update();
                $gambarModel->insert([
                    'barang_id'       => $id,
                    'berkas_id'       => $uploaded['id'],
                    'gambar_utama'    => 1,
                    'urutan_tampilan' => 1,
                ]);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal memperbarui data barang.');
            }
            $db->transCommit();
            return redirect()->to('/kasir/inventaris')->with('success', 'Data barang berhasil diperbarui.');
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}
