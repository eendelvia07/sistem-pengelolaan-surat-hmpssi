@extends('layouts.app')

@section('title', 'Tambah Permission')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="fw-bold text-white">
                Tambah Permission
            </h1>

            <p class="text-light mb-0">
                Form tambah permission sistem HMPSSI
            </p>

        </div>

        <a href="{{ route('permissions.index') }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>
            Kembali

        </a>

    </div>


    <div class="card border-0 shadow-sm custom-card">

        <div class="card-body p-4">

            <form action="{{ route('permissions.store') }}"
                  method="POST">

                @csrf

                <div class="mb-4">

                    <label class="form-label text-white">
                        Nama Permission
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control custom-input"
                           placeholder="Masukkan nama permission"
                           required>

                </div>

                <button type="submit"
                        class="btn btn-warning">

                    <i class="fas fa-save"></i>
                    Simpan Permission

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
}

.custom-input:focus{
    background: #343a40;
    color: white;
    border-color: #ffc107;
    box-shadow: none;
}

</style>

@endsection