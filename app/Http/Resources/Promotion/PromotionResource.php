<?php

namespace App\Http\Resources\Promotion;

use App\Http\Resources\Enterprise\EnterpriseResource;
use App\Shared\Enum\APIEnum;
use App\Shared\Enum\PromotionEnum;
use App\Traits\AppResponseTrait;
use Illuminate\Http\Resources\Json\JsonResource;

class PromotionResource extends JsonResource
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
            PromotionEnum::TWEET_ID => $this[PromotionEnum::TWEET_ID],
            PromotionEnum::TWEET_TEXT => $this[PromotionEnum::TWEET_TEXT],
            PromotionEnum::TWEET_MEDIA => json_decode($this[PromotionEnum::TWEET_MEDIA]),
            PromotionEnum::TWEET_USER => $this[PromotionEnum::TWEET_USER],
            PromotionEnum::TWEET_GEOLOCATION => json_decode($this[PromotionEnum::TWEET_GEOLOCATION]),
            "enterprise" => new EnterpriseResource($this->enterprise),
        ];

    } //end toArray()


} //end class
