<?php

namespace App\Http\Controllers;

use App\Models\OwnerRequest;
use App\Models\Kost;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        // Filter berdasarkan status dan pencarian
        $query = OwnerRequest::with('user');

        // Filter berdasarkan status jika ada
        if ($request->has('status') && $request->status != 'semua') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan pencarian (nama owner, email, atau nama kost)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($u) use ($search) {
                    $u->where('name', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%");
                })
                    ->orWhere('nama_kost', 'like', "%$search%");
            });
        }

        // Ambil data dengan urutan terbaru
        $requests = $query->latest()->get();

        // Statistik Dashboard
        $totalKost = Kost::count();
        $totalOwnerAktif = User::where('role', 'owner')->count();
        $totalPengajuan = OwnerRequest::count();
        $totalPending = OwnerRequest::where('status', 'pending')->count();
        $totalApproved = OwnerRequest::where('status', 'approved')->count();
        $totalRejected = OwnerRequest::where('status', 'rejected')->count();

        return view('pages.admin.dashboard', compact(
            'requests',
            'totalKost',
            'totalOwnerAktif',
            'totalPengajuan',
            'totalPending',
            'totalApproved',
            'totalRejected'
        ));
    }

    public function approvalOwner(Request $request)
    {
        // Filter berdasarkan status dan pencarian
        $query = OwnerRequest::with('user');

        // Filter berdasarkan status jika ada
        if ($request->has('status') && $request->status != 'semua') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan pencarian (nama owner, email, atau nama kost)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($u) use ($search) {
                    $u->where('name', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%");
                })
                    ->orWhere('nama_kost', 'like', "%$search%");
            });
        }

        // Ambil data dengan urutan terbaru
        $requests = $query->latest()->get();

        // Statistik Dashboard
        $totalKost = Kost::count();
        $totalOwnerAktif = User::where('role', 'owner')->count();
        $totalPengajuan = OwnerRequest::count();
        $totalPending = OwnerRequest::where('status', 'pending')->count();
        $totalApproved = OwnerRequest::where('status', 'approved')->count();
        $totalRejected = OwnerRequest::where('status', 'rejected')->count();

        return view('pages.admin.approvalOwner', compact(
            'requests',
            'totalKost',
            'totalOwnerAktif',
            'totalPengajuan',
            'totalPending',
            'totalApproved',
            'totalRejected'
        ));
    }


    public function dataKost(Request $request)
    {
        $query = Kost::with('user');

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kost', 'like', "%$search%")
                    ->orWhere('alamat', 'like', "%$search%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%$search%");
                    });
            });
        }

        // Filter Status
        if ($request->has('status') && $request->status != 'semua') {
            $query->where('status', $request->status);
        }

        // Filter Kota
        if ($request->has('city') && $request->city != 'semua') {
            $query->where('alamat', 'like', "%{$request->city}%");
        }

        $kosts = $query->paginate(10);

        return view('pages.admin.dataKost', compact('kosts'));
    }

    public function showKost($id)
    {
        $kost = Kost::with('user', 'fasilitas')->findOrFail($id);
        return view('pages.admin.detailKost', compact('kost'));
    }

    public function editKost($id)
    {
        $kost = Kost::findOrFail($id);
        return view('pages.owner.edit-kost', compact('kost'));
    }

    public function updateKost(Request $request, $id)
    {
        $kost = Kost::findOrFail($id);
        $kost->update($request->validated());
        return redirect()->route('admin.dataKost')->with('success', 'Kost berhasil diupdate');
    }

    public function deleteKost($id)
    {
        $kost = Kost::findOrFail($id);
        $kost->delete();
        return back()->with('success', 'Kost berhasil dihapus');
    }

    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && $request->role !== 'semua') {
            $query->where('role', $request->role);
        }

        if ($request->filled('status') && $request->status !== 'semua') {
            $status = $request->status;

            if ($status === 'active') {
                $query->whereNotNull('email_verified_at');
            } elseif ($status === 'pending') {
                $query->whereNull('email_verified_at');
            } elseif ($status === 'suspended') {
                $query->where('id', 0);
            }
        }

        $users = $query->latest()->paginate(10)->appends($request->only(['search', 'role', 'status']));

        $totalUsers = User::count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalOwner = User::where('role', 'owner')->count();
        $totalUser = User::where('role', 'user')->count();

        return view('pages.admin.users', compact(
            'users',
            'totalUsers',
            'totalAdmin',
            'totalOwner',
            'totalUser'
        ));
    }

    /**
     * Approve pengajuan owner request
     */
    public function approve($id)
    {
        // Ambil request owner
        $requestOwner = OwnerRequest::with('user')->findOrFail($id);

        // Update status request
        $requestOwner->status = 'approved';
        $requestOwner->save();

        // Update role user menjadi owner
        $user = $requestOwner->user;

        $user->role = 'owner';
        $user->save();

        return back()->with('success', 'Owner berhasil diapprove');
    }

    /**
     * Reject pengajuan owner request
     */
    public function reject($id)
    {
        $request = OwnerRequest::findOrFail($id);
        $request->update(['status' => 'rejected']);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Pengajuan berhasil di-reject!');
    }
}
