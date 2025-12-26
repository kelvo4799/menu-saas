<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class ApiKey extends Model
{
    protected $fillable = ['tenant_id', 'name', 'key', 'abilities', 'active'];

    public static function generate(tenant_id, $name, array $abilities = [])
    {
        $plainToken = Str::random(40);
        $hashedToken = Hash::make($plainToken);

        $apiKey = self::create([
            'tenant_id' => $tenant_id,
            'name' => $name,
            'key' => $hashedToken,
            'abilities' => json_encode($abilities),
        ]);

        return [$apiKey, $plainToken]; // plain token returned only once
    }

    public function getAbilitiesAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }
}

