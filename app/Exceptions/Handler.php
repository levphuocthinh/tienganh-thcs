<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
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
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (Throwable $e, Request $request) {
            $isCsrfMismatch = $e instanceof TokenMismatchException
                || ($e instanceof HttpExceptionInterface && $e->getStatusCode() === 419);

            if (!$isCsrfMismatch) {
                return null;
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Phiên làm việc đã hết hạn hoặc thay đổi ở tab khác. Vui lòng tải lại trang và thử lại.',
                ], 419);
            }

            $request->session()->regenerateToken();

            $targetRoute = match (true) {
                $request->is('login/teacher', 'teacher', 'teacher/*') => 'login.teacher',
                $request->is('login/admin', 'admin', 'admin/*') => 'login.admin',
                $request->is('login/student', 'student', 'student/*') => 'login',
                default => null,
            };

            $message = 'Phiên làm việc vừa được làm mới (do mở nhiều tab hoặc để trang quá lâu). Vui lòng bấm đăng nhập lại!';

            if ($targetRoute) {
                return redirect()->route($targetRoute)
                    ->withInput($request->only('username'))
                    ->with('error', $message);
            }

            return redirect()->back()
                ->withInput($request->except('password'))
                ->with('error', $message);
        });
    }
}
