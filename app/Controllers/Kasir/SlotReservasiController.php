<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Models\SlotReservasiModel;
use App\Repositories\SlotReservasiRepository;
use App\Services\ReservasiService;

class SlotReservasiController extends BaseController
{
    public function __construct(
        protected SlotReservasiRepository $repo = new SlotReservasiRepository(),
        protected SlotReservasiModel $model = new SlotReservasiModel(),
        protected ReservasiService $service = new ReservasiService(),
    ) {
    }

    public function index()
    {
        $tanggal = $this->request->getGet('tanggal');
        return view('kasir/slot_reservasi', [
            'title'      => 'Slot Waktu Reservasi',
            'pageTitle'  => 'Manajemen Slot & Kapasitas Bengkel',
            'pageSubtitle'=> 'Atur jadwal dan kapasitas maksimal kendaraan per slot waktu (BR-07).',
            'activeMenu' => 'slot',
            'tanggal'    => $tanggal,
            'slots'      => $this->repo->getAllWithUsage($tanggal ?: null),
        ]);
    }

    public function store()
    {
        $rules = [
            'tanggal'       => 'required',
            'waktu_mulai'   => 'required',
            'waktu_selesai' => 'required',
            'kapasitas'     => 'required|is_natural_no_zero',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->model->insert([
                'tanggal'       => $this->request->getPost('tanggal'),
                'waktu_mulai'   => $this->request->getPost('waktu_mulai'),
                'waktu_selesai' => $this->request->getPost('waktu_selesai'),
                'kapasitas'     => (int) $this->request->getPost('kapasitas'),
                'status_aktif'  => 1,
            ]);
            return redirect()->to('/kasir/slot-reservasi')->with('success', 'Slot waktu baru berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Slot pada tanggal & jam tersebut sudah ada.');
        }
    }

    public function updateKapasitas(int $id)
    {
        $kapasitasBaru = (int) $this->request->getPost('kapasitas');
        try {
            $warning = $this->service->ubahKapasitasSlot($id, $kapasitasBaru, current_user_id());
            if ($warning) {
                return redirect()->back()->with('warning', $warning);
            }
            return redirect()->back()->with('success', 'Kapasitas slot berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
