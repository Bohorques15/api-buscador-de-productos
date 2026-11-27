<?php

namespace App\Http\Resources\Enterprise;

use App\Models\Favorite;
use App\Shared\Enum\APIEnum;
use App\Traits\AppResponseTrait;
use App\Shared\Enum\EnterpriseEnum;
use Illuminate\Http\Resources\Json\JsonResource;

class EnterpriseResource extends JsonResource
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
            EnterpriseEnum::NAME => $this[EnterpriseEnum::NAME],
            EnterpriseEnum::SLUG => $this[EnterpriseEnum::SLUG],
            EnterpriseEnum::LATITUDE => $this[EnterpriseEnum::LATITUDE],
            EnterpriseEnum::LONGITUDE => $this[EnterpriseEnum::LONGITUDE],
            EnterpriseEnum::X_URL => $this[EnterpriseEnum::X_URL],
            EnterpriseEnum::DESCRIPTION => $this[EnterpriseEnum::DESCRIPTION],
            EnterpriseEnum::LOGO => $this[EnterpriseEnum::LOGO],
            EnterpriseEnum::ADDRESS => $this[EnterpriseEnum::ADDRESS],
            EnterpriseEnum::CONFIG_URL => $this[EnterpriseEnum::CONFIG_URL],
            EnterpriseEnum::BUSSINESS_TYPE => $this[EnterpriseEnum::BUSSINESS_TYPE],
            EnterpriseEnum::BANNER => $this[EnterpriseEnum::BANNER],
            EnterpriseEnum::USER_NAME => $this[EnterpriseEnum::USER_NAME],
            "phone" => makeSlug("286 zona gourmet") == $this[EnterpriseEnum::SLUG] ? "04249360690" : null,
            "whatsapp" => makeSlug("286 zona gourmet") == $this[EnterpriseEnum::SLUG] ? "https://api.whatsapp.com/send/?phone=584249360690&text&type=phone_number&app_absent=0" : null,
            "is_favorite" => Favorite::whereUserId($request->user()->id)->whereEnterpriseId($this[APIEnum::ID])->exists()
        ];

    } //end toArray()


} //end class
