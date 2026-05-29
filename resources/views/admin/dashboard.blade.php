@extends('layouts.app')

@section('title', 'Dashboard HMPSSI')

@section('content')

<div class="container-fluid">

{{-- WELCOME SECTION --}}
<div class="card border-0 shadow-sm mb-4"
     style="
        border-radius: 20px;
        background: linear-gradient(to right, #111111, #2b2b2b);
        color: white;
     ">

    <div class="card-body p-4">

        <div class="row align-items-center">

            <div class="col-lg-8 col-md-7 mb-4 mb-md-0">

                <h1 style="font-weight: 700;">

                    Selamat Datang,

                    <span style="color: #ffc107">

                        {{ auth()->user()->name }}

                    </span>

                </h1>

                <p class="mt-3 mb-2"
                   style="
                        font-size: 18px;
                        color: #d1d1d1;
                        line-height: 1.8;
                   ">

                    Sistem Pengelolaan Surat Masuk dan Surat Keluar
                    Himpunan Mahasiswa Program Studi Sistem Informasi.

                </p>

                <span class="badge bg-warning text-dark p-2 mt-2">

                    Role :
                    {{ auth()->user()->getRoleNames()->first() }}

                </span>

            </div>

            <div class="col-lg-4 col-md-5 text-center">

                <img src="{{ asset('logo/hmpssi.png') }}"
                     class="img-fluid"
                     style="max-width: 180px;">

            </div>

        </div>

    </div>

</div>


{{-- STATISTIK --}}
<div class="row">

    {{-- SURAT MASUK --}}
    @can('view surat masuk')

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow-sm h-100"
             style="border-radius: 18px;">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="text-muted mb-2">
                            Surat Masuk
                        </h6>

                        <h2 style="font-weight: bold;">
                            {{ \App\Models\SuratMasuk::count() }}
                        </h2>

                    </div>

                    <div style="
                        width: 60px;
                        height: 60px;
                        border-radius: 15px;
                        background: #fff3cd;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        font-size: 26px;
                        color:#ffc107;
                    ">

                        <i class="fas fa-envelope"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    @endcan


    {{-- SURAT KELUAR --}}
    @can('view surat keluar')

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow-sm h-100"
             style="border-radius: 18px;">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="text-muted mb-2">
                            Surat Keluar
                        </h6>

                        <h2 style="font-weight: bold;">
                            {{ \App\Models\SuratKeluar::count() }}
                        </h2>

                    </div>

                    <div style="
                        width: 60px;
                        height: 60px;
                        border-radius: 15px;
                        background: #e9ecef;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        font-size: 26px;
                        color:#343a40;
                    ">

                        <i class="fas fa-paper-plane"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    @endcan


    {{-- USER --}}
    @can('view users')

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow-sm h-100"
             style="border-radius: 18px;">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="text-muted mb-2">
                            Total User
                        </h6>

                        <h2 style="font-weight: bold;">
                            {{ \App\Models\User::count() }}
                        </h2>

                    </div>

                    <div style="
                        width: 60px;
                        height: 60px;
                        border-radius: 15px;
                        background: #d1e7dd;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        font-size: 26px;
                        color:#198754;
                    ">

                        <i class="fas fa-users"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    @endcan


    {{-- ARSIP --}}
    @can('view arsip')

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow-sm h-100"
             style="border-radius: 18px;">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="text-muted mb-2">
                            Arsip
                        </h6>

                        <h2 style="font-weight: bold;">
                            {{ \App\Models\SuratMasuk::count() + \App\Models\SuratKeluar::count() }}
                        </h2>

                    </div>

                    <div style="
                        width: 60px;
                        height: 60px;
                        border-radius: 15px;
                        background: #cff4fc;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        font-size: 26px;
                        color:#0dcaf0;
                    ">

                        <i class="fas fa-folder"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    @endcan

</div>


{{-- QUICK ACCESS --}}
<div class="card border-0 shadow-sm"
     style="border-radius: 20px;">

    <div class="card-body p-4">

        <h4 class="mb-4">
            Quick Access
        </h4>

        <div class="row">

            {{-- TAMBAH SURAT MASUK --}}
            @can('create surat masuk')

            <div class="col-lg-4 col-md-6 mb-3">

                <a href="{{ route('surat-masuk.create') }}"
                   class="btn btn-warning w-100 p-3"
                   style="
                        border-radius: 15px;
                        font-weight: bold;
                   ">

                    <i class="fas fa-plus-circle"></i>

                    Tambah Surat Masuk

                </a>

            </div>

            @endcan


            {{-- TAMBAH SURAT KELUAR --}}
            @can('create surat keluar')

            <div class="col-lg-4 col-md-6 mb-3">

                <a href="{{ route('surat-keluar.create') }}"
                   class="btn btn-dark w-100 p-3"
                   style="
                        border-radius: 15px;
                        font-weight: bold;
                   ">

                    <i class="fas fa-paper-plane"></i>

                    Tambah Surat Keluar

                </a>

            </div>

            @endcan


            {{-- USER --}}
            @can('view users')

            <div class="col-lg-4 col-md-12 mb-3">

                <a href="{{ route('users.index') }}"
                   class="btn btn-secondary w-100 p-3"
                   style="
                        border-radius: 15px;
                        font-weight: bold;
                   ">

                    <i class="fas fa-users"></i>

                    Kelola User

                </a>

            </div>

            @endcan

        </div>

    </div>

</div>

</div>

@endsection
