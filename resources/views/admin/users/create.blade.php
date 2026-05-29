@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

        <div>

            <h1 class="fw-bold text-white">
                Tambah User
            </h1>

            <p class="text-light mb-0">
                Form tambah user sistem HMPSSI
            </p>

        </div>

        <a href="{{ route('users.index') }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>
            Kembali

        </a>

    </div>


    {{-- CARD --}}
    <div class="card border-0 shadow-sm custom-card">

        <div class="card-body p-4">

            <form action="{{ route('users.store') }}"
                  method="POST">

                @csrf

                {{-- NAMA --}}
                <div class="mb-3">

                    <label class="form-label text-white">
                        Nama Lengkap
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control custom-input"
                           placeholder="Masukkan nama lengkap"
                           required>

                </div>


                {{-- EMAIL --}}
                <div class="mb-3">

                    <label class="form-label text-white">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control custom-input"
                           placeholder="Masukkan email"
                           required>

                </div>


                {{-- ROLE --}}
                <div class="mb-3">

                    <label class="form-label text-white">
                        Role
                    </label>

                    <select name="role"
                            class="form-control custom-input"
                            required>

                        <option value="">
                            -- Pilih Role --
                        </option>

                        @foreach($roles as $role)

                            <option value="{{ $role->name }}">

                                {{ $role->name }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- PASSWORD --}}
                <div class="mb-4">

                    <label class="form-label text-white">
                        Password
                    </label>

                    <div class="input-group">

                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control custom-input"
                               placeholder="Masukkan password"
                               required>

                        <button type="button"
                                class="btn btn-dark"
                                onclick="togglePassword()">

                            <i class="fas fa-eye" id="eyeIcon"></i>

                        </button>

                    </div>

                </div>


                {{-- BUTTON --}}
                <button type="submit"
                        class="btn btn-warning btn-custom">

                    <i class="fas fa-save"></i>
                    Simpan User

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

.custom-input:-webkit-autofill,
.custom-input:-webkit-autofill:hover,
.custom-input:-webkit-autofill:focus,
.custom-input:-webkit-autofill:active{
    -webkit-box-shadow: 0 0 0 1000px #343a40 inset !important;
    -webkit-text-fill-color: white !important;
    caret-color: white !important;
    border: 1px solid #495057 !important;
}

select.custom-input option{
    background: #343a40;
    color: white;
}

    .custom-input:focus{
        background: #343a40;
        color: white;
        border-color: #ffc107;
        box-shadow: none;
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


<script>

    function togglePassword(){

        const password = document.getElementById('password');

        const eyeIcon = document.getElementById('eyeIcon');

        if(password.type === 'password'){

            password.type = 'text';

            eyeIcon.classList.remove('fa-eye');

            eyeIcon.classList.add('fa-eye-slash');

        }else{

            password.type = 'password';

            eyeIcon.classList.remove('fa-eye-slash');

            eyeIcon.classList.add('fa-eye');

        }

    }

</script>

@endsection