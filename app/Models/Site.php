<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Site extends Model
{
    use HasFactory;
    
     protected $fillable = [
        'name',
        'code',
        'subdomain',
        'city',
        'address',
        'is_active',
        'sync_enabled',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sync_enabled' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function productionTasks()
    {
        return $this->hasMany(ProductionTask::class);
    }

    
}
