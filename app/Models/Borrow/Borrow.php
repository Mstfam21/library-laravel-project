<?php

namespace App\Models\Borrow;

use Database\Factories\Borrow\BorrowFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Lecture\Lecture;
use App\Models\Employee\Employee;
use App\Models\Member\Member;
use App\Models\Hall\Hall;

class Borrow extends Model
{
    use SoftDeletes, HasFactory;
    
    protected $fillable =
        [
        'member_id',
        'employee_id',
        'hall_id',
        'due_date',
        'borrow_status_id',
        'return_date',
        'fine'
    ];

    protected static function newFactory()
    {
        return BorrowFactory::new();
    }

    public function lectures(){
        return $this->belongsToMany(Lecture::class);
    }

    public function employee(){
        return $this->belongsTo(Employee::class);
    }

    public function member(){
        return $this->belongsTo(Member::class);
    }

    public function hall(){
        return $this->belongsTo(Hall::class);
    }
    
    public function borrowStatus(){
        return $this->belongsTo(BorrowStatus::class, 'borrow_status_id');
    }
}