<?php
namespace App\Http\Repositories;

use App\Models\User;
use App\Models\SearchHistory;
use App\Shared\Enum\APIEnum;
use App\Shared\Enum\SearchHistoryEnum;
use App\Http\Services\SearchHistoryService;

class SearchHistoryRepository extends Repository implements SearchHistoryService
{
    protected $model;
    public function __construct(SearchHistory $model)
    {
        $this->model = $model;

    } //end __construct()

    public function get(User $user)
    {
        return $this->model::whereUserId($user->id)->orderBy("created_at")->get([
            APIEnum::ID,
            SearchHistoryEnum::SEARCH,
            SearchHistoryEnum::USER_ID
        ]);
    }

    public function save(User $user, string $search): SearchHistory
    {
        $latestSearches = $this->model::whereUserId($user->id)
            ->latest()
            ->take(5)
            ->pluck(SearchHistoryEnum::SEARCH);

        if (!$latestSearches->contains($search)) {
            return $this->model::create([
                SearchHistoryEnum::USER_ID => $user->id,
                SearchHistoryEnum::SEARCH => $search
            ]);
        }

        // If the search query exists in the last 5 records, return the existing record
        return $this->model::whereUserId($user->id)
            ->where(SearchHistoryEnum::SEARCH, $search)
            ->latest()
            ->first();
    }
}
