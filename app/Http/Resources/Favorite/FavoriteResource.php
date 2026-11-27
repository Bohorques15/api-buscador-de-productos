<?php

namespace App\Http\Resources\Favorite;

use App\Http\Resources\Enterprise\EnterpriseResource;
use App\Shared\Enum\APIEnum;
use App\Shared\Enum\FavoriteEnum;
use App\Traits\AppResponseTrait;
use Illuminate\Http\Resources\Json\JsonResource;

class FavoriteResource extends JsonResource
{
    use AppResponseTrait, AppResponseTrait;
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            APIEnum::ID => $this[APIEnum::ID],
            FavoriteEnum::USER_ID => $this[FavoriteEnum::USER_ID],
            FavoriteEnum::ENTERPRISE_ID => $this[FavoriteEnum::ENTERPRISE_ID],
            "enterprise" => new EnterpriseResource($this->enterprise)
        ];

    } //end toArray()


} //end class
