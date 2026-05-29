@extends('layouts.app')

@section('title', 'Edit Surat Masuk')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

        <div class="mb-3 mb-md-0">

            <h1 style="font-weight: 700;">
                Edit Surat Masuk
            </h1>

            <p class="text-muted mb-0">
                Form edit data surat masuk HMPSSI
            </p>

        </div>

        <a href="{{ route('surat-masuk.index') }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>
            Kembali

        </a>

    </div>


    {{-- CARD --}}
    <div class="card border-0 shadow-sm"
         style="border-radius: 20px;">

        <div class="card-body p-4">

            <form action="{{ route('surat-masuk.update', $suratMasuk->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- NOMOR SURAT --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nomor Surat
                        </label>

                        <input type="text"
                               name="nomor_surat"
                               class="form-control"
                               value="{{ $suratMasuk->nomor_surat }}"
                               required>

                    </div>


                    {{-- PENGIRIM --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Pengirim
                        </label>

                        <input type="text"
                               name="pengirim"
                               class="form-control"
                               value="{{ $suratMasuk->pengirim }}"
                               required>

                    </div>

                </div>


                <div class="row">

                    {{-- TANGGAL SURAT --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Tanggal Surat
                        </label>

                        <input type="date"
                               name="tanggal_surat"
                               class="form-control"
                               value="{{ $suratMasuk->tanggal_surat }}"
                               required>

                    </div>


                    {{-- TANGGAL DITERIMA --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Tanggal Diterima
                        </label>

                        <input type="date"
                               name="tanggal_diterima"
                               class="form-control"
                               value="{{ $suratMasuk->tanggal_diterima }}"
                               required>

                    </div>

                </div>


                {{-- PERIHAL --}}
                <div class="mb-3">

                    <label class="form-label">
                        Perihal
                    </label>

                    <textarea name="perihal"
                              rows="4"
                              class="form-control"
                              required>{{ $suratMasuk->perihal }}</textarea>

                </div>


                {{-- FILE LAMA --}}
                @if($suratMasuk->file_surat)

                    <div class="mb-3">

                        <label class="form-label">
                            File Saat Ini
                        </label>

                        <br>

                        <a href="{{ asset('uploads/surat_masuk/' . $suratMasuk->file_surat) }}"
                           target="_blank"
                           class="btn btn-info btn-sm">

                            <i class="fas fa-file-pdf"></i>
                            Lihat File

                        </a>

                    </div>

                @endif


                {{-- FILE BARU --}}
                <div class="mb-4">

                    <label class="form-label">
                        Upload File Baru (PDF)
                    </label>

                    <input type="file"
                           name="file_surat"
                           class="form-control"
                           accept=".pdf">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti file.
                    </small>

                </div>


                {{-- BUTTON --}}
                <button type="submit"
                        class="btn btn-warning">

                    <i class="fas fa-save"></i>
                    Update Surat

                </button>

            </form>

        </div>

    </div>

</div>

@endsection