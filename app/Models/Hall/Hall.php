<?php

namespace App\Models\Hall;

use App\Models\Borrow\Borrow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Database\Factories\Hall\HallFactory;

class Hall extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable =
    [
        'name',
        'status'
    ];

    protected static function newFactory()
    {
        return HallFactory::new();
    }

    public function borrows(){
        return $this->hasMany(Borrow::class);
    }
}
