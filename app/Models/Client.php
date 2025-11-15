<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'birth_date',
        'address',
        'user_id',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    /**
     * Relación con usuario propietario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
