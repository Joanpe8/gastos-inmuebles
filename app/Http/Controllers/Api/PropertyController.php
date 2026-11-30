<?php

namespace App\Http\Controllers\Api;

use App\Application\Commands\CreateProperty\CreatePropertyCommand;
use App\Application\Commands\CreateProperty\CreatePropertyHandler;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePropertyRequest;
use Illuminate\Http\JsonResponse;

class PropertyController extends Controller
{
    public function store(
        StorePropertyRequest $request,
        CreatePropertyHandler $handler
    ): JsonResponse {
        $property = $handler->handle(
            new CreatePropertyCommand(
                $request->validated('cadastral_reference'),
                $request->validated('address'),
            )
        );

        return response()->json([
            'data' => [
                'id' => $property->id,
                'cadastral_reference' => $property->cadastral_reference,
                'address' => $property->address,
                'created_at' => $property->created_at,
            ],
        ], 201);
    }
}
