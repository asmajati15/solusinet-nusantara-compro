<?php

// app/Helpers/ResponseHelper.php

if (!function_exists('successResponse')) {
    /**
     * Helper function to generate success response.
     *
     * @param  array|null  $data
     * @param  string|null  $message
     * @param  int  $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    function successResponse(?array $data = null, ?string $message = null, int $statusCode = 200)
    {
        $response = [
            'success' => true,
            'message' => $message ?? 'Success',
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $statusCode);
    }
}

if (!function_exists('errorResponse')) {
    /**
     * Helper function to generate error response.
     *
     * @param  string|null  $message
     * @param  int  $statusCode
     * @param  array|null  $data
     * @return \Illuminate\Http\JsonResponse
     */
    function errorResponse(?string $message = null, int $statusCode = 400, ?array $data = null)
    {
        $response = [
            'success' => false,
            'status_code' => $statusCode,
            'message' => $message ?? 'Error',
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $statusCode);
    }
}