<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Repositories\PergerakanStokRepository;
use App\Services\StokService;

class StokController extends BaseController
{
    public function __construct(
        protected StokService $stokService = new StokService(),
        protected PergerakanStokRepository $pergerakanRepo = new PergerakanStokRepository(),
    ) {
    }

    public function riwayat()
    {
        return view('kasir/stok_pergerakan', [
            'title'      => 'Riwayat Pergerakan Stok',
            'pageTitle'  => 'Riwayat Pergerakan Stok',
            'pageSubtitle'=> 'Audit seluruh perubahan stok masuk, keluar, pengambilan, dan pemakaian.',
            'activeMenu' => 'inventaris',
            'pergerakan' => $this->pergerakanRepo->getRecent(150),
        ]);
    }

    public function penyesuaian()
    {
        $rules = [
            'barang_id'        => 'required|is_natural_no_zero',
            'jenis_pergerakan' => 'required|in_list[STOK_AWAL,PENYESUAIAN_MASUK,PENYESUAIAN_KELUAR]',
            'jumlah'           => 'required|is_natural_no_zero',
            'alasan'           => 'required|min_length[3]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $this->stokService->catatPergerakanManual(
                (int) $this->request->getPost('barang_id'),
                (string) $this->request->getPost('jenis_pergerakan'),
                (int) $this->request->getPost('jumlah'),
                (string) $this->request->getPost('alasan'),
                current_user_id()
            );
            $db->transCommit();
            return redirect()->back()->with('success', 'Penyesuaian stok berhasil dicatat.');
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function verifikasiPengembalian(int $permintaanId)
    {
        try {
            $this->stokService->verifikasiPengembalianKasir($permintaanId, current_user_id());
            return redirect()->back()->with('success', 'Pengembalian suku cadang telah diverifikasi dan alokasi stok dilepaskan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
