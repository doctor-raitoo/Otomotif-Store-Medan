<?php

namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Repositories\KendaraanRepository;
use App\Repositories\ReservasiRepository;
use App\Repositories\SlotReservasiRepository;
use App\Services\ReservasiService;

class ReservasiController extends BaseController
{
    public function __construct(
        protected ReservasiRepository $reservasiRepo = new ReservasiRepository(),
        protected SlotReservasiRepository $slotRepo = new SlotReservasiRepository(),
        protected KendaraanRepository $kendaraanRepo = new KendaraanRepository(),
        protected ReservasiService $reservasiService = new ReservasiService(),
    ) {
    }

    public function index()
    {
        $pelangganId = current_pelanggan_id();
        $tanggal = (string) ($this->request->getGet('tanggal') ?: date('Y-m-d'));

        return view('pelanggan/reservasi', [
            'title'       => 'Reservasi Servis',
            'pageTitle'   => 'Reservasi Servis',
            'pageSubtitle'=> 'Pilih kendaraan, tanggal, dan slot waktu yang tersedia.',
            'activeMenu'  => 'reservasi',
            'kendaraan'   => $this->kendaraanRepo->getByPelanggan($pelangganId),
            'slots'       => $this->slotRepo->getAvailableByDate($tanggal),
            'tanggal'     => $tanggal,
            'reservasi'   => $this->reservasiRepo->getByPelanggan($pelangganId),
        ]);
    }

    public function availableSlots()
    {
        $tanggal = (string) ($this->request->getGet('tanggal') ?: date('Y-m-d'));
        return $this->response->setJSON($this->slotRepo->getAvailableByDate($tanggal));
    }

    public function store()
    {
        $rules = [
            'kendaraan_id'      => 'required|is_natural_no_zero',
            'slot_reservasi_id' => 'required|is_natural_no_zero',
            'keluhan'           => 'required|min_length[5]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->reservasiService->buatReservasi(current_pelanggan_id(), $this->request->getPost(), current_user_id());
            return redirect()->to('/pelanggan/reservasi')->with('success', 'Reservasi berhasil diajukan dan menunggu konfirmasi Kasir/Admin.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function reschedule(int $id)
    {
        $newSlotId = (int) $this->request->getPost('slot_reservasi_id');
        if ($newSlotId <= 0) {
            return redirect()->back()->with('error', 'Pilih slot pengganti terlebih dahulu.');
        }

        try {
            $this->reservasiService->rescheduleReservasi($id, current_pelanggan_id(), $newSlotId, current_user_id());
            return redirect()->to('/pelanggan/reservasi')->with('success', 'Jadwal reservasi berhasil diubah.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function cancel(int $id)
    {
        try {
            $this->reservasiService->batalkanReservasi($id, current_user_id(), current_pelanggan_id());
            return redirect()->to('/pelanggan/reservasi')->with('success', 'Reservasi berhasil dibatalkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
