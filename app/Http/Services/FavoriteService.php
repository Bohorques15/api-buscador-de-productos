<?php
namespace App\Http\Services;

use App\Models\User;

interface FavoriteService
{
    public function getItems(User $user);
    public function toggle(User $user, int $enterprise_id);
}
