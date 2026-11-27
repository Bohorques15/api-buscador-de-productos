<?php


namespace App\Http\Repositories;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Services\UserService;
use App\Http\Requests\Api\User\BasicInformationRequest;

class UserRepository extends Repository implements UserService
{
    protected $model;
    public function __construct(User $model)
    {
        $this->model = $model;

    } //end __construct()
    public function updateBasicInformation(BasicInformationRequest $request, $user)
    {
        $userData = $request->only(["first_name", "last_name", "gender", "email"]);

        if ($request->hasFile('profile_file')) {

            $fileName = $this->generateFileName($user->id);
            $directory = public_path('profiles'); // Change to public_path
            if (!is_dir($directory)) {
                mkdir($directory, 0777, true);
            }

            $image = imagecreatefromstring(file_get_contents($request->file('profile_file')->getRealPath()));
            imagepng($image, $directory . '/' . $fileName . '.png');
            imagedestroy($image);
        }

        $user->update($userData);
    }

    private function generateFileName($userId)
    {
        return 'profile_' . $userId;
    }

    public function generateLoginData(User $user): array
    {
        // if(!$user->hasRole(""))
        //     return $this->sendErrorMessage('Unauthorized', Response::HTTP_FORBIDDEN);

        $tokenResult = $user->createToken('Personal Access Token');
        $token = $tokenResult->token;
        // if ($request->remember_me)
        $token->expires_at = Carbon::now()->addWeeks(1);

        $token->save();

        return [
            'access_token' => $tokenResult->accessToken,
            'token_type' => 'Bearer',
            'expires_at' => Carbon::parse(
                $tokenResult->token->expires_at
            )->toDateTimeString()
        ];
    }

    public function storeUser(Request $request): User
    {
        $request["password"] = bcrypt($request->password);
        $request["email_verified_at"] = now();

        return $this->model::create($request->only([
            "email",
            "password",
            "email_verified_at",
            "first_name",
            "last_name",
            "gender"
        ]));

    }

    public function setNewPassword(string $password)
    {

    }


} //end class
