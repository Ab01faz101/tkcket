<?php

namespace App\Http\Controllers\Api\WebService;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WebserviceController extends Controller
{
    public function send(Request $request)
    {
        // انتخاب تصادفی پاسخ
        $success = random_int(0, 1);

        if ($success) {
            return response()->json([
                'success' => true,
                'message' => 'Ticket received successfully.',
                'ticket_id' => $request->ticket_id,
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Internal Server Error.',
            'ticket_id' => $request->ticket_id,
        ], 500);
    }

}
