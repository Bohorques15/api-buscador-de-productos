<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;

class CurrentUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {

        $profilePicture = null;

        $filePath = public_path('profiles/profile_' . $this->id . '.png');

        if (file_exists($filePath)) {
            $profilePicture = asset('profiles/profile_' . $this->id . '.png?' . time());
        }
        return [
            "id" => $this->id,
            "first_name" => $this->first_name,
            "last_name" => $this->last_name,
            "gender" => $this->gender,
            "email" => $this->email,
            "created_at" => $this->created_at,
            "profile_picture" => $profilePicture,
        ];
    }
}
