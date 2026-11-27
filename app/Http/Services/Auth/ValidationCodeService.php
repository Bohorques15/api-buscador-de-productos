<?php
namespace App\Http\Services\Auth;

use App\Models\ValidationCode;

interface ValidationCodeService
{
    public function generateCodeForVerification(string $email): ValidationCode;
    public function verifyCode($code, $token): ValidationCode|null;
    public function sendCodeForVerification(ValidationCode $validationCode);
    public function sendCodeForForgotPassword(ValidationCode $validationCode);

}
