<?php

namespace App\Models\Employee;

use App\Models\Borrow\Borrow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Database\Factories\Employee\EmployeeFactory;

class Employee extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable =
    [
        'first_name',
        'last_name',
        'username',
        'employee_number',
        'email',
        'address'
    ];

    protected static function newFactory()
    {
        return EmployeeFactory::new();
    }

    public function borrows(){
        return $this->hasMany(Borrow::class);
    }
}
