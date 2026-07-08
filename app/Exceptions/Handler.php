<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    // Ini yang penting — ubah response unauthenticated
    // dari redirect ke JSON, agar Flutter bisa membaca errornya
    protected function unauthenticated(
        $request,
        AuthenticationException $exception
    ) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated. Silakan login terlebih dahulu.',
        ], 401);
    }
}