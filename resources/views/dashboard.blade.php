@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card main-content">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="card-title mb-0">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </h2>
                    <div class="d-flex align-items-center">
                        <span class="badge bg-primary me-2">Selamat Datang, {{ Auth::user()->name }}!</span>
                        <span class="badge bg-success">Role: {{ Auth::user()->role }}</span>
                    </div>
                </div>
                
                <!-- Welcome Message -->
                <div class="alert alert-info">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <strong>Selamat datang di Sistem Informasi Kategori Barang!</strong>
                    Sistem ini membantu Anda mengelola kategori barang dengan mudah dan efisien.
                </div>
                
                <div class="row mt-4">
                    <!-- Statistik Cards -->
                    <div class="col-md-4 mb-4">
                        <div class="stat-card total text-center">
                            <i class="bi bi-grid-3x3-gap" style="font-size: 2.5rem;"></i>
                            <h3 class="mt-3">{{ $totalCategories }}</h3>
                            <p class="mb-0">Total Kategori</p>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <div class="stat-card active text-center">
                            <i class="bi bi-check-circle" style="font-size: 2.5rem;"></i>
                            <h3 class="mt-3">{{ $activeCategories }}</h3>
                            <p class="mb-0">Kategori Aktif</p>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <div class="stat-card inactive text-center">
                            <i class="bi bi-x-circle" style="font-size: 2.5rem;"></i>
                            <h3 class="mt-3">{{ $inactiveCategories }}</h3>
                            <p class="mb-0">Kategori Non-Aktif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card main-content">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-clock-history"></i> Kategori Terbaru
                    </h5>
                    <a href="{{ route('categories.index') }}" class="btn btn-sm btn-primary">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestCategories as $category)
                                <tr>
                                    <td>
                                        <span class="badge bg-primary">{{ $category->code }}</span>
                                    </td>
                                    <td>{{ $category->name }}</td>
                                    <td>
                                        @if($category->status == 'active')
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-warning">Non-Aktif</span>
                                        @endif
                                    </td>
                                    <td>{{ $category->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('categories.show', $category) }}" 
                                           class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        <div class="text-muted py-3">
                                            <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                            <p class="mt-2">Belum ada data kategori</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card main-content">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-lightning-charge"></i> Quick Actions
                </h5>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('categories.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Kategori Baru
                    </a>
                    
                    <a href="{{ route('categories.index') }}" class="btn btn-success">
                        <i class="bi bi-list-check"></i> Kelola Kategori
                    </a>
                    
                    <a href="{{ route('categories.export.excel') }}" class="btn btn-warning">
                        <i class="bi bi-file-earmark-excel"></i> Export ke Excel
                    </a>
                    
                    <a href="{{ route('categories.export.pdf') }}" class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf"></i> Export ke PDF
                    </a>
                </div>
                
                <hr class="my-4">
                
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">
                            <i class="bi bi-info-circle"></i> Informasi Sistem
                        </h6>
                        <p class="card-text small">
                            <strong>Login sebagai:</strong> {{ Auth::user()->name }}<br>
                            <strong>Role:</strong> {{ ucfirst(Auth::user()->role) }}<br>
                            <strong>Email:</strong> {{ Auth::user()->email }}<br>
                            <strong>Login terakhir:</strong> {{ now()->format('d/m/Y H:i') }}
                        </p>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-graph-up"></i> Statistik Singkat
                        </h6>
                        <div class="row text-center">
                            <div class="col-6">
                                <h4>{{ $totalCategories }}</h4>
                                <small>Total</small>
                            </div>
                            <div class="col-6">
                                <h4>{{ $activeCategories }}</h4>
                                <small>Aktif</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card main-content">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="bi bi-bar-chart"></i> Ringkasan Aktivitas
                </h5>
                <div class="row">
                    <div class="col-md-3 text-center">
                        <div class="p-3 border rounded">
                            <i class="bi bi-plus-circle-dotted text-primary" style="font-size: 2rem;"></i>
                            <h4 class="mt-2">{{ $totalCategories }}</h4>
                            <p class="mb-0 text-muted">Total Kategori</p>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="p-3 border rounded">
                            <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                            <h4 class="mt-2">{{ $activeCategories }}</h4>
                            <p class="mb-0 text-muted">Aktif</p>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="p-3 border rounded">
                            <i class="bi bi-x-circle text-warning" style="font-size: 2rem;"></i>
                            <h4 class="mt-2">{{ $inactiveCategories }}</h4>
                            <p class="mb-0 text-muted">Non-Aktif</p>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="p-3 border rounded">
                            <i class="bi bi-clock-history text-info" style="font-size: 2rem;"></i>
                            <h4 class="mt-2">{{ $latestCategories->count() }}</h4>
                            <p class="mb-0 text-muted">Terbaru</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection