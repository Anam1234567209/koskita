<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use App\Models\fasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class KostController extends Controller
{



    /**
     * Halaman untuk menambah kost baru (setelah setup pertama)
     */
    public function createKost()
    {
        $fasilitas = fasilitas::orderedOptions();
        return view('pages.owner.tambah-kost', compact('fasilitas'));
    }

    /**
     * Simpan kost baru
     */
    public function storeKost(Request $request)
    {
        $request->validate([
            'nama_kost' => 'required|string|max:255',
            'alamat' => 'required|string',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'total_kamar' => 'required|numeric|min:1',
            'kamar_terisi' => 'required|numeric|min:0',
            'jenis_kost' => 'required|in:putra,putri,campur',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:fasilitas,id',
        ]);

        // Upload gambar
        $thumbnail = $request->file('thumbnail')
            ->store('kost-thumbnail', 'public');

        // Buat kost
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

        // Attach fasilitas jika ada
        if ($request->has('facilities')) {
            $kost->fasilitas()->attach($request->input('facilities'));
        }

        return redirect('/owner/home')
            ->with('success', 'Kost baru berhasil ditambahkan!');
    }

    /**
     * Halaman untuk edit kost
     */

    use AuthorizesRequests;

    public function editKost($id)
    {
        $kost = Kost::findOrFail($id);
        $this->authorize('update', $kost);

        $fasilitas = fasilitas::orderedOptions();
        $selected_fasilitas = $kost->fasilitas->pluck('id')->toArray();

        return view('pages.owner.edit-kost', compact('kost', 'fasilitas', 'selected_fasilitas'));
    }

    /**
     * Update kost
     */
    public function updateKost(Request $request, $id)
    {
        $kost = Kost::findOrFail($id);
        $this->authorize('update', $kost);

        $request->validate([
            'nama_kost' => 'required|string|max:255',
            'alamat' => 'required|string',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'total_kamar' => 'required|numeric|min:1',
            'kamar_terisi' => 'required|numeric|min:0',
            'jenis_kost' => 'required|in:putra,putri,campur',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:fasilitas,id',
        ]);

        // Update data kost
        $kost->nama_kost = $request->nama_kost;
        $kost->alamat = $request->alamat;
        $kost->deskripsi = $request->deskripsi;
        $kost->harga = $request->harga;
        $kost->total_kamar = $request->total_kamar;
        $kost->kamar_terisi = $request->kamar_terisi;
        $kost->jenis_kost = $request->jenis_kost;

        // Update thumbnail jika ada
        if ($request->hasFile('thumbnail')) {
            // Hapus gambar lama
            if ($kost->thumbnail) {
                Storage::disk('public')->delete($kost->thumbnail);
            }
            $kost->thumbnail = $request->file('thumbnail')->store('kost-thumbnail', 'public');
        }

        $kost->save();

        // Update fasilitas
        if ($request->has('facilities')) {
            $kost->fasilitas()->sync($request->input('facilities'));
        } else {
            $kost->fasilitas()->detach();
        }

        return redirect('/owner/home')
            ->with('success', 'Data kost berhasil diperbarui!');
    }

    /**
     * Halaman daftar kost owner
     */
    public function manageKost()
    {
        $kosts = Auth::user()->kosts()->latest()->get();

        return view('pages.owner.home', compact('kosts'));
    }

    /**
     * Halaman daftar kamar owner
     */
    public function manageRoomsList()
    {
        $kosts = Auth::user()->kosts()->latest()->get();

        return view('pages.owner.kelola-kamar', compact('kosts'));
    }

    /**
     * Detail dan kelola kost
     */
    public function showKost($id)
    {
        $kost = Kost::findOrFail($id);
        $this->authorize('view', $kost);

        return view('pages.owner.detail-kost', compact('kost'));
    }

    /**
     * Hapus kost
     */
    public function destroyKost($id)
    {
        $kost = Kost::findOrFail($id);
        $this->authorize('delete', $kost);

        // Hapus gambar
        if ($kost->thumbnail) {
            Storage::disk('public')->delete($kost->thumbnail);
        }

        // Hapus relasi fasilitas
        $kost->fasilitas()->detach();

        $kost->delete();

        return redirect('/owner/home')
            ->with('success', 'Kost berhasil dihapus!');
    }

    /**
     * Halaman kelola kamar untuk satu kost
     */
    public function manageRooms($id)
    {
        $kost = Kost::findOrFail($id);
        $this->authorize('view', $kost);

        $kosts = Auth::user()->kosts()->latest()->get();

        return view('pages.owner.kelola-kamar', compact('kost', 'kosts'));
    }

    /**
     * Update jumlah kamar
     */
    public function updateRooms(Request $request, $id)
    {
        $kost = Kost::findOrFail($id);
        $this->authorize('update', $kost);

        $request->validate([
            'total_kamar' => 'required|numeric|min:1',
            'kamar_terisi' => 'required|numeric|min:0|lte:total_kamar',
        ]);

        $kost->total_kamar = $request->total_kamar;
        $kost->kamar_terisi = $request->kamar_terisi;
        $kost->save();

        return redirect('/owner/home')
            ->with('success', 'Data kamar berhasil diperbarui!');
    }
}
