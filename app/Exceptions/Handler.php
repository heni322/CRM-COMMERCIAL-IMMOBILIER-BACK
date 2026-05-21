<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * Handler.php — Enterprise-level global exception handler
 *
 * Converts every exception into a consistent JSON envelope:
 *
 *   { "message": "...", "errors": {...} | null, "status": 422 }
 *
 * This means the frontend never has to handle different error shapes per
 * endpoint — httpClient.js's response interceptor can rely on a single contract.
 */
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
            // Future: send to Sentry / Log::channel here
        });
    }

    /**
     * Render every exception as JSON when the request expects JSON (all API requests do).
     */
    public function render($request, Throwable $e): JsonResponse|\Symfony\Component\HttpFoundation\Response
    {
        // Only intercept JSON-expecting requests (all frontend calls include Accept: application/json)
        if (!$request->expectsJson()) {
            return parent::render($request, $e);
        }

        // ── Validation errors (422) ────────────────────────────────────────────
        if ($e instanceof ValidationException) {
            return response()->json([
                'message' => 'Les données fournies sont invalides.',
                'errors'  => $e->errors(),
                'status'  => 422,
            ], 422);
        }

        // ── Model not found (404) ──────────────────────────────────────────────
        if ($e instanceof ModelNotFoundException) {
            $model = class_basename($e->getModel());
            return response()->json([
                'message' => "{$model} introuvable.",
                'errors'  => null,
                'status'  => 404,
            ], 404);
        }

        // ── Route not found (404) ──────────────────────────────────────────────
        if ($e instanceof NotFoundHttpException) {
            return response()->json([
                'message' => 'La ressource demandée est introuvable.',
                'errors'  => null,
                'status'  => 404,
            ], 404);
        }

        // ── Method not allowed (405) ───────────────────────────────────────────
        if ($e instanceof MethodNotAllowedHttpException) {
            return response()->json([
                'message' => 'Méthode HTTP non autorisée.',
                'errors'  => null,
                'status'  => 405,
            ], 405);
        }

        // ── Unauthenticated (401) ──────────────────────────────────────────────
        if ($e instanceof AuthenticationException) {
            return response()->json([
                'message' => 'Non authentifié. Veuillez vous connecter.',
                'errors'  => null,
                'status'  => 401,
            ], 401);
        }

        // ── Known application exceptions ──────────────────────────────────────
        if ($e instanceof ModelCreationException || $e instanceof ModelDeleteException) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors'  => null,
                'status'  => 500,
            ], 500);
        }

        // ── Fallback: all other exceptions ────────────────────────────────────
        $status = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;

        return response()->json([
            'message' => app()->isProduction()
                ? 'Une erreur inattendue est survenue.'
                : $e->getMessage(),
            'errors' => null,
            'status' => $status,
        ], $status);
    }
}
