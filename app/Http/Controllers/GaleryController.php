<?php

namespace App\Http\Controllers;

use App\Models\Galery;
use App\Models\Foto;
use Illuminate\Http\Request;

class GaleryController extends Controller
{
    public function index()
    {
        $galeries = Galery::with('fotos')->get();
        return view('galery.index', compact('galeries'));
    }

    // Dashboard galeri
    public function dashboard()
    {
        $galeries = Galery::with('fotos')->get();
        return view('dashboard.gallery', compact('galeries'));
    }

    // Form create galeri
    public function create()
    {
        return view('galery.create'); // path Blade lo
    }

    public function edit($id)
    {
        $foto = Foto::findOrFail($id);
        return view('galery.edit', compact('foto'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'foto'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $foto = Foto::findOrFail($id);

        // Update caption
        $foto->judul = $request->input('judul');

        // Update foto jika ada
        if ($request->hasFile('foto')) {
            // hapus file lama
            if ($foto->file && file_exists(storage_path('public/' . $foto->file))) {
                unlink(storage_path('public/' . $foto->file));
            }
            $foto->file = $request->file('foto')->store('uploads', 'public');
        }

        $foto->save();

        return redirect()->route('dashboard.gallery')
            ->with('success', 'Foto dan caption berhasil diperbarui!');
    }



    // Simpan galeri + foto
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'foto'  => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Simpan galeri
        $galery = Galery::create([
            'judul' => $request->judul,
        ]);

        // Upload foto
        $path = $request->file('foto')->store('uploads', 'public');

        Foto::create([
            'galery_id' => $galery->id,
            'file'      => $path,
            'judul'     => $request->judul
        ]);

        // ⚡ Redirect ke dashboard setelah upload
        return redirect()->route('dashboard.gallery')
            ->with('success', 'Foto berhasil dibuat!');
    }

    // Hapus galeri + foto terkait
    public function destroy($id)
    {
        $galery = Galery::findOrFail($id);
        $galery->delete();

        // ⚡ Redirect ke dashboard setelah hapus
        return redirect()->route('dashboard.gallery')
            ->with('success', 'Foto berhasil dihapus!');
    }
}
