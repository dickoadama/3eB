<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Member extends Model
{
    use HasFactory;
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'birth_date',
        'address',
        'city',
        'postal_code',
        'membership_date',
        'is_active',
        'photo_path'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'membership_date' => 'date',
        'is_active' => 'boolean'
    ];
    
    // Accesseur pour obtenir l'URL de la photo
    public function getPhotoUrlAttribute()
    {
        if ($this->photo_path) {
            return Storage::url($this->photo_path);
        }
        
        // Retourner une image par défaut si aucune photo n'est définie
        return asset('storage/avatars/default.png');
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class, 'responsible_member_id');
    }
}