<?php

namespace App\Http\Requests;

use App\Models\Incident;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateIncidentRequest extends FormRequest
{
    // ===============================================================
    // TAMBAHAN: FUNGSI OTORISASI (KUNCI BACKEND)
    // ===============================================================
    /**
     * Tentukan apakah user memiliki hak akses untuk melakukan request ini.
     * Kita gunakan ini untuk mencegah modifikasi pada tiket 'Closed'.
     */
    public function authorize(): bool
    {
        // Ambil objek insiden dari route parameter (asumsi param-nya {incident})
        $incident = $this->route('incident'); 

        // Jika tiket sudah 'Closed' (isClosed() true), kembalikan false.
        // Laravel akan otomatis mengembalikan respon HTTP 403 Forbidden.
        if ($incident && $incident->isClosed()) {
            return false; 
        }

        return true; // Perbolehkan jika belum Closed
    }

    /**
     * Dapatkan aturan validasi yang berlaku untuk request ini.
     * (Pindahkan semua rules validate dari Controller ke sini).
     */
    public function rules(): array
    {
        return [
            // Validasi data insiden utama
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
            
            // Validasi khusus input KEDB (jika create_kedb dicentang)
            'create_kedb' => 'nullable|boolean',
            'kedb_title' => 'nullable|required_if:create_kedb,1|string|max:255',
            'kedb_root_cause' => 'nullable|string',
            'kedb_workaround' => 'nullable|required_if:create_kedb,1|string',
        ];
    }
}