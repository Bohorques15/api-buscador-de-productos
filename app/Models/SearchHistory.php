<?php

namespace App\Models;

use App\Shared\Enum\CategoryEnum;
use App\Shared\Enum\SearchHistoryEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SearchHistory extends Model implements SearchHistoryEnum
{
    use HasFactory;
    protected $table = self::TABLE;
    protected $fillable = [
        self::USER_ID,
        self::SEARCH
    ];

}
