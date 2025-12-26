<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Menu extends Model
{
    protected $fillable = ['tenant_id', 'name', 'is_active'];

    protected static function booted()
    {
        static::creating(fn ($model) => $model->id = (string) Str::uuid());
    }

    public function categories()
    {
        return $this->hasMany(MenuCategory::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}

