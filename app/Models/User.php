<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'evaluated',
        'approved',
        'position',
        'department',
        'date_hired',
        'profile_photo_path',
    ];

    protected $appends = ['profile_photo_url'];

    protected $casts = [
        'date_hired' => 'date',
        'approved' => 'boolean',
        'evaluated' => 'boolean',
    ];

    public function evaluationsGiven()
{
    return $this->hasMany(Evaluation::class, 'evaluator_id');
}

public function evaluationsReceived()
{
    return $this->hasMany(Evaluation::class, 'employee_id');
}

    public function getProfilePhotoUrlAttribute(): ?string
    {
        $path = $this->profile_photo_path;
        if (!$path) {
            return null;
        }
        if (!Storage::disk('public')->exists($path)) {
            return null;
        }
        return asset('storage/' . $path);
    }

}
