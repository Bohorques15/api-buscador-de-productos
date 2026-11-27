<?php

namespace App\Http\Resources\Favorite;

use Illuminate\Http\Resources\Json\ResourceCollection;

class FavoriteCollection extends ResourceCollection
{


    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'data' => $this->collection,
        ];

    }//end toArray()


    // Resource Json struct
    public $collects = 'App\Http\Resources\Favorite\FavoriteResource';
}//end class
