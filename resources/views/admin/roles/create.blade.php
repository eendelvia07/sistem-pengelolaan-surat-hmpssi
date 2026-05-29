@extends('layouts.app')

@section('title', 'Tambah Role')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

        <div>

            <h1 class="fw-bold text-white">
                Tambah Role
            </h1>

            <p class="text-light mb-0">
                Form tambah role sistem HMPSSI
            </p>

        </div>

        <a href="{{ route('roles.index') }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>
            Kembali

        </a>

    </div>


    {{-- CARD --}}
    <div class="card border-0 shadow-sm custom-card">

        <div class="card-body p-4">

            <form action="{{ route('roles.store') }}"
                  method="POST">

                @csrf

                {{-- ROLE --}}
                <div class="mb-4">

                    <label class="form-label text-white">
                        Nama Role
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control custom-input"
                           placeholder="Contoh: Admin"
                           required>

                </div>


                {{-- BUTTON --}}
                <button type="submit"
                        class="btn btn-warning btn-custom">

                    <i class="fas fa-save"></i>
                    Simpan Role

                </button>

            </form>

        </div>

    </div>

</div>


<style>

    .custom-card{
        background: #2b3035;
        border-radius: 20px;
    }

    .custom-input{
        background: #343a40;
        border: 1px solid #495057;
        color: white;
        height: 50px;
    }

    .custom-input,
    .custom-input:focus,
    .custom-input:active{
        background: #343a40 !important;
        color: white !important;
        border: 1px solid #495057 !important;
        box-shadow: none !important;
    }

    .custom-input::placeholder{
        color: #adb5bd;
    }

    .btn-custom{
        border-radius: 10px;
        font-weight: 600;
        padding: 10px 18px;
    }

</style>

@endsection