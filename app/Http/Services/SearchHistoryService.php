<?php
namespace App\Http\Services;

use App\Models\User;
use App\Models\SearchHistory;

interface SearchHistoryService
{
    public function get(User $user);
    public function save(User $user, string $search): SearchHistory;
}
