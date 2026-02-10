<?php

namespace App\Models\Lecture;

use App\Models\Borrow\Borrow;
use App\Models\Category\Category;
use App\Models\Storage\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Database\Factories\Lecture\LectureFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lecture extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = 
    [
        'name',
        'author',
        'storage_id',
        'status',
    ];

    protected static function newFactory()
    {
        return LectureFactory::new();
    }

    public function categories():BelongsToMany{
        return $this->belongsToMany(Category::class);
    }

    public function storage():BelongsTo{
        return $this->belongsTo(Storage::class);
    }

    public function borrows(){
        return $this->belongsToMany(Borrow::class);
    }
}
