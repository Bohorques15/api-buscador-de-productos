<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Traits\BcryptTrait;
use App\Shared\Enum\APIEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Traits\LogErrorsTrait;
use App\Traits\AppResponseTrait;
use App\Http\Services\UserService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Shared\Enum\ValidationCodeEnum;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Services\Auth\ValidationCodeService;
use App\Http\Requests\Api\Auth\PasswordResetRequest;
use App\Http\Requests\Api\Auth\ForgotPasswordRequest;
use App\Http\Requests\Api\Auth\SignUp\FinishSignUpRequest;
use App\Http\Requests\Api\Auth\SignUp\VerifyEmailToSignUpRequest;
use App\Http\Requests\Api\Auth\SignUp\VerifyTokenToSignUpRequest;


class AuthController extends Controller
{
    use AppResponseTrait, LogErrorsTrait, BcryptTrait;

    protected $userService;
    protected $validationCodeService;
    public function __construct(UserService $userService, ValidationCodeService $validationCodeService)
    {
        $this->userService = $userService;
        $this->validationCodeService = $validationCodeService;
    }

    /**
     * @OA\Post(
     *     path="/login",
     *     summary="Iniciar Sesión",
     *     tags={"Autentificación"},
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
    public function login(LoginRequest $request)
    {
        if (!Auth::attempt($request->only('email', 'password')))
            return $this->sendErrorMessage('Credenciales incorrectas', Response::HTTP_UNPROCESSABLE_ENTITY);
        return $this->generateResponseData($this->userService->generateLoginData($request->user()), Response::HTTP_OK);
    }

    /**
     * @OA\Get(
     *     path="/logout",
     *     summary="Cerrar Sesión",
     *     tags={"Autentificación"},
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
    public function logout(Request $request)
    {
        $request->user()->token()->revoke();
        return $this->generateResponseData([
            'message' => 'Successfully logged out'
        ], Response::HTTP_OK);
    }

    /**
     * @OA\post(
     *     path="/signup/verifyEmail",
     *     summary="Verificar Email para registro de usuario",
     *     tags={"Autentificación"},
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

    public function verifyEmailToSignUp(VerifyEmailToSignUpRequest $request)
    {
        $validationCode = $this->validationCodeService->generateCodeForVerification($request->email);
        $this->validationCodeService->sendCodeForVerification($validationCode);
        return $this->generateResponseData([
            ValidationCodeEnum::TOKEN => $validationCode->token
        ], Response::HTTP_OK);
    }
    /**
     * @OA\post(
     *     path="/signup/verifyCode",
     *     summary="Verificar Codigo recibido al email del usuario a registrar",
     *     tags={"Autentificación"},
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
    public function verifyCodeToSignUp(VerifyTokenToSignUpRequest $request)
    {
        $validation = $this->validationCodeService->verifyCode($request->code, $request->token);
        if ($validation) {
            return $this->generateResponseData(
                [
                    APIEnum::MESSAGE => "Verificado Exitosamente",
                    "verificationToken" => Crypt::encryptString($validation->id)
                ],
                Response::HTTP_OK
            );
        }
        return $this->sendErrorMessage([
            "Código Inválido o Vencido, solicite otro código"
        ], Response::HTTP_CONFLICT);
    }

    /**
     * @OA\post(
     *     path="/signup/finishSignUp",
     *     summary="Registrar nuevo usuario con email verificado",
     *     tags={"Autentificación"},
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

    public function finishSignUp(FinishSignUpRequest $request)
    {

        try {
            $validation = $this->validationCodeService->getInstance($request->verificationToken);
            $request["email"] = $validation->email;
            return $this->generateResponseData($this->userService->generateLoginData($this->userService->storeUser($request)), Response::HTTP_OK);
        } catch (\Illuminate\Database\QueryException $e) {
            return $this->sendErrorMessage("Hay un error en los datos, revisa y vuelve a enviar");
        } catch (\Exception $e) {
            $this->reportErrorChannel($e, APIEnum::CHANNEL_LOG, "error");
            return $this->sendErrorMessage(APIEnum::MESSAGE_SUCCESS_ERROR);
        }
    }

    /**
     * @OA\post(
     *     path="/password/forgot-password",
     *     summary="Envio de correo para cambio de contraseña",
     *     tags={"Autentificación"},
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

    public function forgotPassword(ForgotPasswordRequest $request)
    {

        $validationCode = $this->validationCodeService->generateCodeForVerification($request->email);
        $this->validationCodeService->sendCodeForForgotPassword($validationCode);
        return $this->generateResponseData([
            ValidationCodeEnum::TOKEN => $validationCode->token
        ], Response::HTTP_OK);

    }

    /**
     * @OA\post(
     *     path="/password/reset",
     *     summary="Cambio de contraseña con codigo de verificación",
     *     tags={"Autentificación"},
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

    public function passwordReset(PasswordResetRequest $request)
    {
        try {
            $validation = $this->validationCodeService->verifyCode($request->code, $request->token);
            if ($validation) {
                $user = $this->userService->getFirstWhereArray(["email" => $validation->email]);
                $this->checkIfRehashNeeded($request->password, $user->id, $this->userService);
                return $this->generateResponseData(
                    array_merge(
                        $this->userService->generateLoginData($user),
                        [
                            APIEnum::MESSAGE => "Contraseña actualizada exitosamente",
                        ]
                    )
                    ,
                    Response::HTTP_OK
                );
            }
            return $this->sendErrorMessage([
                "Código Inválido o Vencido, solicite otro código"
            ], Response::HTTP_CONFLICT);
        } catch (\Exception $e) {
            $this->reportErrorChannel($e, APIEnum::CHANNEL_LOG, "error");
            return $this->sendErrorMessage(APIEnum::MESSAGE_SUCCESS_ERROR);
        }
    }
}
