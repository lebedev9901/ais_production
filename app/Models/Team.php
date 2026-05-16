<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'site_id',
        'created_by',
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function workers()
    {
        return $this->belongsToMany(User::class, 'team_user')
            ->withTimestamps();
    }

    public function tasks()
    {
        return $this->hasMany(ProductionTask::class);
    }
}
