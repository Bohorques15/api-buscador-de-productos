<?php
namespace App\Http\Repositories;

use App\Models\User;
use App\Models\Favorite;
use App\Http\Services\FavoriteService;
use App\Shared\Enum\FavoriteEnum;

class FavoriteRepository extends Repository implements FavoriteService
{
    protected $model;
    public function __construct(Favorite $model)
    {
        $this->model = $model;

    } //end __construct()

    public function getItems(User $user)
    {
        return $this->model::whereUserId($user->id)->orderBy("created_at");
    }

    public function toggle(User $user, int $enterprise_id)
    {
        $favorite = $user->favorites()->where(FavoriteEnum::ENTERPRISE_ID, $enterprise_id)->first();
        if ($favorite) {
            return $favorite->delete();
        } else {
            return $user->favorites()->create([
                FavoriteEnum::ENTERPRISE_ID => $enterprise_id
            ]);
        }
    }
}
