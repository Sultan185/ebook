<?php
namespace App\Traits;
trait HttpResponse{
    protected function success($message = null, $code = 200, $data ){
        return response()->json([
            "status"=> true,
            "message"=> $message,
            "data"=> $data
            ], $code);
    }
    protected function error($message = null, $code , ){
        return response()->json([
            "status"=> false,
            "message"=> $message,
           
            ], $code);
    }
}