<?php

namespace App\Services;

use App\Repositories\LogAktivitasRepository;

class AuditService
{
    public function __construct(protected LogAktivitasRepository $logRepo = new LogAktivitasRepository())
    {
    }

    public function log(
        string $jenisAktivitas,
        string $namaEntitas,
        ?int $idEntitas = null,
        ?array $sebelum = null,
        ?array $sesudah = null,
        ?int $penggunaId = null
    ): void {
        $request = service('request');
        $ip = method_exists($request, 'getIPAddress') ? $request->getIPAddress() : '127.0.0.1';
        $ua = method_exists($request, 'getUserAgent') ? (string) $request->getUserAgent() : 'CLI';

        $this->logRepo->create([
            'pengguna_id'         => $penggunaId ?? current_user_id(),
            'jenis_aktivitas'     => $jenisAktivitas,
            'nama_entitas'        => $namaEntitas,
            'id_entitas'          => $idEntitas,
            'data_sebelum'        => $sebelum !== null ? json_encode($sebelum, JSON_UNESCAPED_UNICODE) : null,
            'data_sesudah'        => $sesudah !== null ? json_encode($sesudah, JSON_UNESCAPED_UNICODE) : null,
            'alamat_ip'           => substr((string) $ip, 0, 45),
            'informasi_perangkat' => substr($ua, 0, 255),
        ]);
    }
}
