<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantApprovalMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->umkmMerchant) {
            abort(403, 'Data tenant UMKM tidak ditemukan.');
        }

        if ($user->umkmMerchant->status === 'pending') {
            abort(403, 'Akun UMKM kamu masih menunggu persetujuan Admin Dinas Pariwisata.');
        }

        if ($user->umkmMerchant->status === 'rejected') {
            abort(403, 'Pendaftaran UMKM kamu ditolak. Silakan hubungi Admin Dinas Pariwisata.');
        }

        if ($user->umkmMerchant->status !== 'approved') {
            abort(403, 'Akun UMKM belum mendapatkan persetujuan.');
        }

        return $next($request);
    }
}
