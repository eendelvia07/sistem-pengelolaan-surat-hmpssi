@extends('layouts.app')

@section('title', 'Permission')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

        <div>

            <h1 class="fw-bold text-white">
                Data Permission
            </h1>

            <p class="text-light mb-0">
                Manajemen hak akses sistem HMPSSI
            </p>

        </div>

        <a href="{{ route('permissions.create') }}"
           class="btn btn-warning btn-custom">

            <i class="fas fa-plus-circle"></i>
            Tambah Permission

        </a>

    </div>


    {{-- CARD --}}
    <div class="card border-0 shadow-sm custom-card">

        <div class="card-body">

            @if($permissions->count())

                <div class="row">

                    @foreach($permissions as $item)

                        <div class="col-md-4 mb-4">

                            <div class="permission-box">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        <div class="permission-icon">

                                            <i class="fas fa-shield-alt"></i>

                                        </div>

                                    </div>

                                    <div class="dropdown">

                                        <button class="btn btn-sm btn-dark"
                                                data-bs-toggle="dropdown">

                                            <i class="fas fa-ellipsis-v"></i>

                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-dark">

                                            <li>

                                                <a href="{{ route('permissions.edit', $item->id) }}"
                                                   class="dropdown-item">

                                                    <i class="fas fa-edit me-2"></i>
                                                    Edit

                                                </a>

                                            </li>

                                            <li>

                                                <form action="{{ route('permissions.destroy', $item->id) }}"
                                                      method="POST">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="dropdown-item text-danger"
                                                            onclick="return confirm('Yakin ingin menghapus permission ini?')">

                                                        <i class="fas fa-trash me-2"></i>
                                                        Hapus

                                                    </button>

                                                </form>

                                            </li>

                                        </ul>

                                    </div>

                                </div>


                                <div class="mt-4">

                                    <h5 class="permission-title">

                                        {{ $item->name }}

                                    </h5>

                                    <span class="badge bg-warning text-dark mt-2">

                                        Permission Access

                                    </span>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="text-center py-5">

                    <i class="fas fa-lock fa-3x text-secondary mb-3"></i>

                    <h5 class="text-secondary">
                        Belum ada permission
                    </h5>

                </div>

            @endif

        </div>

    </div>

</div>


<style>

.custom-card{
    background: #2b3035;
    border-radius: 20px;
}

.btn-custom{
    border-radius: 10px;
    font-weight: 600;
    padding: 10px 18px;
}

.permission-box{
    background: #343a40;
    border: 1px solid #495057;
    border-radius: 18px;
    padding: 22px;
    transition: 0.3s;
    height: 100%;
}

.permission-box:hover{
    transform: translateY(-3px);
    border-color: #ffc107;
}

.permission-icon{
    width: 55px;
    height: 55px;
    border-radius: 14px;
    background: #ffc107;
    display: flex;
    align-items: center;
    justify-content: center;
    color: black;
    font-size: 22px;
}

.permission-title{
    color: white;
    font-weight: 700;
    margin-bottom: 0;
    word-break: break-word;
}

.dropdown-menu{
    border-radius: 12px;
}

</style>

@endsection