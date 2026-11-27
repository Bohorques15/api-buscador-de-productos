<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\Category\CategoryCollection;
use App\Http\Resources\Enterprise\EnterpriseCollection;
use App\Http\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Traits\LogErrorsTrait;
use App\Traits\AppResponseTrait;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    use AppResponseTrait, LogErrorsTrait;

    protected $categoryService;
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    /**
     * @OA\get(
     *     path="/categories",
     *     summary="Obtener las categorias de los establecimientos",
     *     tags={"Establecimientos"},
     *     security={"auth"},
     *     @OA\Response(
     *         response=200,
     *         description="Informacion recibida."
     *     ),
     *     @OA\Response(
     *         response="401",
     *         description="Unauthorized"
     *     )
     * )
     */

    public function get(Request $request)
    {
        $search = $this->categoryService->validateSearch($request->search ?? '');
        $query = $this->categoryService->getQuerySearch($search);
        $categories = $query->paginate($request->perPage ?? 25);
        return $this->generateResponseCollection(new CategoryCollection($categories), Response::HTTP_OK, $categories);
    }

}
