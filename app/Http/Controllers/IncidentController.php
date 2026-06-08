<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\KnownError;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // <-- Tambahan untuk Export PDF

class IncidentController extends Controller
{
    // --- 1. MENAMPILKAN DAFTAR INCIDENT ---
    public function index(Request $request)
    {
        // Gunakan fungsi pembantu untuk mendapatkan kueri yang sudah disaring
        $query = $this->buildFilteredQuery($request);

        // Lakukan paginasi untuk tampilan web
        $incidents = $query->latest()->paginate(10);
        
        return view('incidents.index', compact('incidents'));
    }

    // --- 2. EXPORT PDF INCIDENT ---
    public function exportPdf(Request $request)
    {
        // Gunakan fungsi pembantu yang sama dengan fungsi index
        $query = $this->buildFilteredQuery($request);

        // Ambil semua data (tanpa pagination) untuk dicetak ke PDF
        $incidents = $query->latest()->get();

        // Render PDF menggunakan library DomPDF
        $pdf = Pdf::loadView('incidents.pdf', compact('incidents'))
                  ->setPaper('a4', 'landscape');

        // Unduh file PDF
        return $pdf->download('Data_Insiden_LTSI_'.date('Ymd_His').'.pdf');
    }

    // ===============================================================
    // FUNGSI PEMBANTU (HELPER) PRIVATE
    // ===============================================================
    /**
     * Membangun kueri Insiden dasar yang sudah disaring berdasarkan input Request.
     * Fungsi ini digunakan bersama oleh index() dan exportPdf().
     */
    private function buildFilteredQuery(Request $request)
    {
        $query = Incident::query();

        // Filter berdasarkan kolom status/kategori/prioritas
        if ($request->filled('state')) {
            $query->where('state', $request->state);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Logika Pencarian (Search)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('incident_number', 'LIKE', "%{$search}%")
                  ->orWhere('raised_by', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%")
                  ->orWhere('subcategory', 'LIKE', "%{$search}%")
                  ->orWhere('short_description', 'LIKE', "%{$search}%");
            });
        }

