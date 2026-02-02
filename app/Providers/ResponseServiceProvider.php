<?php

namespace App\Providers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\ServiceProvider;

/**
 * Service provider for custom response macros with caching support.
 */
class ResponseServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // No services to register
    }

    /**
     * Bootstrap services by registering response macros.
     */
    public function boot(): void
    {
        $this->registerSuccessMacro();
        $this->registerFailureMacro();
        $this->registerPaginateMacro();
    }

    /**
     * Register the 'success' response macro with caching support.
     */
    private function registerSuccessMacro(): void
    {
        Response::macro('success', function (string $message = '', array|object $data = [], int $code = 200): JsonResponse {
            return response()->json([
                'status' => true,
                'message' => $message,
                'code' => $code,
                'data' => $data,
            ], $code);
        });
    }

    /**
     * Register the 'failure' response macro.
     */
    private function registerFailureMacro(): void
    {
        Response::macro('failure', function (string $message = '', int $code = 422, array $errors = []): JsonResponse {
            return response()->json([
                'status' => false,
                'message' => $message,
                'code' => $code,
                'errors' => $errors,
            ], $code);
        });
    }

    private function registerPaginateMacro(): void
    {
        Response::macro('paginate', function (string $message, mixed $data, mixed $paginator): JsonResponse {
            return response()->json([
                'status' => true,
                'message' => $message,
                'code' => 200,
                'data' => [
                    'items' => $data,
                    "pagination" => [
                        "total" => is_array($paginator) ? $paginator['total'] ?? 0 : $paginator->total(),
                        "perPage" => is_array($paginator) ? $paginator['perPage'] ?? 0 : $paginator->perPage(),
                        "currentPage" => is_array($paginator) ? $paginator['currentPage'] ?? 0 : $paginator->currentPage(),
                    ]
                ],
            ], 200);
        });
    }
}
