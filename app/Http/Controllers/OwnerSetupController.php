<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use App\Models\User;
use App\Models\fasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerSetupController extends Controller
{
    /**
     * Halaman setup kost
     */
    public function create()
    {
        $ownerRequest = Auth::user()->ownerRequest;
        $fasilitas = fasilitas::orderedOptions();

        return view('pages.owner.setup', compact('ownerRequest', 'fasilitas'));
    }

    public function home()
    {
        $kosts = Auth::user()->kosts;

        return view('pages.owner.home', compact('kosts'));
    }


    public function fasilitas()
    {
        $fasilitas = fasilitas::orderedOptions();

        return view('pages.owner.setup', compact(
            'ownerRequest',
            'fasilitas'
        ));
    }

    /**
     * Simpan data kost pertama
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kost' => 'required',
            'alamat' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
            'total_kamar' => 'required|numeric',
            'kamar_terisi' => 'required|numeric',
            'jenis_kost' => 'required',
            'thumbnail' => 'required|image',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:fasilitas,id',
        ]);

        // upload gambar
        $thumbnail = $request->file('thumbnail')
            ->store('kost-thumbnail', 'public');

        // simpan kost
        $kost = Kost::create([
            'user_id' => Auth::id(),
            'nama_kost' => $request->nama_kost,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'total_kamar' => $request->total_kamar,
            'kamar_terisi' => $request->kamar_terisi,
            'jenis_kost' => $request->jenis_kost,
            'thumbnail' => $thumbnail,
        ]);

        // attach fasilitas jika ada
        if ($request->has('facilities')) {
            $kost->fasilitas()->attach($request->input('facilities'));
        }

        // setup selesai
        $user = User::findOrFail(Auth::id());
        $user->setup_completed = true;
        $user->save();

        return redirect('/owner/home')
            ->with('success', 'Setup kost berhasil diselesaikan.');
    }
}
