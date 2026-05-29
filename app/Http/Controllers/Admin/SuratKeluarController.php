<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SuratKeluar;

class SuratKeluarController extends Controller
{
    public function index()
    {
        $suratKeluar = SuratKeluar::latest()->get();

        return view('admin.surat_keluar.index', compact('suratKeluar'));
    }

    public function create()
    {
        return view('admin.surat_keluar.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'nomor_surat' => 'required',
            'tujuan' => 'required',
            'tanggal_surat' => 'required',
            'perihal' => 'required',
            'file_surat' => 'nullable|mimes:pdf|max:2048',

        ]);

        $fileName = null;

        if ($request->hasFile('file_surat')) {

            $file = $request->file('file_surat');

            $fileName = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('uploads/surat_keluar'), $fileName);
        }

        SuratKeluar::create([

            'nomor_surat' => $request->nomor_surat,
            'tujuan' => $request->tujuan,
            'tanggal_surat' => $request->tanggal_surat,
            'perihal' => $request->perihal,
            'file_surat' => $fileName,

        ]);

        return redirect()
            ->route('surat-keluar.index')
            ->with('success', 'Data surat keluar berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $suratKeluar = SuratKeluar::findOrFail($id);

        return view('admin.surat_keluar.edit', compact('suratKeluar'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([

            'nomor_surat' => 'required',
            'tujuan' => 'required',
            'tanggal_surat' => 'required',
            'perihal' => 'required',
            'file_surat' => 'nullable|mimes:pdf|max:2048',

        ]);

        $suratKeluar = SuratKeluar::findOrFail($id);

        $fileName = $suratKeluar->file_surat;

        if ($request->hasFile('file_surat')) {

            if ($suratKeluar->file_surat &&
                file_exists(public_path('uploads/surat_keluar/' . $suratKeluar->file_surat))) {

                unlink(public_path('uploads/surat_keluar/' . $suratKeluar->file_surat));
            }

            $file = $request->file('file_surat');

            $fileName = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('uploads/surat_keluar'), $fileName);
        }

        $suratKeluar->update([

            'nomor_surat' => $request->nomor_surat,
            'tujuan' => $request->tujuan,
            'tanggal_surat' => $request->tanggal_surat,
            'perihal' => $request->perihal,
            'file_surat' => $fileName,

        ]);

        return redirect()
            ->route('surat-keluar.index')
            ->with('success', 'Data surat keluar berhasil diupdate.');
    }

    public function destroy(string $id)
    {
        $suratKeluar = SuratKeluar::findOrFail($id);

        if ($suratKeluar->file_surat &&
            file_exists(public_path('uploads/surat_keluar/' . $suratKeluar->file_surat))) {

            unlink(public_path('uploads/surat_keluar/' . $suratKeluar->file_surat));
        }

        $suratKeluar->delete();

        return redirect()
            ->route('surat-keluar.index')
            ->with('success', 'Data surat keluar berhasil dihapus.');
    }
}