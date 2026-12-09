<?php

namespace App\Controllers\Mekanik;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Repositories\EstimasiRepository;
use App\Repositories\PemeriksaanRepository;
use App\Repositories\WorkOrderRepository;
use App\Services\WorkOrderService;

class TugasController extends BaseController
{
    public function __construct(
        protected WorkOrderRepository $woRepo = new WorkOrderRepository(),
        protected PemeriksaanRepository $pemeriksaanRepo = new PemeriksaanRepository(),
        protected EstimasiRepository $estimasiRepo = new EstimasiRepository(),
        protected WorkOrderService $woService = new WorkOrderService(),
    ) {
    }

    public function index()
    {
        $karyawanId = current_karyawan_id();
        return view('mekanik/dashboard_wo', [
            'title'      => 'Work Order Saya',
            'pageTitle'  => 'Work Order Saya',
            'pageSubtitle'=> 'Pekerjaan servis yang ditugaskan kepada Anda.',
            'activeMenu' => 'work_order',
            'workOrders' => $this->woRepo->getAssignedToMekanik($karyawanId),
        ]);
    }

    public function detail(int $id)
    {
        $karyawanId = current_karyawan_id();
        $wo = $this->woRepo->findDetail($id);
        if (! $wo || ! $this->woRepo->isMekanikAssigned($id, $karyawanId)) {
            return redirect()->to('/mekanik/work-order')->with('error', 'Work Order tidak ditemukan atau tidak ditugaskan kepada Anda.');
        }

        $estimasiApproved = $this->estimasiRepo->hasApprovedInitialEstimate($id)
            && in_array($wo['status'], ['SIAP_DIKERJAKAN', 'DALAM_PENGERJAAN'], true);

        $db = \Config\Database::connect();
        $permintaan = $db->table('permintaan_barang')
            ->where('work_order_id', $id)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($permintaan as &$pb) {
            $pb['items'] = $db->table('detail_permintaan_barang dpb')
                ->select('dpb.*, b.kode_barang, b.nama_barang, b.stok_saat_ini, b.stok_dialokasikan')
                ->join('barang b', 'b.id = dpb.barang_id')
                ->where('dpb.permintaan_barang_id', (int) $pb['id'])
                ->get()
                ->getResultArray();
        }

        return view('mekanik/detail_wo', [
            'title'            => $wo['kode_work_order'],
            'pageTitle'        => $wo['kode_work_order'] . ' · ' . $wo['nomor_polisi'],
            'pageSubtitle'     => $wo['merek'] . ' ' . $wo['model'] . ' — Pelanggan: ' . $wo['nama_pelanggan'],
            'activeMenu'       => 'work_order',
            'wo'               => $wo,
            'estimasiApproved' => $estimasiApproved,
            'pemeriksaan'      => $this->pemeriksaanRepo->getPemeriksaanByWo($id),
            'tindakan'         => $this->pemeriksaanRepo->getTindakanByWo($id),
            'kerusakan'        => $this->pemeriksaanRepo->getKerusakanTambahanByWo($id),
            'riwayatKendaraan' => $this->woRepo->getRiwayatKendaraan((int) $wo['kendaraan_id'], $id),
            'permintaanBarang' => $permintaan,
            'barangList'       => (new BarangModel())->where('status_aktif', 1)->where('jenis_barang', 'SUKU_CADANG')->findAll(),
        ]);
    }

    public function tandaiSiapPeriksaAkhir(int $id)
    {
        try {
            $this->woService->tandaiSiapPeriksaAkhir($id, current_karyawan_id(), current_user_id());
            return redirect()->back()->with('success', 'Work Order ditandai siap pemeriksaan akhir oleh Kasir/Admin.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
