<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Insiden</title>
    <style>
        body { 
            font-family: sans-serif; 
            font-size: 10px; /* Diperkecil sedikit agar muat tambahan kolom deskripsi */
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
            color: #000;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #666;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
            table-layout: fixed; /* Mencegah tabel melebar keluar kertas */
        }
        th, td { 
            border: 1px solid #999; 
            padding: 6px; 
            text-align: left; 
            vertical-align: top;
            word-wrap: break-word; /* Agar teks deskripsi yang panjang turun ke baris baru */
        }
        th { 
            background-color: #f2f2f2; 
            font-weight: bold;
            color: #000;
            text-align: center;
        }
        .text-center { 
            text-align: center; 
        }
        
        /* CSS KUSTOM UNTUK BADGE WARNA */
        .badge {
            padding: 4px 6px;
            border-radius: 4px;
            font-weight: bold;
            color: #ffffff;
            display: inline-block;
            text-align: center;
            font-size: 9px;
            width: 100%;
            box-sizing: border-box;
        }
        .bg-critical { background-color: #dc3545; } /* Merah */
        .bg-high     { background-color: #fd7e14; } /* Oranye */
        .bg-medium   { background-color: #ffc107; color: #000000; } /* Kuning (Teks Hitam) */
        .bg-low      { background-color: #198754; } /* Hijau */
        .bg-secondary{ background-color: #6c757d; } /* Abu-abu */
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Data Insiden (Incident Management)</h2>
        <p>Lembaga Teknologi dan Sistem Informasi (LTSI) STT Terpadu Nurul Fikri</p>
        <p>Waktu Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th width="3%">#</th>
                <th width="10%">No. Insiden</th>
                <th width="10%">Pelapor</th>
                <th width="22%">Deskripsi Masalah</th> <th width="10%">Kategori</th>
                <th width="10%">Subkategori</th>
                <th width="8%">Prioritas</th>
                <th width="7%">Status</th>
                <th width="10%">Waktu Laporan</th>
                <th width="10%">Waktu Ditutup</th>
            </tr>
        </thead>
        <tbody>
            @forelse($incidents as $index => $incident)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center"><b>{{ $incident->incident_number }}</b></td>
                <td>{{ $incident->raised_by ?? '-' }}</td>
                
                {{-- MENGAMBIL DATA DESKRIPSI DARI DATABASE --}}
                <td>
                    <b>{{ $incident->short_description ?: 'Tidak ada judul' }}</b><br>
                    <span style="color: #555;">{{ \Illuminate\Support\Str::limit($incident->description, 80) ?: '-' }}</span>
                </td>
                
                <td>{{ $incident->category }}</td>
                <td>{{ $incident->subcategory ?? '-' }}</td>
                
                {{-- LOGIKA PEMANGGILAN WARNA BADGE --}}
                <td class="text-center">
                    @php
                        $badgeClass = match($incident->priority) {
                            'Critical' => 'bg-critical',
                            'High'     => 'bg-high',
                            'Medium'   => 'bg-medium',
                            'Low'      => 'bg-low',
                            default    => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ $incident->priority }}</span>
                </td>
                
                <td class="text-center">{{ $incident->state === 'New' ? 'Open' : $incident->state }}</td>
                <td class="text-center">{{ $incident->created_at ? $incident->created_at->format('d/m/Y H:i') : '-' }}</td>
                <td class="text-center">{{ $incident->closed_at ? $incident->closed_at->format('d/m/Y H:i') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center" style="padding: 20px;">
                    Tidak ada data insiden yang sesuai dengan filter pencarian saat ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>