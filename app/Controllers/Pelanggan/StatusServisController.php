<?php

namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Repositories\EstimasiRepository;
use App\Repositories\WorkOrderRepository;
use App\Services\EstimasiService;

class StatusServisController extends BaseController
{
    public function __construct(
        protected WorkOrderRepository $woRepo = new WorkOrderRepository(),
        protected EstimasiRepository $estimasiRepo = new EstimasiRepository(),
        protected EstimasiService $estimasiService = new EstimasiService(),
    ) {
    }

    public function index()
    {
        $pelangganId = current_pelanggan_id();
        $workOrders = $this->woRepo->getByPelanggan($pelangganId);

        foreach ($workOrders as &$wo) {
            $wo['estimasi'] = $this->estimasiRepo->getByWorkOrder((int) $wo['id']);
        }

        return view('pelanggan/status_servis', [
            'title'       => 'Status Servis',
            'pageTitle'   => 'Status Pengerjaan & Persetujuan Estimasi',
            'pageSubtitle'=> 'Pantau progres kendaraan dan berikan persetujuan estimasi biaya secara digital.',
            'activeMenu'  => 'status',
            'workOrders'  => $workOrders,
        ]);
    }

    public function keputusanEstimasi(int $estimasiId)
    {
        $keputusan = (string) $this->request->getPost('keputusan');
        $catatan = (string) $this->request->getPost('catatan');

        try {
            $this->estimasiService->prosesPersetujuanPelanggan($estimasiId, current_pelanggan_id(), $keputusan, $catatan, current_user_id());
            return redirect()->to('/pelanggan/status-servis')->with('success', 'Keputusan estimasi (' . $keputusan . ') berhasil disimpan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
