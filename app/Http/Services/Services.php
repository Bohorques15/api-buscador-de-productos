<?php
namespace App\Http\Services;

interface Services
{
    public function getInstance(int $id);

    public function validateMonth(string $month);

    public function validateYear(string $year);
    public function validateSearch(string $search);
    public function validateOrder(string $order);
    public function updateInstance($id, $data);
    public function getWhereArray(array $wheres);
    public function getFirstWhereArray(array $wheres);
    public function getWhereArrayQuery(array $wheres);
    public function storeInstance(array $data);
    public function validateCategoryId(int $categoryId);


}
