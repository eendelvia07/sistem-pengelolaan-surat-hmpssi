@extends('layouts.app')

@section('title', 'Surat Keluar')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

        <div class="mb-3 mb-md-0">

            <h1 class="fw-bold text-white">
                Surat Keluar
            </h1>

            <p class="text-light mb-0">
                Data surat keluar HMPSSI
            </p>

        </div>

        <a href="{{ route('surat-keluar.create') }}"
           class="btn btn-warning btn-custom">

            <i class="fas fa-plus-circle"></i>
            Tambah Surat

        </a>

    </div>


    {{-- TABLE CARD --}}
    <div class="card border-0 shadow-sm custom-card">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-dark custom-table align-middle">

                    <thead>

                        <tr>

                            <th>No</th>
                            <th>Nomor Surat</th>
                            <th>Tujuan</th>
                            <th>Tanggal Surat</th>
                            <th>Perihal</th>
                            <th>File</th>
                            <th class="text-center">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                    @forelse($suratKeluar as $item)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $item->nomor_surat }}
                            </td>

                            <td>
                                {{ $item->tujuan }}
                            </td>

                            <td>
                                {{ $item->tanggal_surat }}
                            </td>

                            <td>
                                {{ $item->perihal }}
                            </td>

                            <td>

                                @if($item->file_surat)

                                    <a href="{{ asset('uploads/surat_keluar/' . $item->file_surat) }}"
                                       target="_blank"
                                       class="btn btn-info btn-sm">

                                        <i class="fas fa-file-pdf"></i>

                                    </a>

                                @else

                                    <span class="text-secondary">
                                        Tidak ada file
                                    </span>

                                @endif

                            </td>

                            <td class="text-center">

                                {{-- BUTTON EDIT --}}
                                <a href="{{ route('surat-keluar.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">

                                    <i class="fas fa-edit"></i>

                                </a>

                                {{-- BUTTON HAPUS --}}
                                <form action="{{ route('surat-keluar.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="text-center py-5 text-secondary">

                                Belum ada data surat keluar.

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<style>

    .custom-card{
        background: #2b3035;
        border-radius: 20px;
        overflow: hidden;
    }

    .custom-table{
        margin-bottom: 0;
        color: white;
        border-color: #495057;
    }

    .custom-table thead{
        background: #1f232a;
    }

    .custom-table thead th{
        color: #ffc107;
        font-weight: 700;
        padding: 18px 16px;
        border: 1px solid #495057;
        white-space: nowrap;
    }

    .custom-table tbody tr{
        background: #343a40;
        transition: 0.3s;
    }

    .custom-table tbody tr:hover{
        background: #3d444b;
    }

    .custom-table tbody td{
        padding: 18px 16px;
        vertical-align: middle;
        border: 1px solid #495057;
        color: white;
        white-space: nowrap;
    }

    .btn-custom{
        border-radius: 10px;
        font-weight: 600;
        padding: 10px 18px;
    }

    .btn-sm{
        border-radius: 8px;
    }

    @media(max-width: 768px){

        .custom-table{
            min-width: 1000px;
        }

    }

</style>

@endsection