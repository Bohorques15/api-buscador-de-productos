<?php
namespace App\Http\Repositories;

use App\Models\Category;
use App\Http\Services\CategoryService;

class CategoryRepository extends Repository implements CategoryService
{
    protected $model;
    public function __construct(Category $model)
    {
        $this->model = $model;

    } //end __construct()

    public function getQuerySearch(string $search)
    {
        return $this->model->where("name", 'like', "%{$search}%");
    }
}
