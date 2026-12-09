<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Repositories\EstimasiRepository;
use App\Repositories\PemeriksaanRepository;
use App\Repositories\WorkOrderRepository;
use App\Services\WorkOrderService;

class WorkOrderController extends BaseController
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
        $status = (string) ($this->request->getGet('status') ?: 'SEMUA');
        $antreanId = $this->request->getGet('antrean_id');
        $db = \Config\Database::connect();

        $prefillAntrean = null;
        if ($antreanId) {
            $prefillAntrean = $db->table('antrean a')
                ->select('a.*, p.nama AS nama_pelanggan, k.nomor_polisi, k.merek, k.model, r.keluhan')
                ->join('pelanggan pl', 'pl.id = a.pelanggan_id')
                ->join('pengguna p', 'p.id = pl.pengguna_id')
                ->join('kendaraan k', 'k.id = a.kendaraan_id')
                ->join('reservasi r', 'r.id = a.reservasi_id', 'left')
                ->where('a.id', (int) $antreanId)
                ->get()
                ->getRowArray();
        }

        $kendaraan = $db->table('kendaraan k')
            ->select('k.*, p.nama AS nama_pelanggan')
            ->join('pelanggan pl', 'pl.id = k.pelanggan_id')
            ->join('pengguna p', 'p.id = pl.pengguna_id')
            ->orderBy('p.nama', 'ASC')
            ->get()
            ->getResultArray();

        $mekanik = $db->table('karyawan kr')
            ->select('kr.id, kr.kode_karyawan, kr.spesialisasi, p.nama')
            ->join('pengguna p', 'p.id = kr.pengguna_id')
            ->where('p.peran_id', 3)
            ->where('p.status_aktif', 1)
            ->get()
            ->getResultArray();

        return view('kasir/work_order', [
            'title'          => 'Work Order',
            'pageTitle'      => 'Manajemen Work Order',
            'pageSubtitle'   => 'Buat perintah kerja servis, tugaskan mekanik, dan pantau progres.',
            'activeMenu'     => 'work_order',
            'status'         => $status,
            'workOrders'     => $this->woRepo->getAllWithRelations($status),
            'prefillAntrean' => $prefillAntrean,
            'kendaraan'      => $kendaraan,
            'mekanik'        => $mekanik,
        ]);
    }

    public function store()
    {
        $post = $this->request->getPost();
        if (empty($post['pelanggan_id']) && ! empty($post['kendaraan_id'])) {
            $db = \Config\Database::connect();
            $k = $db->table('kendaraan')->where('id', (int) $post['kendaraan_id'])->get()->getRowArray();
            if ($k) {
                $post['pelanggan_id'] = $k['pelanggan_id'];
            }
        }

        try {
            $woId = $this->woService->buatWorkOrder($post, current_user_id());
            return redirect()->to('/kasir/work-order/' . $woId)->with('success', 'Work Order berhasil dibuat.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function detail(int $id)
    {
        $wo = $this->woRepo->findDetail($id);
        if (! $wo) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Work Order tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $mekanikAll = $db->table('karyawan kr')
            ->select('kr.id, kr.kode_karyawan, kr.spesialisasi, p.nama')
            ->join('pengguna p', 'p.id = kr.pengguna_id')
            ->where('p.peran_id', 3)
            ->where('p.status_aktif', 1)
            ->get()
            ->getResultArray();

        return view('kasir/work_order_detail', [
            'title'             => $wo['kode_work_order'],
            'pageTitle'         => 'Detail ' . $wo['kode_work_order'],
            'pageSubtitle'      => $wo['nama_pelanggan'] . ' · ' . $wo['nomor_polisi'] . ' (' . $wo['merek'] . ' ' . $wo['model'] . ')',
            'activeMenu'        => 'work_order',
            'wo'                => $wo,
            'mekanikDitugaskan' => $this->woRepo->getMekanikDitugaskan($id),
            'mekanikAll'        => $mekanikAll,
            'pemeriksaan'       => $this->pemeriksaanRepo->getPemeriksaanByWo($id),
            'tindakan'          => $this->pemeriksaanRepo->getTindakanByWo($id),
            'kerusakan'         => $this->pemeriksaanRepo->getKerusakanTambahanByWo($id),
            'estimasi'          => $this->estimasiRepo->getByWorkOrder($id),
        ]);
    }

    public function tugaskanMekanik(int $id)
    {
        $ids = (array) $this->request->getPost('mekanik_ids');
        if (empty($ids)) {
            return redirect()->back()->with('error', 'Pilih minimal satu mekanik.');
        }

        try {
            $this->woService->tugaskanMekanik($id, $ids, current_user_id());
            return redirect()->back()->with('success', 'Mekanik berhasil ditugaskan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function selesai(int $id)
    {
        try {
            $this->woService->selesaikanWorkOrder($id, current_user_id());
            return redirect()->back()->with('success', 'Work Order dinyatakan SELESAI. Anda dapat membuat transaksi pembayaran.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
