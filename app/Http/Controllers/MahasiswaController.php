<?php

namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index() {
    $mahasiswa = Mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function create(){
        return view('mahasiswa.create');
    }

    public function store(Request $request){
    $validatedData = $request->validate([
        'nama' => 'required|string|max:255',
        'nim' => 'required|string|max:20|unique:mahasiswa,nim',
        'jurusan' => 'required|string|max:100',
    ]);

    Mahasiswa::create($validatedData);

    return redirect()->route('mahasiswa.index')
        ->with('success', 'Data Mahasiswa berhasil ditambahkan');
    }

// Method edit() & update()
    public function edit(Mahasiswa $mahasiswa){
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa){
        $validated = $request->validate([
            'nim' => 'required|numeric|unique:mahasiswa,nim,' . $mahasiswa->id,
            'nama' => 'required|string|min:3|max:100',
            'jurusan' => 'required|string|max:100',
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.index')
                ->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

        // Method destroy()
    public function destroy(Mahasiswa $mahasiswa){
            // Menghapus record dari tabel database
            $mahasiswa->delete();

            return redirect()->route('mahasiswa.index')
                ->with('success', 'Data mahasiswa berhasil dihapus!');
    }

}
