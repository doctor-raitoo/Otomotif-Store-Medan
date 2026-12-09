<?php

namespace App\Libraries;

use App\Models\BerkasModel;
use CodeIgniter\HTTP\Files\UploadedFile;

class UploadHandler
{
    public function upload(UploadedFile $file, string $subDir, string $jenisBerkas, ?int $penggunaId = null, array $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'pdf']): array
    {
        if (! $file->isValid() || $file->hasMoved()) {
            throw new \RuntimeException('Berkas tidak valid atau sudah dipindahkan.');
        }

        $ext = strtolower($file->getExtension());
        if (! in_array($ext, $allowedExt, true)) {
            throw new \InvalidArgumentException('Ekstensi berkas tidak diizinkan: ' . $ext);
        }

        if ($file->getSizeByUnit('mb') > 5) {
            throw new \InvalidArgumentException('Ukuran berkas maksimal 5 MB.');
        }

        $targetDir = WRITEPATH . 'uploads/' . trim($subDir, '/');
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $newName = $file->getRandomName();
        $size = $file->getSize();
        $origName = $file->getClientName();

        $file->move($targetDir, $newName);

        $relativePath = 'uploads/' . trim($subDir, '/') . '/' . $newName;
        $berkasModel = new BerkasModel();
        $berkasId = $berkasModel->insert([
            'nama_berkas'   => $origName,
            'lokasi_berkas' => $relativePath,
            'jenis_berkas'  => $jenisBerkas,
            'ukuran_berkas' => $size,
            'ekstensi'      => $ext,
            'diunggah_oleh' => $penggunaId,
        ]);

        return [
            'id'            => (int) $berkasId,
            'nama_berkas'   => $origName,
            'lokasi_berkas' => $relativePath,
        ];
    }
}
