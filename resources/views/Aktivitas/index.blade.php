@extends('layouts.app')

@section('content')
<div class="container mt-5 mb-5 flex-grow-1">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-center flex-grow-1">My Activities</h2>
        @if(auth()->check() && auth()->user()->is_admin)
            <a href="{{ route('aktivitas.create') }}" class="btn btn-primary">+ Tambah Aktivitas</a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <table class="table table-striped table-hover border text-center align-middle">
        <thead class="table-primary">
            <tr>
                <th>Nama Aktivitas</th>
                <th>Deskripsi</th>
                <th>Tanggal</th>
                <th>Status</th>
                @if(auth()->check() && auth()->user()->is_admin)
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($aktivitas as $item)
                <tr>
                    <td>{{ $item->nama_aktivitas }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                    <td>
                        @if(strtolower($item->status) === 'selesai' || $item->status == 1)
                            <span class="badge bg-success">Selesai</span>
                        @else
                            <span class="badge bg-secondary">Belum Selesai</span>
                        @endif
                    </td>
                    @if(auth()->check() && auth()->user()->is_admin)
                        <td>
                            <a href="{{ route('aktivitas.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('aktivitas.destroy', $item->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus aktivitas ini?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->check() && auth()->user()->is_admin ? 5 : 4 }}" class="text-muted">
                        Belum ada aktivitas yang ditambahkan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection