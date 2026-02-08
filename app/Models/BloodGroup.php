<?php

namespace App\Models;
use App\Models\BloodDonor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class BloodGroup extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'status',
    ];

    public function donors(): HasMany
    {
        return $this->hasMany(BloodDonor::class);
    }
}
