@extends('layouts.app')

@section('content')
    <div class="container py-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Detail User</h3>
            <a href="{{ route('resuman.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-borderless mb-4">
                    <tbody>
                        <tr>
                            <th width="220">ID</th>
                            <td>{{ $user->id }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th>Role</th>
                            <td><span class="badge text-bg-secondary">{{ $user->role ?? '-' }}</span></td>
                        </tr>
                        <tr>
                            <th>Dibuat</th>
                            <td>{{ optional($user->created_at)->format('d-m-Y H:i') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Diperbarui</th>
                            <td>{{ optional($user->updated_at)->format('d-m-Y H:i') ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="d-flex gap-2">
                    <a href="{{ route('resuman.edit', $user->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('resuman.destroy', $user->id) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                    <a href="{{ route('resuman.index') }}" class="btn btn-outline-secondary">Daftar User</a>
                </div>
            </div>
        </div>
    </div>
@endsection
