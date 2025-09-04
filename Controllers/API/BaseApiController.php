<?php
namespace App\Controllers\API;

use App\Core\ApiController;
use App\Controllers\API\ApiResponse; 


abstract class BaseApiController extends ApiController
{



    protected function success($data = null, string $message = '', int $code = 200): ApiResponse
    {
        return new ApiResponse($data, $message, $code );
    }


    protected function error($data = null, int $code = 400): ApiResponse
    {
        return new ApiResponse($data, $code);
    }

    protected function validateRequestData(array $requestedFileds, $data): array
    {


        $missing = [];
        foreach ($requestedFileds as $field) {

            if (!isset($data[$field]) || empty($data[$field])) {
                $missing[] = $field;

            }
        } 

        return empty($missing) ? null: $missing;
    }

}




