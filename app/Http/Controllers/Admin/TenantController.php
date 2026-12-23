<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UmkmMerchant;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $query = UmkmMerchant::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $tenants = $query->paginate(10)->withQueryString();

        return view('admin.tenants.index', compact('tenants'));
    }

    public function show(UmkmMerchant $tenant)
    {
        $tenant->load('user');

        return view('admin.tenants.show', compact('tenant'));
    }

    public function approve(UmkmMerchant $tenant)
    {
        $tenant->update([
            'status' => 'approved'
        ]);

        return redirect()
            ->route('admin.tenants.index')
            ->with('success', 'Tenant berhasil disetujui.');
    }

    public function reject(UmkmMerchant $tenant)
    {
        $tenant->update([
            'status' => 'rejected'
        ]);

        return redirect()
            ->route('admin.tenants.index')
            ->with('success', 'Pengajuan tenant berhasil ditolak.');
    }

    public function destroy(UmkmMerchant $tenant)
    {
        if ($tenant->status !== 'rejected') {
            return redirect()
                ->route('admin.tenants.index')
                ->with('error', 'Hanya pengajuan tenant yang sudah ditolak yang dapat dihapus.');
        }

        $tenant->delete();

        return redirect()
            ->route('admin.tenants.index')
            ->with('success', 'Pengajuan tenant berhasil dihapus dari daftar.');
    }
}
