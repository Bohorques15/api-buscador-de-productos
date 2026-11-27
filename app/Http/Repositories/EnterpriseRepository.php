<?php
namespace App\Http\Repositories;

use App\Http\Services\CategoryServices;
use App\Http\Services\EnterpriseService;
use App\Models\Category;
use App\Models\Enterprise;

class EnterpriseRepository extends Repository implements EnterpriseService
{
    protected $model;
    public function __construct(Enterprise $model)
    {
        $this->model = $model;

    } //end __construct()

    public function getQuerySearch(string $search, $categoryId)
    {
        return $this->model->searchByTitleOrDescription($search)->searchByCategory($categoryId);
    }

    public function getEnterprise(int $id)
    {
        return $this->model->find($id);
    }


}
