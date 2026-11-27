<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\Promotion\PromotionCollection;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Traits\LogErrorsTrait;
use App\Traits\AppResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Services\EnterpriseService;
use App\Http\Services\SearchHistoryService;
use App\Http\Resources\Enterprise\EnterpriseCollection;

class EnterpriseController extends Controller
{
    use AppResponseTrait, LogErrorsTrait;

    protected $enterpriseService;
    protected $searchHistoryServices;
    public function __construct(
        EnterpriseService $enterpriseService,
        SearchHistoryService $searchHistoryServices
    ) {
        $this->enterpriseService = $enterpriseService;
        $this->searchHistoryServices = $searchHistoryServices;
    }

    /**
     * @OA\get(
     *     path="/enterprise",
     *     summary="Buscar los establecimientos disponibles",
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
        $search = $this->enterpriseService->validateSearch($request->search ?? '');
        if (!empty($search)) {
            $this->searchHistoryServices->save($request->user(), $search);
        }
        $categoryId = $this->enterpriseService->validateCategoryId($request->category_id ?? 0);
        $query = $this->enterpriseService->getQuerySearch($search, $categoryId);
        $enterprises = $query->get();
        return $this->generateResponseCollection(new EnterpriseCollection($enterprises), Response::HTTP_OK);
    }



    /**
     * @OA\get(
     *     path="/enterprise/promotions",
     *     summary="Obtener promociones",
     *     tags={"Establecimientos"},
     *  @OA\Parameter(
     *         description="Id del establecimiento opcional",
     *         in="path",
     *         name="enterprise_id",
     *         required=false,
     *     ),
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

    public function promotions(Request $request, $enterprise_id = null)
    {
        if (!empty($enterprise_id)) {
            $enterprise = $this->enterpriseService->getEnterprise($enterprise_id);
            $promotions = Promotion::where(Promotion::TWEET_USER, $enterprise->slug)->orderBy("id", "DESC")->get();
        } else {
            $promotions = Promotion::orderBy("id", "DESC")->get();

        }
        return $this->generateResponseCollection(new PromotionCollection($promotions), Response::HTTP_OK, false);

    }


}
