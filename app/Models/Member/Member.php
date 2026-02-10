<?php

namespace App\Models\Member;

use App\Models\Lending\Lending;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Database\Factories\Member\MemberFactory;
use App\Models\Borrow\Borrow;

class Member extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable =
    [
        'first_name',
        'last_name',
        'username',
        'email',
        'address'
    ];

    protected static function newFactory()
    {
        return MemberFactory::new();
    }

    public function borrows(){
        return $this->hasMany(Borrow::class);
    }
}
