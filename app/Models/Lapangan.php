<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    // nama tabel di database
    protected $table = 'lapangan';

    // kolom yang boleh diisi lewat form
    protected $fillable = [
        'nama_lapangan',
        'jenis_olahraga',
        'jenis_permukaan',
        'panjang',
        'lebar',
        'status',
    ];

    // pilihan dropdown (dipakai di view & validasi)
    public const JENIS_OLAHRAGA = ['Futsal', 'Badminton', 'Tenis', 'Basket', 'Voli', 'Lainnya'];

    public const JENIS_PERMUKAAN = ['Rumput Sintetis', 'Rumput Alami', 'Vinyl', 'Parket Kayu', 'Interlock', 'Semen'];

    public const STATUS = ['Tersedia', 'Sedang Digunakan', 'Dalam Perbaikan', 'Tidak Aktif'];

    // format ukuran, contoh: "25 × 15 m"
    public function ukuran(): string
    {
        $format = fn ($angka) => rtrim(rtrim(number_format((float) $angka, 2, ',', '.'), '0'), ',');

        return $format($this->panjang) . ' × ' . $format($this->lebar) . ' m';
    }

    // warna badge status di tabel
    public function statusBadge(): string
    {
        return match ($this->status) {
            'Tersedia'         => 'badge-green',
            'Sedang Digunakan' => 'badge-yellow',
            'Dalam Perbaikan'  => 'badge-red',
            default            => 'badge-gray',
        };
    }
}