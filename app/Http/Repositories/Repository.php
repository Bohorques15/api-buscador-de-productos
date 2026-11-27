<?php

namespace App\Http\Repositories;

use App\Models\Category;
use App\Http\Services\Services;
use Illuminate\Database\Eloquent\Model;

class Repository implements Services
{
    protected $model;
    public function __construct(Model $model)
    {
        $this->model = $model;

    } //end __construct()

    public function getInstance(int $id)
    {
        return $this->model::find($id);
    }

    public function validateMonth(string $month)
    {
        if ($month && $month >= 1 && $month <= 12) {
            return $month;
        }
        return '';
    }
    public function validateYear(string $year)
    {
        if ($year && $year >= 2022 && $year <= gmdate("Y")) {
            return $year;
        }
        return '';
    }

    public function validateSearch(string $search)
    {
        if ($search) {
            return $search;
        }
        return '';
    }


    public function validateOrder(string $order)
    {
        $typesOrder = ["bigger", "lower"];
        $explode = explode("_", $order);
        if (isset($explode[0]) && isset($explode[1]) && in_array($explode[0], $typesOrder)) {
            return $order;
        }
        return '';
    }

    public function updateInstance($id, $data)
    {
        $instance = $this->getInstance($id);
        if ($instance) {
            $instance->update($data);
        }

    }//end updateInstance()

    public function getWhereArray(array $wheres)
    {
        return $this->model->where($wheres)->get();

    }//end getWhereArray()


    public function getFirstWhereArray(array $wheres)
    {
        return $this->model->where($wheres)->first();

    }//end getFirstWhereArray()

    public function generatePhotoFileName($file, Model $model)
    {
        if (!file_exists("{$model->path_img}/{$model->id}")) {
            mkdir("{$model->path_img}/{$model->id}", 0777, true);
        }
        return "{$model->path_img}/{$model->id}/" . date('Ymd_His') . "_{$file->getClientOriginalName()}";
    }//end generatePhotoFileName()

    public function getWhereArrayQuery(array $wheres)
    {
        return $this->model->where($wheres);

    }//end getWhereArrayQuery()

    public function storeInstance(array $data)
    {
        return $this->model->create($data);
    }//end updateInstance()


    public function validateCategoryId(int $categoryId)
    {
        if ($categoryId && Category::find($categoryId)) {
            return $categoryId;
        }
        return '';
    }


} //end class
