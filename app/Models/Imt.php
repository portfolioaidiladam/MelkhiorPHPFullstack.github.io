<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Imt extends Model
{
    protected $fillable = ['no_hp', 'nama', 'tinggi_badan', 'berat_badan'];

    protected $casts = [
        'tinggi_badan' => 'decimal:2',
        'berat_badan'  => 'decimal:2',
    ];

    public function calculateImt(): float
    {
        $tinggiMeter = (float) $this->tinggi_badan / 100;

        if ($tinggiMeter <= 0) {
            return 0.0;
        }

        return round(((float) $this->berat_badan) / ($tinggiMeter ** 2), 2);
    }

    public function getStatusAttribute(): string
    {
        $imt = $this->calculateImt();

        return match (true) {
            $imt < 17    => 'Sangat Kurus',
            $imt < 18.5  => 'Kurus',
            $imt <= 25   => 'Normal',
            $imt <= 27   => 'Gemuk',
            default      => 'Obesitas',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'Sangat Kurus' => 'indigo',
            'Kurus'        => 'sky',
            'Normal'       => 'emerald',
            'Gemuk'        => 'amber',
            'Obesitas'     => 'red',
        };
    }

    public function getStatusMessageAttribute(): string
    {
        return match ($this->status) {
            'Sangat Kurus' => 'Berat badan Anda jauh di bawah ideal, perlu perhatian khusus.',
            'Kurus'        => 'Berat badan Anda sedikit di bawah ideal.',
            'Normal'       => 'Berat badan Anda ideal, pertahankan!',
            'Gemuk'        => 'Berat badan Anda sedikit di atas ideal.',
            'Obesitas'     => 'Berat badan Anda berlebih, disarankan konsultasi dokter.',
        };
    }
}