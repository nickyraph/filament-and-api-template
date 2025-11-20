<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

trait HasJsonResponses
{
    public function format(string $message = 'Success', mixed $data = [], array $errors = [], int $status = 200): JsonResponse
    {
        $pagination = [
            'currentPage' => null,
            'lastPage' => null,
            'perPage' => null,
            'total' => null,
            'links' => [],

        ];

        if (! is_array($data) && ($data?->resource instanceof LengthAwarePaginator || $data instanceof LengthAwarePaginator)) {
            $paginator = $data->resource;
            $pagination = [
                'currentPage' => $paginator->currentPage(),
                'lastPage' => $paginator->lastPage(),
                'perPage' => $paginator->perPage(),
                'total' => $paginator->total(),
                'links' => $paginator->links(),
            ];
        }

        return response()->json(
            data: [
                'message' => $message,
                'data' => $data,
                'errors' => $errors,
                'pagination' => $pagination,
            ],
            status: $status,
            headers: [
                'Content-Type' => 'application/json',
            ]
        );
    }
}
