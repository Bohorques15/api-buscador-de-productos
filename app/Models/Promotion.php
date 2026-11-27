<?php

namespace App\Models;

use App\Shared\Enum\EnterpriseEnum;
use App\Shared\Enum\PromotionEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model implements PromotionEnum
{
    use HasFactory;
    protected $table = self::TABLE;
    protected $fillable = [
        self::TWEET_ID,
        self::TWEET_TEXT,
        self::TWEET_MEDIA,
        self::TWEET_GEOLOCATION,
        self::TWEET_USER
    ];

    public function enterprise()
    {
        return $this->belongsTo(Enterprise::class, self::TWEET_USER, EnterpriseEnum::SLUG);

    }
}
