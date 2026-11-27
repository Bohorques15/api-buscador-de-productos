<?php

namespace App\Traits;

use GuzzleHttp\Client;

trait GuzzleTrait
{
    public function guzzleGet($url, $headers = [])
    {
        $client = new Client();

        $response = $client->get($url, [
            'headers' => $headers
        ]);

        return json_decode($response->getBody()->getContents());
    }

    public function guzzlePost($url, $data, $headers = [])
    {
        $client = new Client();

        $response = $client->post($url, [
            'headers' => $headers,
            'json' => $data
        ]);

        return json_decode($response->getBody()->getContents());
    }
}
