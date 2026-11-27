<?php
namespace App\Http\Services;

interface EnterpriseService
{
    public function getQuerySearch(string $search, $categoryId);
    public function getEnterprise(int $id);
}
