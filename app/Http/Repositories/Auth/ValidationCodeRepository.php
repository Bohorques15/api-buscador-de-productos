<?php


namespace App\Http\Repositories\Auth;

use App\Mail\Auth\ForgotPasswordCodeMail;
use Illuminate\Support\Str;
use App\Models\ValidationCode;
use Illuminate\Support\Facades\Mail;
use App\Http\Repositories\Repository;
use App\Mail\Auth\ValidationCodeMail;
use App\Shared\Enum\ValidationCodeEnum;
use App\Http\Services\Auth\ValidationCodeService;

class ValidationCodeRepository extends Repository implements ValidationCodeService
{
    protected $model;
    public function __construct(ValidationCode $model)
    {
        $this->model = $model;

    } //end __construct()
    public function generateCodeForVerification(string $email): ValidationCode
    {
        return ValidationCode::create([
            ValidationCodeEnum::CODE => mt_rand(1000, 9999),
            ValidationCodeEnum::VALIDATION => now()->addMinutes(5),
            ValidationCodeEnum::EMAIL => $email,
        ]);
    }//end generateCodeForVerification()

    public function verifyCode($code, $token): ValidationCode|null
    {
        return self::getWhereArrayQuery([
            ValidationCodeEnum::TOKEN => $token,
            ValidationCodeEnum::CODE => $code,
        ])->where(ValidationCodeEnum::VALIDATION, '>', now())->first();
    }//end verifyCode()

    public function sendCodeForVerification(ValidationCode $validationCode)
    {
        if(!\App::environment('testing')){
            // $validationCode->email
            Mail::to("example@gmail.com")->send(new ValidationCodeMail($validationCode));
        }
    }//end sendCodeForVerification()
    public function sendCodeForForgotPassword(ValidationCode $validationCode)
    {
        if(!\App::environment('testing')){
            // $validationCode->email
            Mail::to("example@gmail.com")->send(new ForgotPasswordCodeMail($validationCode));
        }
}//end sendCodeForVerification()



} //end class
