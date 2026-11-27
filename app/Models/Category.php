<?php

namespace App\Models;

use App\Shared\Enum\CategoryEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model implements CategoryEnum
{
    use HasFactory;
    protected $table = self::TABLE;
    protected $fillable = [
        self::NAME,
        self::SLUG
    ];

    public function enterprises()
    {
        return $this->belongsToMany(Enterprise::class);
    }
}
