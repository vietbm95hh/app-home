<?php
namespace App\Utils;

class BaseResponse{

    public static function successSingle($data = null, $message = 'Success', $errorCode = "", $code = 200){
        return response()->json([
            'success' => true,
            'error' => [
                'code' => $errorCode,
                'message' => $message,
            ],
            'data' => $data
        ], $code);
    }

    public static function errorSingle($data = null, $message = 'Error', $errorCode = "", $code = 400){
        return response()->json([
            'success' => false,
            'error' => [
                'code' => $errorCode,
                'message' => $message,
            ],
            'data' => $data
        ], $code);
    }

}