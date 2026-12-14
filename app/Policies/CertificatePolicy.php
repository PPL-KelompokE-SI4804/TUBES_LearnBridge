<?php

namespace App\Policies;

use App\Models\Certificate;
use App\Models\User;
use Illuminate\Auth\Access\Response;

// PBI 14 - Otorisasi akses berkas sertifikat.
class CertificatePolicy
{
    // Unduh PDF: hanya pemilik sertifikat atau admin, dan sertifikat belum dicabut.
    public function download(User $user, Certificate $certificate): Response
    {
        // ID dibandingkan sebagai integer karena driver database dapat mengembalikan string.
        if (! $user->isAdmin() && (int) $certificate->user_id !== (int) $user->id) {
            return Response::deny('Anda hanya dapat mengunduh sertifikat milik Anda.');
        }
        if ($certificate->isRevoked()) {
            return Response::deny('Sertifikat yang telah dicabut tidak dapat diunduh.');
        }
        return Response::allow();
    }
}
