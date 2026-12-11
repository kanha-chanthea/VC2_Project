<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * Return a success JSON response.
     */
    protected function respondSuccess(string $message, mixed $data = null, int $code = 200): JsonResponse
    {
        return $this->respond(true, $message, $data, $code);
    }

    /**
     * Return a 201 created response.
     */
    protected function respondCreated(string $message, mixed $data = null): JsonResponse
    {
        return $this->respond(true, $message, $data, 201);
    }

    /**
     * Return a 200 OK response with data.
     */
    protected function respondOk(mixed $data, string $message = 'Operation successful.'): JsonResponse
    {
        return $this->respond(true, $message, $data, 200);
    }

    /**
     * Return a paginated success response.
     *
     * @param  mixed  $paginator  The paginator instance from paginate()
     * @param  string  $message  Success message
     * @param  class-string|null  $resourceClass  Optional API Resource class to transform items
     *                                           (e.g. SomeResource::class). Pass null for raw data.
     */
    protected function respondWithPagination(
        mixed $paginator,
        string $message = 'Data retrieved successfully.',
        ?string $resourceClass = null
    ): JsonResponse {
        $data = $resourceClass
            ? $resourceClass::collection($paginator)
            : $paginator->items();

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    /**
     * Return a 400 Bad Request response.
     */
    protected function respondBadRequest(string $message = 'Bad request.'): JsonResponse
    {
        return $this->respond(false, $message, null, 400);
    }

    /**
     * Return a 401 Unauthorized response.
     */
    protected function respondUnauthenticated(string $message = 'You are not authenticated. Please login first to access this resource.'): JsonResponse
    {
        return $this->respond(false, $message, null, 401);
    }

    /**
     * Return a 403 Forbidden response.
     */
    protected function respondForbidden(string $message = 'Access denied. You do not have the required permission to perform this action.'): JsonResponse
    {
        return $this->respond(false, $message, null, 403);
    }

    /**
     * Return a 404 Not Found response.
     */
    protected function respondNotFound(string $message = 'Resource not found.'): JsonResponse
    {
        return $this->respond(false, $message, null, 404);
    }

    /**
     * Return a 405 Method Not Allowed response.
     */
    protected function respondMethodNotAllowed(string $message = 'Method not allowed.'): JsonResponse
    {
        return $this->respond(false, $message, null, 405);
    }

    /**
     * Return a 409 Conflict response.
     */
    protected function respondConflict(string $message = 'Resource conflict.'): JsonResponse
    {
        return $this->respond(false, $message, null, 409);
    }

    /**
     * Return a 422 Unprocessable Entity (validation error) response.
     */
    protected function respondValidationError(string $message = 'Validation failed.', mixed $errors = null): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, 422);
    }

    /**
     * Return a 429 Too Many Requests response.
     */
    protected function respondTooManyRequests(string $message = 'Too many requests. Please try again later.'): JsonResponse
    {
        return $this->respond(false, $message, null, 429);
    }

    /**
     * Return a 500 Internal Server Error response.
     */
    protected function respondError(string $message = 'An unexpected error occurred. Please try again later.'): JsonResponse
    {
        return $this->respond(false, $message, null, 500);
    }

    /**
     * Build and return a JSON response.
     */
    private function respond(bool $success, string $message, mixed $data = null, int $code = 200): JsonResponse
    {
        $response = [
            'success' => $success,
            'message' => $message,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }
}
