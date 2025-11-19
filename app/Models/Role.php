<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['id', 'name'];

    public $incrementing = false; // Since 'id' is not auto-incrementing and we manually created it in the seeder
    protected $keyType = 'integer'; // tells that the id is integer

    public function users()
    {
        return $this->belongsToMany(User::class, 'role_user');
    }
}
