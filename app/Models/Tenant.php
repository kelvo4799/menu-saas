<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'subdomain',
        'status',
    ];

    protected static function booted()
    {
        static::creating(function ($tenant) {
            $tenant->id = (string) Str::uuid();
        });
    }
}
