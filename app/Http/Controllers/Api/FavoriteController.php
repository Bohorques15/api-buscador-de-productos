<?php

namespace App\Http\Controllers\Api;

use App\Shared\Enum\APIEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Traits\LogErrorsTrait;
use App\Traits\AppResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Services\FavoriteService;
use App\Http\Resources\Favorite\FavoriteCollection;
use App\Http\Requests\Api\Favorite\ToggleFavoriteRequest;

class FavoriteController extends Controller
{
    use AppResponseTrait, LogErrorsTrait;

    protected $favoriteService;
    public function __construct(FavoriteService $favoriteService)
    {
        $this->favoriteService = $favoriteService;
    }

    /**
     * @OA\post(
     *     path="/favorite",
     *     summary="Obtener los establecimientos favoritos de un usuario",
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
        $currentUser = $request->user();
        $favorites = $this->favoriteService->getItems($currentUser)->paginate($request->perPage ?? 25);
        return $this->generateResponseCollection(new FavoriteCollection($favorites), Response::HTTP_OK, $favorites);
    }

    /**
     * @OA\get(
     *     path="/favorite/toggle",
     *     summary="Agregar o Eliminar establecimiento favorito",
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

    public function toggle(ToggleFavoriteRequest $request)
    {
        $this->favoriteService->toggle($request->user(), $request->enterprise_id);
        return $this->sendSuccessResWithMessage(APIEnum::OK, APIEnum::MESSAGE_SUCCESS_UPDATED, Response::HTTP_OK);
    }




}

