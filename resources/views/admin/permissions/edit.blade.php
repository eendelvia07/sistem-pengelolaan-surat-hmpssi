@extends('layouts.app')

@section('title', 'Edit Permission')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="fw-bold text-white">
                Edit Permission
            </h1>

            <p class="text-light mb-0">
                Form edit permission sistem HMPSSI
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

            <form action="{{ route('permissions.update', $permission->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-4">

                    <label class="form-label text-white">
                        Nama Permission
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ $permission->name }}"
                           class="form-control custom-input"
                           placeholder="Masukkan nama permission"
                           required>

                </div>

                <button type="submit"
                        class="btn btn-warning">

                    <i class="fas fa-save"></i>
                    Update Permission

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
    background: #343a40 !important;
    border: 1px solid #495057 !important;
    color: white !important;
}

.custom-input::placeholder{
    color: #adb5bd;
}

.custom-input:focus{
    background: #343a40 !important;
    color: white !important;
    border-color: #ffc107 !important;
    box-shadow: none !important;
}

</style>

@endsection