<?php

namespace App\Controllers\Mekanik;

use App\Controllers\BaseController;
use App\Services\WorkOrderService;

class TindakanController extends BaseController
{
    public function __construct(protected WorkOrderService $service = new WorkOrderService())
    {
    }

    public function store(int $workOrderId)
    {
        if (! $this->validate(['deskripsi_tindakan' => 'required|min_length[5]'])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->service->catatTindakanServis($workOrderId, current_karyawan_id(), $this->request->getPost(), current_user_id());
            return redirect()->to('/mekanik/work-order/' . $workOrderId)->with('success', 'Tindakan servis berhasil dicatat.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
