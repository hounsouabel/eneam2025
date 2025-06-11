<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    public function render($request, Throwable $exception)
    {
        if ($exception instanceof HttpException && $exception->getStatusCode() == 429) {
            $seconds = $exception->getHeaders()['Retry-After'] ?? 60;
            return response()->view('errors.429', ['seconds' => $seconds], 429);
        }

        return parent::render($request, $exception);
    }
}