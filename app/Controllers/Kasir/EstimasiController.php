<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\LayananServisModel;
use App\Repositories\WorkOrderRepository;
use App\Services\EstimasiService;

class EstimasiController extends BaseController
{
    public function __construct(
        protected WorkOrderRepository $woRepo = new WorkOrderRepository(),
        protected EstimasiService $estimasiService = new EstimasiService(),
    ) {
    }

    public function form(int $workOrderId)
    {
        $wo = $this->woRepo->findDetail($workOrderId);
        if (! $wo) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $jenis = strtoupper((string) ($this->request->getGet('jenis') ?: 'AWAL'));

        return view('kasir/estimasi_form', [
            'title'      => 'Buat Estimasi Biaya',
            'pageTitle'  => 'Penyusunan Estimasi ' . $jenis,
            'pageSubtitle'=> $wo['kode_work_order'] . ' · ' . $wo['nama_pelanggan'],
            'activeMenu' => 'work_order',
            'wo'         => $wo,
            'jenis'      => $jenis,
            'layanan'    => (new LayananServisModel())->where('status_aktif', 1)->findAll(),
            'barang'     => (new BarangModel())->where('status_aktif', 1)->findAll(),
        ]);
    }

    public function store(int $workOrderId)
    {
        $jenis = (string) $this->request->getPost('jenis_estimasi');
        $jenisItems = (array) $this->request->getPost('jenis_item');
        $refIds = (array) $this->request->getPost('ref_id');
        $jumlahs = (array) $this->request->getPost('jumlah');

        $items = [];
        foreach ($jenisItems as $idx => $jItem) {
            if (! empty($refIds[$idx]) && (float) ($jumlahs[$idx] ?? 0) > 0) {
                $items[] = [
                    'jenis_item' => $jItem,
                    'ref_id'     => (int) $refIds[$idx],
                    'jumlah'     => (float) $jumlahs[$idx],
                ];
            }
        }

        try {
            $this->estimasiService->buatEstimasi($workOrderId, $jenis, $items, current_user_id());
            return redirect()->to('/kasir/work-order/' . $workOrderId)
                ->with('success', 'Estimasi biaya berhasil dikirim untuk persetujuan pelanggan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
