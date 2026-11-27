<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait AppResponseTrait
{

    public $orderBy = 'ID asc';

    private $atribute_success = 'success';

    private $atribute_code = 'code';

    private $attribute_message = 'message';

    private $camp_status = 'status';

    private $data = 'data';

    private $content_type = 'Content-Type';

    private $format = 'application/json';

    private $charset = 'charset';

    private $encoded = 'utf-8';


    public function sendErrorMessage($textMessage = 'No message', $httpCode = 400)
    {
        return response()->json([$this->attribute_message => $textMessage], $httpCode);

    } //end sendErrorMessage()

    public function sendSuccessResWithMessage($statusText = 'ok', $textMessage = 'No message', $httpCode = 200)
    {
        return response()->json([$this->camp_status => $statusText, $this->attribute_message => $textMessage], $httpCode);

    } //end sendSuccessResWithMessage()


    public function generateResponseData($data, $code = 200): JsonResponse
    {
        return response()->json([$this->camp_status => 'ok', $this->data => $data], $code);

    } //end generateResponseData()

    public function generateResponseCollection($data, $code = 200, $pagination = false)
    {
        if ($pagination) {
            return response()->json([$this->camp_status => 'ok', $this->data => $data->collection, 'pagination' => self::getPaginateDataOfCollection($pagination)], $code);
        }
        return response()->json([$this->camp_status => 'ok', $this->data => $data->collection], $code);


    } //end generateResponseData()
    public function responsePaginate($data, $code = 200)
    {
        return response()->json($data, $code);

    } //end responsePaginate()

    function removeAccents($reason_withdraw)
    {

        $cadBuscar = array("á", "Á", "é", "É", "í", "Í", "ó", "Ó", "ú", "Ú", 'ñ', 'Ñ', ',', '*', '/', '.', '(', ')', "'", '"', '&', 'à', 'è', 'ì', 'ò', 'ù', 'À', 'È', 'Ì', 'Ò', 'Ù');
        $cadPoner = array("a", "A", "e", "E", "i", "I", "o", "O", "u", "U", 'n', 'N', ' ', '', '', '', '', '', '', '', ' ', 'a', 'e', 'i', 'o', 'u', 'A', 'E', 'I', 'O', 'U');
        return str_replace($cadBuscar, $cadPoner, $reason_withdraw);

    }

    function getOnlyNumbers($accountNumber)
    {
        return preg_replace('/\D/', '', $accountNumber);

    }

    public function errorResponseWithHeaders($response, $code = 403)
    {
        return response()->json(
            $response,
            $code
        )
            ->header($this->content_type, $this->format)
            ->header($this->charset, $this->encoded);

    } //end errorResponseWithHeaders()


    public function generateResponseOK($data, $code = 200)
    {
        return response()->json([$this->camp_status => true, $this->data => $data], $code);

    } //end generateResponseOK()

    public function amountFormat($amount)
    {
        return '$' . number_format($amount, 2);
    }

    public function getPaginateDataOfCollection($data): array
    {
        return [
            'last_page' => $data->lastPage(),
            'page' => $data->currentPage(),
            'from' => $data->firstItem(),
            'per_page' => $data->perPage(),
            'to' => $data->lastItem(),
            'total' => $data->total()
        ];
    }

}
