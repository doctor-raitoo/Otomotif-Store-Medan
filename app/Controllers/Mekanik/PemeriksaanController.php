<?php

namespace App\Controllers\Mekanik;

use App\Controllers\BaseController;
use App\Services\PemeriksaanService;

class PemeriksaanController extends BaseController
{
    public function __construct(protected PemeriksaanService $service = new PemeriksaanService())
    {
    }

    public function store(int $workOrderId)
    {
        if (! $this->validate(['hasil_pemeriksaan' => 'required|min_length[5]'])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->service->catatPemeriksaan($workOrderId, current_karyawan_id(), $this->request->getPost(), current_user_id());
            return redirect()->to('/mekanik/work-order/' . $workOrderId)->with('success', 'Hasil pemeriksaan berhasil dicatat.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
