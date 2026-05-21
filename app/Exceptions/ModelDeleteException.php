<?php

namespace App\Exceptions;

use Exception;

class ModelDeleteException extends Exception
{
    //

    public function render($request)
    {
        return response()->json([
            'message' => $this->getMessage()
        ], 404);
    }
}
