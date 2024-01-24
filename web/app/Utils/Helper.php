<?php

namespace App\Utils;

class Helper
{


    static function generateJwtToken()
    {

    }

    static function generateUrl()
    {

    }



    static function successResponse($data, $message, $code, $status)
    {
        return response()->json([
            'data' => $data,
            'message' => $message,
            'code' => $code,
            'status' => $status
        ], $code);
    }


}