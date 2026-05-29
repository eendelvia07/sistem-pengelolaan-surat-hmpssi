@extends('layouts.app')

@section('title', 'Arsip Surat')

@section('content')

<div class="container-fluid">

{{-- HEADER --}}
<div class="mb-4">

    <h1 class="fw-bold text-white">
        Arsip Surat
    </h1>

    <p class="text-light">
        Pusat arsip seluruh surat HMPSSI
    </p>

</div>


{{-- STATISTIK --}}
<div class="row mb-4">

    <div class="col-md-4 mb-3">

        <div class="card stat-card border-0">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="text-muted">
                            Total Arsip
                        </h6>

                        <h2 class="fw-bold text-white">
                            {{ $totalArsip }}
                        </h2>

                    </div>

                    <div class="stat-icon bg-warning">

                        <i class="fas fa-folder"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="col-md-4 mb-3">

        <div class="card stat-card border-0">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="text-muted">
                            Surat Masuk
                        </h6>

                        <h2 class="fw-bold text-white">
                            {{ $totalSuratMasuk }}
                        </h2>

                    </div>

                    <div class="stat-icon bg-info">

                        <i class="fas fa-envelope"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="col-md-4 mb-3">

        <div class="card stat-card border-0">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="text-muted">
                            Surat Keluar
                        </h6>

                        <h2 class="fw-bold text-white">
                            {{ $totalSuratKeluar }}
                        </h2>

                    </div>

                    <div class="stat-icon bg-success">

                        <i class="fas fa-paper-plane"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- TAB --}}
<div class="card border-0 shadow-sm custom-card">

    <div class="card-body">

        <ul class="nav nav-tabs custom-tabs mb-4"
            id="arsipTab"
            role="tablist">

            <li class="nav-item">

                <button class="nav-link active"
                        id="masuk-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#masuk"
                        type="button">

                    Surat Masuk

                </button>

            </li>

            <li class="nav-item">

                <button class="nav-link"
                        id="keluar-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#keluar"
                        type="button">

                    Surat Keluar

                </button>

            </li>

        </ul>


        <div class="tab-content">

            {{-- SURAT MASUK --}}
            <div class="tab-pane fade show active"
                 id="masuk">

                <div class="table-responsive">

                    <table class="table custom-table align-middle">

                        <thead>

                            <tr>

                                <th>No</th>
                                <th>Kategori</th>
                                <th>Nomor Surat</th>
                                <th>Pengirim</th>
                                <th>Tanggal</th>
                                <th>Perihal</th>
                                <th>Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                        @forelse($suratMasuk as $item)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>

                                    <span class="badge bg-warning">

                                        Surat Masuk

                                    </span>

                                </td>

                                <td>{{ $item->nomor_surat }}</td>

                                <td>{{ $item->pengirim }}</td>

                                <td>{{ $item->tanggal_surat }}</td>

                                <td>{{ $item->perihal }}</td>

                                <td>

                                    @if($item->file_surat)

                                        {{-- PREVIEW --}}
                                        @can('preview arsip')

                                        <a href="{{ route('arsip.preview', ['type' => 'masuk', 'id' => $item->id]) }}"
                                           target="_blank"
                                           class="btn btn-info btn-sm">

                                            <i class="fas fa-eye"></i>

                                        </a>

                                        @endcan


                                        {{-- DOWNLOAD --}}
                                        @can('download arsip')

                                        <a href="{{ route('arsip.download', ['type' => 'masuk', 'id' => $item->id]) }}"
                                           class="btn btn-success btn-sm">

                                            <i class="fas fa-download"></i>

                                        </a>

                                        @endcan

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center text-secondary py-5">

                                    Belum ada arsip surat masuk.

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- SURAT KELUAR --}}
            <div class="tab-pane fade"
                 id="keluar">

                <div class="table-responsive">

                    <table class="table custom-table align-middle">

                        <thead>

                            <tr>

                                <th>No</th>
                                <th>Kategori</th>
                                <th>Nomor Surat</th>
                                <th>Tujuan</th>
                                <th>Tanggal</th>
                                <th>Perihal</th>
                                <th>Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                        @forelse($suratKeluar as $item)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>

                                    <span class="badge bg-primary">

                                        Surat Keluar

                                    </span>

                                </td>

                                <td>{{ $item->nomor_surat }}</td>

                                <td>{{ $item->tujuan }}</td>

                                <td>{{ $item->tanggal_surat }}</td>

                                <td>{{ $item->perihal }}</td>

                                <td>

                                    @if($item->file_surat)

                                        {{-- PREVIEW --}}
                                        @can('preview arsip')

                                        <a href="{{ route('arsip.preview', ['type' => 'keluar', 'id' => $item->id]) }}"
                                           target="_blank"
                                           class="btn btn-info btn-sm">

                                            <i class="fas fa-eye"></i>

                                        </a>

                                        @endcan


                                        {{-- DOWNLOAD --}}
                                        @can('download arsip')

                                        <a href="{{ route('arsip.download', ['type' => 'keluar', 'id' => $item->id]) }}"
                                           class="btn btn-success btn-sm">

                                            <i class="fas fa-download"></i>

                                        </a>

                                        @endcan

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center text-secondary py-5">

                                    Belum ada arsip surat keluar.

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

</div>

<style>

    .custom-card,
    .stat-card{
        background: #2b3035;
        border-radius: 20px;
    }

    .stat-icon{
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        font-size: 24px;
    }

    .custom-tabs .nav-link{
        color: white;
        border: none;
        background: transparent;
    }

    .custom-tabs .nav-link.active{
        background: #ffc107;
        color: black;
        border-radius: 10px;
    }

    .custom-table{
        color: white;
    }

    .custom-table thead{
        background: #1f232a;
    }

    .custom-table thead th{
        color: #ffc107;
        border: 1px solid #495057;
        padding: 16px;
        white-space: nowrap;
    }

    .custom-table tbody td{
        border: 1px solid #495057 !important;
        padding: 16px;
        color: #ffffff !important;
        background: #343a40 !important;
        white-space: nowrap;
        vertical-align: middle;
    }

    .custom-table tbody tr{
        background: #343a40 !important;
    }

    .table{
        --bs-table-bg: transparent !important;
    }

    .custom-table tbody tr:hover{
        background: #3d444b;
    }

    @media(max-width:768px){

        .custom-table{
            min-width: 1000px;
        }
    
    }

</style>

@endsection