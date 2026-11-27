<?php
namespace App\Http\Services;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\Api\User\BasicInformationRequest;

interface UserService
{
    public function updateBasicInformation(BasicInformationRequest $request, $user);
    public function generateLoginData(User $user): array;
    public function storeUser(Request $request): User;
    public function setNewPassword(string $password);

}
