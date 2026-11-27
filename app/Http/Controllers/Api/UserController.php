<?php

namespace App\Http\Controllers\Api;

use App\Http\Services\SearchHistoryService;
use App\Traits\BcryptTrait;
use App\Shared\Enum\APIEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Traits\LogErrorsTrait;
use App\Traits\AppResponseTrait;
use App\Http\Services\UserService;
use App\Http\Controllers\Controller;
use App\Http\Resources\User\CurrentUserResource;
use App\Http\Requests\Api\User\ChangePasswordRequest;
use App\Http\Requests\Api\User\BasicInformationRequest;

class UserController extends Controller
{

    use AppResponseTrait, LogErrorsTrait, BcryptTrait;

    protected $userService;
    protected $searchHistoryService;
    public function __construct(UserService $userService, SearchHistoryService $searchHistoryService)
    {
        $this->userService = $userService;
        $this->searchHistoryService = $searchHistoryService;
    }

    /**
     * @OA\Get(
     *     path="/user/getCurrent",
     *     summary="Obtener usuario logueado",
     *     tags={"Usuario"},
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

    public function getCurrent(Request $request)
    {
        $currentUser = $request->user();
        return $this->generateResponseData(new CurrentUserResource($currentUser), Response::HTTP_OK);
    }

    /**
     * @OA\Post(
     *     path="/user/profile/update",
     *     summary="Actualizar perfil",
     *     tags={"Usuario"},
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
    public function updateBasicInformation(BasicInformationRequest $request)
    {
        try {
            $user = $this->userService->getInstance($request->user()->id);
            if ($user->hasVerifiedEmail()) {
                $request->request->remove('email');
            }
            $this->userService->updateBasicInformation($request, $user);
            return $this->sendSuccessResWithMessage(APIEnum::OK, APIEnum::MESSAGE_SUCCESS_UPDATED, Response::HTTP_OK);
        } catch (\Exception $e) {
            $this->reportErrorChannel($e, APIEnum::CHANNEL_LOG, "error");
            return $this->sendErrorMessage(APIEnum::MESSAGE_SUCCESS_ERROR);
        }
    }

    /**
     * @OA\Post(
     *     path="/user/change/password",
     *     summary="Actualizar contraseña",
     *     tags={"Usuario"},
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
    public function updatePassword(ChangePasswordRequest $request)
    {
        try {
            $user = $request->user();
            if (\Auth::guard('web')->attempt(["email" => $user->email, "password" => $request->password])) {
                if ($request->exists('newPassword')) {
                    $this->checkIfRehashNeeded($request->newPassword, $user->id, $this->userService);
                }
            } else {
                return response()->json(['statusText' => ["password" => ["La contraseña actual es incorrecta"]]], Response::HTTP_UNPROCESSABLE_ENTITY);
            }
            return $this->sendSuccessResWithMessage(APIEnum::OK, APIEnum::MESSAGE_SUCCESS_UPDATED, Response::HTTP_OK);
        } catch (\Exception $e) {
            $this->reportErrorChannel($e, APIEnum::CHANNEL_LOG, "error");
            return $this->sendErrorMessage(APIEnum::MESSAGE_SUCCESS_ERROR);
        }

    }

    /**
     * @OA\get(
     *     path="/user/searchHistory",
     *     summary="Obtener historial de busqueda de un usuario",
     *     tags={"Usuario"},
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
    public function searchHistory(Request $request)
    {
        return response()->json($this->searchHistoryService->get($request->user()), 200);
    }
}
