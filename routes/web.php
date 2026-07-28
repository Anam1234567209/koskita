<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerRequestController;
use App\Http\Controllers\OwnerSetupController;
use App\Http\Controllers\KostController;
use App\Models\Kost;
use App\Models\fasilitas;
use Illuminate\Http\Request;

Route::get('/a', function () {
    return view('welcome');
});


// admin routes
Route::middleware('auth', 'admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/approval-owner', [AdminController::class, 'approvalOwner'])->name('admin.approvalOwner');

    // KOST ROUTES
    Route::get('/admin/data-kost', [AdminController::class, 'dataKost'])->name('admin.dataKost');
    Route::get('/admin/kost/{id}', [AdminController::class, 'showKost'])->name('admin.showKost');
    Route::get('/admin/kost/{id}/edit', [AdminController::class, 'editKost'])->name('admin.editKost');
    Route::put('/admin/kost/{id}', [AdminController::class, 'updateKost'])->name('admin.updateKost');
    Route::delete('/admin/kost/{id}', [AdminController::class, 'deleteKost'])->name('admin.deleteKost');

    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/admin/{id}/approve', [AdminController::class, 'approve'])->name('admin.approve');
    Route::post('/admin/{id}/reject', [AdminController::class, 'reject'])->name('admin.reject');
});

// Halaman publik (tidak perlu login)
Route::get('/', function (Request $request) {
    $recommendedKosts = Kost::with('fasilitas')
        ->where('status', 'aktif')
        ->orderByDesc('created_at')
        ->take(4)
        ->get();

    $facilities = fasilitas::orderBy('name')->get();

    return view('pages.public.home', compact('recommendedKosts', 'facilities'));
})->name('home');

Route::get('/cari-kost', function (Request $request) {
    $query = $request->query('query');
    $price = $request->query('price');
    $facility = $request->query('facility');
    $sort = $request->query('sort');

    $kosts = Kost::with('fasilitas')
        ->where('status', 'aktif');

    if ($query) {
        $kosts->where(function ($q) use ($query) {
            $q->where('nama_kost', 'like', "%{$query}%")
                ->orWhere('alamat', 'like', "%{$query}%");
        });
    }

    if ($price) {
        if ($price === '500000') {
            $kosts->where('harga', '<=', 500000);
        } elseif ($price === '1000000') {
            $kosts->where('harga', '<=', 1000000);
        } elseif ($price === '2000000') {
            $kosts->where('harga', '<=', 2000000);
        } elseif ($price === '3000000') {
            $kosts->where('harga', '<=', 3000000);
        }
    }

    if ($facility) {
        $kosts->whereHas('fasilitas', function ($q) use ($facility) {
            $q->where('name', $facility);
        });
    }

    if ($sort) {
        if ($sort === 'price_asc') {
            $kosts->orderBy('harga', 'asc');
        } elseif ($sort === 'price_desc') {
            $kosts->orderBy('harga', 'desc');
        } elseif ($sort === 'popular') {
            $kosts->orderByDesc('kamar_terisi');
        } else {
            $kosts->orderByDesc('created_at');
        }
    } else {
        $kosts->orderByDesc('created_at');
    }

    $kosts = $kosts->get();
    $facilities = fasilitas::orderBy('name')->get();

    return view('pages.public.cariKost', compact('kosts', 'facilities'));
})->name('cari-kost');

Route::get('/cara-kerja', function () {
    return view('pages.public.caraKerja');
})->name('cara-kerja');

Route::get('/tentang', function () {
    return view('pages.public.tentang');
})->name('tentang');

Route::get('/detail-kost', function () {
    return redirect()->route('cari-kost');
});

Route::get('/detail-kost/{kost}', function (Kost $kost) {
    $kost->load('fasilitas', 'user');

    return view('pages.public.detailKost', compact('kost'));
})->name('detail-kost');

Route::get('/favorit', function () {
    return view('pages.public.fav');
})->name('favorit');


//owner routes
Route::get('/owner/home', [OwnerSetupController::class, 'home'])
    ->name('owner.home');

// Halaman yang memerlukan autentikasi (user harus login)
Route::middleware('auth')->group(function () {

    // Form pendaftaran pemilik kost - hanya untuk user yang sudah login
    Route::get('/daftar-owner', [OwnerRequestController::class, 'create'])
        ->name('pages.auth.daftarOwner');

    Route::post('/daftar-owner', [OwnerRequestController::class, 'store'])
        ->name('owner.request.store');
});

// Halaman setup kost - hanya untuk owner yang sudah login dan belum menyelesaikan setup
Route::middleware(['auth'])->group(function () {

    Route::get('/owner/setup-kost', [OwnerSetupController::class, 'create'])
        ->name('owner.setup');

    Route::post('/owner/setup-kost', [OwnerSetupController::class, 'store'])
        ->name('owner.setup.store');
});

// Owner Kost Management Routes
Route::middleware(['auth'])->group(function () {
    // Tambah kost baru
    Route::get('/owner/tambah-kost', [KostController::class, 'createKost'])
        ->name('kost.create');
    Route::post('/owner/kost', [KostController::class, 'storeKost'])
        ->name('kost.store');

    Route::get('/owner/kelola-kost', [KostController::class, 'manageKost'])
        ->name('owner.manageKost');

    Route::get('/owner/kelola-kamar', [KostController::class, 'manageRoomsList'])
        ->name('owner.manageRooms');

    // Edit kost
    Route::get('/owner/{id}/edit-kost', [KostController::class, 'editKost'])
        ->name('kost.edit');
    Route::put('/owner/{id}/kost', [KostController::class, 'updateKost'])
        ->name('kost.update');

    // Detail kost
    Route::get('/owner/{id}/kost', [KostController::class, 'showKost'])
        ->name('kost.show');

    // Hapus kost
    Route::delete('/owner/{id}/kost', [KostController::class, 'destroyKost'])
        ->name('kost.destroy');

    // Kelola kamar
    Route::get('/owner/{id}/kost/kamar', [KostController::class, 'manageRooms'])
        ->name('kost.rooms');
    Route::put('/owner/{id}/kost/kamar', [KostController::class, 'updateRooms'])
        ->name('kost.rooms.update');
});

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
