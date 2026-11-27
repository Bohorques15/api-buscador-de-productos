<?php

namespace App\Models;

use App\Shared\Enum\ValidationCodeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Ramsey\Uuid\Uuid;


class ValidationCode extends Model implements ValidationCodeEnum
{
    use HasFactory;
    protected $table = self::TABLE;
    protected $fillable = [
        self::TOKEN,
        self::VALIDATION,
        self::CODE,
        self::EMAIL,
    ];
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->token = Uuid::uuid4()->toString();
        });
    }
}
