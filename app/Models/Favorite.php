<?php

namespace App\Models;

use App\Shared\Enum\FavoriteEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model implements FavoriteEnum
{
    use HasFactory;

    protected $fillable = [
        self::USER_ID,
        self::ENTERPRISE_ID,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);

    }

    public function enterprise()
    {
        return $this->belongsTo(Enterprise::class);

    }
}
