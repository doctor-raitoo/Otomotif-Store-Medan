<?php

namespace App\Services;

use App\Models\PemeriksaanModel;
use App\Models\WorkOrderModel;
use App\Repositories\WorkOrderRepository;

class PemeriksaanService
{
    protected $db;

    public function __construct(
        protected PemeriksaanModel $model = new PemeriksaanModel(),
        protected WorkOrderModel $woModel = new WorkOrderModel(),
        protected WorkOrderRepository $woRepo = new WorkOrderRepository(),
        protected AuditService $auditService = new AuditService(),
    ) {
        $this->db = \Config\Database::connect();
    }

    public function catatPemeriksaan(int $workOrderId, int $mekanikKaryawanId, array $input, int $actorPenggunaId): int
    {
        if (! $this->woRepo->isMekanikAssigned($workOrderId, $mekanikKaryawanId)) {
            throw new \DomainException('Anda tidak ditugaskan pada Work Order ini.');
        }

        $this->db->transBegin();
        try {
            $wo = $this->woRepo->findByIdForUpdate($workOrderId);
            if (! $wo) {
                throw new \DomainException('Work Order tidak ditemukan.');
            }

            $id = (int) $this->model->insert([
                'work_order_id'       => $workOrderId,
                'mekanik_id'          => $mekanikKaryawanId,
                'tanggal_pemeriksaan' => date('Y-m-d H:i:s'),
                'hasil_pemeriksaan'   => trim($input['hasil_pemeriksaan']),
                'rekomendasi'         => trim($input['rekomendasi'] ?? ''),
                'catatan'             => trim($input['catatan'] ?? ''),
            ]);

            if ($wo['status'] === 'MENUNGGU_PEMERIKSAAN') {
                $this->woModel->update($workOrderId, ['status' => 'DALAM_PEMERIKSAAN']);
            }

            $this->auditService->log('CATAT_PEMERIKSAAN', 'pemeriksaan', $id, null, ['work_order_id' => $workOrderId], $actorPenggunaId);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan pemeriksaan.');
            }
            $this->db->transCommit();
            return $id;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}
