<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LetterRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'resident_id',
        'name',
        'ktp_number',
        'email',
        'purpose',
        'status',
        'letter_number',
        'sequence_number',
    ];

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    /**
     * Generate letter number with format: [Nomor Urut]/[Kode RT/RW]/[Bulan (Romawi)]/[Tahun]
     * Example: 050/RT.04/IX/2024
     */
    public function generateLetterNumber()
    {
        $year = date('Y');
        $month = date('n'); // 1-12
        $romanMonth = $this->getRomanMonth($month);
        $rtRwCode = config('app.rt_rw_code', 'RT.04');

        // Get next sequence number for this year
        $sequenceNumber = $this->getNextSequenceNumber($year);

        // Format: 001, 002, etc.
        $formattedSequence = str_pad($sequenceNumber, 3, '0', STR_PAD_LEFT);

        // Generate full letter number
        $letterNumber = "{$formattedSequence}/{$rtRwCode}/{$romanMonth}/{$year}";

        // Update this model
        $this->letter_number = $letterNumber;
        $this->sequence_number = $sequenceNumber;
        $this->save();

        return $letterNumber;
    }

    /**
     * Get next sequence number for the year
     */
    private function getNextSequenceNumber($year)
    {
        // Get the highest sequence number for this year
        $lastRequest = self::whereYear('created_at', $year)
            ->whereNotNull('sequence_number')
            ->orderBy('sequence_number', 'desc')
            ->first();

        return $lastRequest ? $lastRequest->sequence_number + 1 : 1;
    }

    /**
     * Convert month number to Roman numerals
     */
    private function getRomanMonth($month)
    {
        $romanNumerals = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];

        return $romanNumerals[$month] ?? 'I';
    }
}
