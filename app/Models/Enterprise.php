<?php

namespace App\Models;

use App\Shared\Enum\EnterpriseEnum;
use App\Shared\Enum\PromotionEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enterprise extends Model implements EnterpriseEnum
{
    use HasFactory;
    protected $fillable = [
        self::NAME,
        self::SLUG,
        self::LONGITUDE,
        self::LATITUDE,
        self::X_URL,
        self::DESCRIPTION,
        self::LOGO,
        self::CONFIG_URL,
        self::ADDRESS,
        self::BANNER,
        self::BUSSINESS_TYPE,
    ];
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }


    public function scopeSearchByTitleOrDescription($query, $search)
    {
        if ($search) {
            return $query->where(function ($q) use ($search) {
                $q->where("name", 'like', "%{$search}%");
                // ->orWhere("description", 'like', "%{$search}%");
            });
        }
        return $query;
    }

    public function scopeSearchByCategory($query, $category_id)
    {
        if ($category_id) {
            return $query->whereHas('categories', function ($q) use ($category_id) {
                $q->where("category_id", $category_id);
            });
        }
        return $query;
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
    public function user()
    {

        return $this->belongsTo(User::class);
    }

    public function promotios()
    {
        return $this->hasMany(Promotion::class,PromotionEnum::TWEET_USER, self::SLUG);
    }
}
