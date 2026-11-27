<?php
namespace App\Http\Services;

interface TwitterServices
{
    public function searchTweets(string $searchQuery);

}
