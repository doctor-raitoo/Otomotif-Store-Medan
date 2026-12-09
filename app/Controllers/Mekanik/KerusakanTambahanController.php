<?php

namespace App\Controllers\Mekanik;

use App\Controllers\BaseController;
use App\Services\WorkOrderService;

class KerusakanTambahanController extends BaseController
{
    public function __construct(protected WorkOrderService $service = new WorkOrderService())
    {
    }

    public function store(int $workOrderId)
    {
        $rules = [
            'deskripsi_kerusakan'   => 'required|min_length[5]',
            'rekomendasi_perbaikan' => 'required|min_length[5]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->service->laporkanKerusakanTambahan($workOrderId, current_karyawan_id(), $this->request->getPost(), current_user_id());
            return redirect()->to('/mekanik/work-order/' . $workOrderId)->with('success', 'Temuan kerusakan tambahan berhasil dikirim ke Kasir/Admin.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
