@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card main-content">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="card-title mb-0">
                        <i class="bi bi-info-circle"></i> Detail Kategori
                    </h2>
                    <div class="btn-group">
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-subtitle mb-2 text-muted">Kode Kategori</h6>
                                <h4 class="card-text">
                                    <span class="badge bg-primary" style="font-size: 1.2rem;">
                                        {{ $category->code }}
                                    </span>
                                </h4>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-subtitle mb-2 text-muted">Status</h6>
                                <h4 class="card-text">
                                    @if($category->status == 'active')
                                        <span class="badge bg-success" style="font-size: 1.2rem;">
                                            <i class="bi bi-check-circle"></i> Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-warning" style="font-size: 1.2rem;">
                                            <i class="bi bi-x-circle"></i> Non-Aktif
                                        </span>
                                    @endif
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-card-text"></i> Informasi Kategori
                        </h5>
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 30%">Nama Kategori</th>
                                <td>{{ $category->name }}</td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>{{ $category->description ?: 'Tidak ada deskripsi' }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Dibuat</th>
                                <td>{{ $category->created_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                            <tr>
                                <th>Terakhir Diperbarui</th>
                                <td>{{ $category->updated_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" 
                          onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Hapus Kategori
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection