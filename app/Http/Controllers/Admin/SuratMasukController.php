<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SuratMasuk;

class SuratMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suratMasuk = SuratMasuk::latest()->get();

        return view('admin.surat_masuk.index', compact('suratMasuk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.surat_masuk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([

            'nomor_surat'      => 'required',
            'pengirim'         => 'required',
            'tanggal_surat'    => 'required',
            'tanggal_diterima' => 'required',
            'perihal'          => 'required',
            'file_surat'       => 'nullable|mimes:pdf|max:2048',

        ]);

        $fileName = null;

        if ($request->hasFile('file_surat')) {

            $file = $request->file('file_surat');

            $fileName = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('uploads/surat_masuk'), $fileName);
        }

        SuratMasuk::create([

            'nomor_surat'      => $request->nomor_surat,
            'pengirim'         => $request->pengirim,
            'tanggal_surat'    => $request->tanggal_surat,
            'tanggal_diterima' => $request->tanggal_diterima,
            'perihal'          => $request->perihal,
            'file_surat'       => $fileName,

        ]);

        return redirect()
            ->route('surat-masuk.index')
            ->with('success', 'Data surat masuk berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $suratMasuk = SuratMasuk::findOrFail($id);

        return view('admin.surat_masuk.edit', compact('suratMasuk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([

            'nomor_surat'      => 'required',
            'pengirim'         => 'required',
            'tanggal_surat'    => 'required',
            'tanggal_diterima' => 'required',
            'perihal'          => 'required',
            'file_surat'       => 'nullable|mimes:pdf|max:2048',

        ]);

        $suratMasuk = SuratMasuk::findOrFail($id);

        $fileName = $suratMasuk->file_surat;

        if ($request->hasFile('file_surat')) {

            if ($suratMasuk->file_surat &&
                file_exists(public_path('uploads/surat_masuk/' . $suratMasuk->file_surat))) {

                unlink(public_path('uploads/surat_masuk/' . $suratMasuk->file_surat));
            }

            $file = $request->file('file_surat');

            $fileName = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('uploads/surat_masuk'), $fileName);
        }

        $suratMasuk->update([

            'nomor_surat'      => $request->nomor_surat,
            'pengirim'         => $request->pengirim,
            'tanggal_surat'    => $request->tanggal_surat,
            'tanggal_diterima' => $request->tanggal_diterima,
            'perihal'          => $request->perihal,
            'file_surat'       => $fileName,

        ]);

        return redirect()
            ->route('surat-masuk.index')
            ->with('success', 'Data surat masuk berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $suratMasuk = SuratMasuk::findOrFail($id);

        if ($suratMasuk->file_surat &&
            file_exists(public_path('uploads/surat_masuk/' . $suratMasuk->file_surat))) {

            unlink(public_path('uploads/surat_masuk/' . $suratMasuk->file_surat));
        }

        $suratMasuk->delete();

        return redirect()
            ->route('surat-masuk.index')
            ->with('success', 'Data surat masuk berhasil dihapus.');
    }
}