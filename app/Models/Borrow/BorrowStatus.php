<?php

namespace App\Models\Borrow;

use Illuminate\Database\Eloquent\Model;
use App\Models\Borrow\Borrow;
use Illuminate\Database\Eloquent\SoftDeletes;

class BorrowStatus extends Model
{
    use SoftDeletes;

    protected $fillable =
    [
        'name',
        'status'
    ];

    public function lending(){
        return $this->hasMany(Borrow::class, 'borrow_status_id', 'id');
    }
}
