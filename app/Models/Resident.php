<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resident extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kk_number',
        'nik',
        'name',
        'phone_number',
        'house_number',
        'family_members_count',
        'residence_status',
        'previous_address',
        'ktp_file',
        'kk_file',
        'religion',
        'gender',
        'occupation',
        'email',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function familyMembers()
    {
        return $this->hasMany(FamilyMember::class);
    }

    public function letterRequests()
    {
        return $this->hasMany(LetterRequest::class);
    }

    public function canBeAccessedBy(User $user): bool
    {
        return $user->isAdmin() || $this->user_id === $user->id;
    }
}