        return $query;
    }

    // ===============================================================
    // CRUD DAN OPERASIONAL
    // ===============================================================

    // --- 3. MENAMPILKAN FORM TAMBAH INCIDENT ---
    public function create()
    {
        return view('incidents.create');
    }

    // --- 4. MENYIMPAN INCIDENT BARU & AUTO-KEDB ---
    public function store(Request $request)
    {
        $data = $request->validate([
            'raised_by' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'incident_date' => 'nullable|date',
            'incident_time' => 'nullable',
            'category' => 'required|string',
            'subcategory' => 'nullable|string',
            'manual_subcategory' => 'nullable|string|max:255',
            'priority' => 'required|in:Low,Medium,High,Critical',
            'state' => 'required|in:New,In Progress,Resolved,Closed',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:255',
        ]);

        // Tentukan subcategory final (jika pilih 'Other')
        $finalSubcategory = 
            ($request->category === 'Other' || $request->subcategory === 'Other') 
            ? $request->manual_subcategory 
            : $request->subcategory;

        // Cari Known Error Database (KEDB)
        $knownError = $this->matchKnownError($request->category, $finalSubcategory, $request->short_description ?? '');

        $description = $request->description ?? '';
        $knownErrorId = null;

        // Jika KEDB ketemu, gabungkan workaround-nya
        if ($knownError) {
            $knownErrorId = $knownError->id;
            $description = $this->mergeWorkaround($description, $knownError->workaround);
        }

        // Simpan data
        Incident::create([
            'incident_number' => Incident::generateIncidentNumber(),
            'raised_by' => $request->raised_by,
            'received_by' => auth()->user()->email ?? 'system',
            'location' => $request->location,
            'is_major' => $request->boolean('is_major'),
            'incident_date' => $request->incident_date,
            'incident_time' => $request->incident_time,
            'short_description' => $request->short_description,
            'description' => $description,
            'category' => $request->category,
            'subcategory' => $finalSubcategory,
            'priority' => $request->priority,
            'state' => $request->state,
            'known_error_id' => $knownErrorId,
        ]);

        // Kembalikan redirect ke halaman index
        return redirect()
            ->route('incidents.index')
            ->with('success', 'Incident successfully created. KEDB auto-checked!');
    }

    // --- 5. MENAMPILKAN FORM EDIT INCIDENT ---
    public function edit(Incident $incident)
    {
        return view('incidents.edit', compact('incident'));
    }

    // --- 6. MENGUPDATE INCIDENT & GENERATE KEDB BARU ---
    public function update(Request $request, Incident $incident)
    {
        // ===============================================================
        // TAMBAHAN: VALIDASI BACKEND UNTUK PENGUNCIAN TIKET
        // ===============================================================
        // Pastikan tiket yang di database BELUM Closed sebelum di-update.
        // Jika sudah Closed, tolak request modifikasi (Integritas Data).
        if ($incident->isClosed()) {
            return redirect()
                ->route('incidents.index')
                ->with('error', 'Gagal memperbarui. Tiket insiden ' . $incident->incident_number . ' sudah terkunci (Closed) dan tidak dapat diubah kembali.');
        }

        $validated = $request->validate([
            'raised_by' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'category' => 'required|string',
            'subcategory' => 'nullable|string',
            'priority' => 'required',
            'state' => 'required',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:255',
            'assigned_to' => 'nullable|string|max:255',
            'closed_at' => 'nullable', 
            
            // Validasi khusus input KEDB
            'create_kedb' => 'nullable|boolean',
            'kedb_title' => 'nullable|required_if:create_kedb,1|string|max:255',
            'kedb_root_cause' => 'nullable|string',
            'kedb_workaround' => 'nullable|required_if:create_kedb,1|string',
        ]);

        // Cek logika waktu tutup
        if ($validated['state'] === 'Closed' || $validated['state'] === 'Resolved') {
            $validated['closed_at'] = $request->filled('closed_at') ? $request->closed_at : now();
        } else {
            $validated['closed_at'] = null;
        }

        // --- IMPLEMENTASI FASE 3 SEQUENCE DIAGRAM ---
        // Jika admin mencentang fitur "Buat KEDB Baru"
        if ($request->boolean('create_kedb')) {
            $newKEDB = KnownError::create([
                'error_code' => KnownError::generateErrorCode(),
                'title' => $request->kedb_title,
                'description' => "Kasus awal: " . $validated['description'],
                'category' => $validated['category'],
                'subcategory' => $validated['subcategory'],
                'root_cause' => $request->kedb_root_cause,
                'workaround' => $request->kedb_workaround,
                'impact' => $validated['priority'], // Mapping priority tiket ke impact KEDB
                'status' => 'published', // Langsung dipublish agar otomatis masuk dashboard rekapitulasi
            ]);

            // Pasangkan KEDB ID baru ke dalam data Insiden ini
            $validated['known_error_id'] = $newKEDB->id;
        }

        // Hapus array input sementara agar tidak menyebabkan error
        // Kita gunakan Illuminate\Support\Arr::except agar lebih rapi daripada individual unset
        $updateData = \Illuminate\Support\Arr::except($validated, ['create_kedb', 'kedb_title', 'kedb_root_cause', 'kedb_workaround']);

        // Update data Insiden secara keseluruhan
        $incident->update($updateData);

        $successMsg = 'Incident updated successfully.';
        if ($request->boolean('create_kedb')) {
            $successMsg .= ' KEDB baru (Solusi) berhasil diterbitkan dan masuk ke Dashboard!';
        }

        return redirect()
            ->route('incidents.index')
            ->with('success', $successMsg);
    }

    // --- 7. MENGHAPUS INCIDENT ---
    public function destroy(Incident $incident)
    {
        $incident->delete();

        return redirect()
            ->route('incidents.index')
            ->with('success', 'Incident deleted.');
    }

    // --- HELPER UNTUK MENCARI KEDB ---
    private function matchKnownError(string $category, ?string $subcategory, string $text): ?KnownError
    {
        return KnownError::where('category', $category)
            ->where(function ($q) use ($subcategory, $text) {
                if ($subcategory) {
                    $q->where('subcategory', $subcategory);
                }
                if ($text) {
                    $q->orWhere('title', 'LIKE', '%' . $text . '%');
                }
            })->first();
    }

    // --- HELPER UNTUK MENGGABUNGKAN WORKAROUND ---
    private function mergeWorkaround(string $description, ?string $workaround): string
    {
        if (!$workaround) {
            return $description;
        }

        return trim(
            $description . 
            "\n\n========================\nAUTO WORKAROUND (KEDB)\n========================\n" . 
            $workaround
        );
    }
}