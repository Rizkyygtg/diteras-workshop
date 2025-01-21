<?php

namespace App\Http\Controllers\Global;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ArtisanController extends Controller
{
    /**
     * Run an artisan command
     * Example
     * {
     *      "command": "migrate:fresh",
     *       "password": "password",
     *       "parameters": {
     *           "--seed": "default",
     *           "--force": "default"
     *       }
     *   }
     */
    public function run(Request $request)
    {
        try {
            $validation = Validator::make($request->all(), [
                'command'   => 'required|string',
                'password'  => 'nullable|string',
                'parameters' => 'nullable|array'
            ]);

            if ($validation->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors'  => $validation->errors()
                ], 400);
            }

            $command    = $request->input('command');
            $parameters = $request->input('parameters', []);

            // if (config('app.env') === 'production') {
            //     if (!Hash::check($request->input('password'), env('PASSWORD_BYPASS_GLOBAL'))) {
            //         return response()->json([
            //             'message' => 'Unauthorized'
            //         ], 401);
            //     }
            // }

            Artisan::call($command, $parameters);

            return response()->json([
                'message'   => 'Command executed successfully',
                'output'    => Artisan::output()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
