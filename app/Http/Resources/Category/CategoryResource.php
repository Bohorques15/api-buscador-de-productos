<?php

namespace App\Http\Resources\Category;

use App\Shared\Enum\APIEnum;
use App\Shared\Enum\CategoryEnum;
use App\Traits\AppResponseTrait;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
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
            CategoryEnum::NAME => $this[CategoryEnum::NAME],
            CategoryEnum::SLUG => $this[CategoryEnum::SLUG],
        ];

    } //end toArray()


} //end class
