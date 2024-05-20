<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {



        $this->renderable(function (Throwable $e) {
            if ($e instanceof WebException) {
                return back()->withErrors($e->getMessage());
            }

            if ($e instanceof BadRequestException) {
                return response()->json(
                    [
                        'data' => null,
                        'message' => $e->getMessage(),
                        'code' => 400,
                        'status' => false
                    ]
                );
            }

            if ($e instanceof MethodNotAllowedHttpException) {
                return response()->json(
                    [
                        'data' => null,
                        'message' => $e->getMessage(),
                        'code' => 500
                    ]
                );
            }

        });
    }
}
