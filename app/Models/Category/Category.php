<?php

namespace App\Models\Category;

use App\Models\Lecture\Lecture;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Database\Factories\Category\CategoryFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Category extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable =
    [
        'name',
        'status'
    ];

    protected static function newFactory()
    {
        return CategoryFactory::new();
    }

    public function lectures():BelongsToMany{
        return $this->belongsToMany(Lecture::class);
    }
}
