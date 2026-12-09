<?php

namespace App\Repositories;

class SlotReservasiRepository
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function findByIdForUpdate(int $slotId): ?array
    {
        $row = $this->db->query('SELECT * FROM slot_reservasi WHERE id = ? FOR UPDATE', [$slotId])->getRowArray();
        return $row ?: null;
    }

    public function countActiveReservations(int $slotId): int
    {
        $row = $this->db->table('reservasi')
            ->selectCount('id', 'total')
            ->where('slot_reservasi_id', $slotId)
            ->whereIn('status', ['MENUNGGU_KONFIRMASI', 'DIKONFIRMASI'])
            ->get()
            ->getRowArray();

        return (int) ($row['total'] ?? 0);
    }

    public function getAvailableByDate(string $tanggal): array
    {
        return $this->db->query(
            "SELECT s.*,
                    COALESCE((SELECT COUNT(*) FROM reservasi r WHERE r.slot_reservasi_id = s.id AND r.status IN ('MENUNGGU_KONFIRMASI','DIKONFIRMASI')), 0) AS terisi
             FROM slot_reservasi s
             WHERE s.tanggal = ? AND s.status_aktif = 1
             ORDER BY s.waktu_mulai ASC",
            [$tanggal]
        )->getResultArray();
    }

    public function getAllWithUsage(?string $tanggal = null): array
    {
        $sql = "SELECT s.*,
                    COALESCE((SELECT COUNT(*) FROM reservasi r WHERE r.slot_reservasi_id = s.id AND r.status IN ('MENUNGGU_KONFIRMASI','DIKONFIRMASI')), 0) AS terisi
                FROM slot_reservasi s ";
        $params = [];
        if ($tanggal) {
            $sql .= "WHERE s.tanggal = ? ";
            $params[] = $tanggal;
        } else {
            $sql .= "WHERE s.tanggal >= CURDATE() ";
        }
        $sql .= "ORDER BY s.tanggal ASC, s.waktu_mulai ASC";

        return $this->db->query($sql, $params)->getResultArray();
    }
}
