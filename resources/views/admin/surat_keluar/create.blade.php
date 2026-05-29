@extends('layouts.app')

@section('title', 'Tambah Surat Keluar')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

        <div>

            <h1 style="font-weight: 700;">
                Tambah Surat Keluar
            </h1>

            <p class="text-muted mb-0">
                Form input surat keluar HMPSSI
            </p>

        </div>

        <a href="{{ route('surat-keluar.index') }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>
            Kembali

        </a>

    </div>

    <div class="card border-0 shadow-sm"
         style="border-radius: 20px;">

        <div class="card-body p-4">

            <form action="{{ route('surat-keluar.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Nomor Surat
                    </label>

                    <input type="text"
                           name="nomor_surat"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Tujuan
                    </label>

                    <input type="text"
                           name="tujuan"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Tanggal Surat
                    </label>

                    <input type="date"
                           name="tanggal_surat"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Perihal
                    </label>

                    <textarea name="perihal"
                              rows="4"
                              class="form-control"
                              required></textarea>

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Upload File PDF
                    </label>

                    <input type="file"
                           name="file_surat"
                           class="form-control"
                           accept=".pdf">

                </div>

                <button type="submit"
                        class="btn btn-warning">

                    <i class="fas fa-save"></i>
                    Simpan Surat

                </button>

            </form>

        </div>

    </div>

</div>

@endsection