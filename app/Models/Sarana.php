<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sarana extends Model
{
    protected $table = 'sarana';

    protected $primaryKey = 'id_sarana';

    public const JENIS = ['Furnitur', 'Peralatan Dapur', 'Pendingin', 'Kebersihan', 'Utilitas'];

    public const KONDISI = ['Baik', 'Rusak Ringan', 'Rusak Berat'];

    protected $fillable = ['gambar', 'nama_sarana', 'jenis', 'kondisi', 'lokasi', 'jumlah', 'keterangan'];

    /** ID tampilan, contoh: SRN-007 */
    public function getKodeAttribute(): string
    {
        return 'SRN-' . str_pad((string) $this->id_sarana, 3, '0', STR_PAD_LEFT);
    }

    public function getGambarUrlAttribute(): string
    {
        return asset('images/sarana/' . $this->gambar);
    }

    public function getBadgeKondisiAttribute(): string
    {
        return match ($this->kondisi) {
            'Baik' => 'success',
            'Rusak Ringan' => 'warning',
            default => 'danger',
        };
    }

    public function scopeCari($query, ?string $kata)
    {
        return $kata
            ? $query->where(fn ($q) => $q->where('nama_sarana', 'like', "%{$kata}%")->orWhere('lokasi', 'like', "%{$kata}%"))
            : $query;
    }
}
