<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #4361ee;
            margin: 0;
        }
        .header p {
            color: #666;
            margin: 5px 0;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .table th {
            background-color: #4361ee;
            color: white;
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        .table td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        .table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-active {
            background-color: #4ade80;
            color: white;
        }
        .badge-inactive {
            background-color: #fbbf24;
            color: white;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            color: #666;
            font-size: 12px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .info-box {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISTEM INFORMASI KATEGORI BARANG</h1>
        <p>Data Ekspor PDF - {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Total Data: {{ $categories->count() }}</p>
    </div>
    
    <div class="info-box">
        <p><strong>Tanggal Ekspor:</strong> {{ now()->format('d F Y H:i:s') }}</p>
        <p><strong>Jumlah Data:</strong> {{ $categories->count() }} kategori</p>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Kategori</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $index => $category)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $category->code }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->description ?: '-' }}</td>
                    <td>
                        @if($category->status == 'active')
                            <span class="badge badge-active">AKTIF</span>
                        @else
                            <span class="badge badge-inactive">NON-AKTIF</span>
                        @endif
                    </td>
                    <td>{{ $category->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dokumen ini dihasilkan secara otomatis oleh Sistem Informasi Kategori Barang</p>
        <p>&copy; {{ date('Y') }} - Laravel 12 Application</p>
    </div>
</body>
</html>