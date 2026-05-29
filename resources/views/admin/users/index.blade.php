@extends('layouts.app')

@section('title', 'Data User')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

        <div class="mb-3 mb-md-0">

            <h1 class="fw-bold text-white">
                Data User
            </h1>

            <p class="text-light mb-0">
                Manajemen data user sistem HMPSSI
            </p>

        </div>

        <a href="{{ route('users.create') }}"
           class="btn btn-warning btn-custom">

            <i class="fas fa-plus-circle"></i>
            Tambah User

        </a>

    </div>


    {{-- TABLE --}}
    <div class="card border-0 shadow-sm custom-card">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-dark custom-table align-middle">

                    <thead>

                        <tr>

                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                    @forelse($users as $item)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $item->name }}
                            </td>

                            <td>
                                {{ $item->email }}
                            </td>

                            <td>

                                <span class="badge bg-warning">

                                    {{ $item->getRoleNames()->first() }}

                                </span>

                            </td>

                            <td class="text-center">

                                {{-- EDIT --}}
                                <a href="{{ route('users.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">

                                    <i class="fas fa-edit"></i>

                                </a>

                                {{-- DELETE --}}
                                <form action="{{ route('users.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus user ini?')">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="text-center py-5 text-secondary">

                                Belum ada data user.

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
            min-width: 800px;
        }

    }
    

</style>

@endsection