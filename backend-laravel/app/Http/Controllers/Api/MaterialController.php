<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\JsonResponse;

class MaterialController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Material::where('activo', true)->get());
    }

    public function show(Material $material): JsonResponse
    {
        return response()->json($material);
    }
}
