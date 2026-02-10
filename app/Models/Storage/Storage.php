<?php

namespace App\Models\Storage;

use App\Models\Lecture\Lecture;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Database\Factories\Storage\StorageFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Storage extends Model
{
    use SoftDeletes, HasFactory;
    
    protected $fillable =
    [
        'name',
        'status'
    ];
    protected static function newFactory()
    {
        return StorageFactory::new();
    }


    public function lectures() :HasMany{
        return $this->hasMany(Lecture::class);
    }
}
