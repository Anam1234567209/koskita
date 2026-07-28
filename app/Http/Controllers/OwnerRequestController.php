<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\OwnerRequest;
use Illuminate\Support\Facades\Auth;

class OwnerRequestController extends Controller
{
    /**
     * Menampilkan form pendaftaran pemilik kost
     * 
     * @return View
     */
    public function create(): View
    {
        return view('pages.auth.daftarOwner');
    }

    /**
     * Menyimpan data pengajuan pemilik kost
     * 
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_kost' => 'required',
            'alamat' => 'required',
            'nomor_wa' => 'required',
            'foto_kost' => 'required|image',
        ]);

        $foto = $request->file('foto_kost')
            ->store('owner_requests', 'public');

        OwnerRequest::create([
            'user_id' => Auth::id(),
            'nama_kost' => $request->nama_kost,
            'alamat' => $request->alamat,
            'nomor_wa' => $request->nomor_wa,
            'foto_kost' => $foto,
            'status' => 'pending',
        ]);

        return redirect('/')
            ->with('success', 'Pengajuan berhasil dikirim.');
    }
}
