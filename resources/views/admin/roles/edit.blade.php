@extends('layouts.app')

@section('title', 'Edit Role')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

        <div>

            <h1 class="fw-bold text-white">
                Edit Role
            </h1>

            <p class="text-light mb-0">
                Form edit role & permission HMPSSI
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

            <form action="{{ route('roles.update', $role->id) }}"
                  method="POST">

                @csrf
                @method('PUT')


                {{-- ROLE --}}
                <div class="mb-4">

                    <label class="form-label text-white">
                        Nama Role
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control custom-input"
                           value="{{ $role->name }}"
                           required>

                </div>


                {{-- PERMISSION --}}
                <div class="mb-4">

                    <label class="form-label text-white mb-3">
                        Permission Access
                    </label>

                    <div class="row">

                        @foreach($permissions as $permission)

                            <div class="col-md-4 mb-3">

                                <label class="permission-card">

                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="{{ $permission->name }}"
                                           class="permission-checkbox"

                                           {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>

                                    <div class="permission-content">

                                        <i class="fas fa-shield-alt"></i>

                                        <span>
                                            {{ $permission->name }}
                                        </span>

                                    </div>

                                </label>

                            </div>

                        @endforeach

                    </div>

                </div>


                {{-- BUTTON --}}
                <button type="submit"
                        class="btn btn-warning btn-custom">

                    <i class="fas fa-save"></i>
                    Update Role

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

.permission-card{
    width: 100%;
    cursor: pointer;
}

.permission-checkbox{
    display: none;
}

.permission-content{
    background: #343a40;
    border: 2px solid #495057;
    border-radius: 14px;
    padding: 16px;
    color: white;
    transition: 0.3s;
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 600;
}

.permission-content i{
    color: #ffc107;
}

.permission-checkbox:checked + .permission-content{
    border-color: #ffc107;
    background: rgba(255, 193, 7, 0.15);
}

.btn-custom{
    border-radius: 10px;
    font-weight: 600;
    padding: 10px 18px;
}

</style>

@endsection