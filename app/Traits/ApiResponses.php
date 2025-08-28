<?php

namespace App\Traits;

trait ApiResponses {

    protected function response($message, $data = [], $status) {
        return response()->json([
            'message' => $message,
            'data' => $data,
            'status' => $status
        ], $status);
    }

}
