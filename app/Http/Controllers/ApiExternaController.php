<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;

class ApiExternaController extends Controller
{
    public function consumir(Request $request)
    {
        $url = 'https://api.remeplus.com/api/lista-de-productos';

        $response = Http::get($url);

        if (!$response->successful()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al consumir la API externa',
                'code' => $response->status()
            ], $response->status());
        }

        // Obtener todos los productos
        $productos = collect($response->json());

        // Obtener página actual desde la request (por defecto 1)
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        // Número de productos por página
        $perPage = 10;

        // Cortar los productos de acuerdo a la página
        $currentPageItems = $productos->slice(($currentPage - 1) * $perPage, $perPage)->values();

        // Crear el paginador
        $paginador = new LengthAwarePaginator(
            $currentPageItems,
            $productos->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Devolver respuesta paginada en JSON
        return response()->json([
            'status' => 'ok',
            'total' => $paginador->total(),
            'current_page' => $paginador->currentPage(),
            'last_page' => $paginador->lastPage(),
            'per_page' => $paginador->perPage(),
            'data' => $paginador->items()
        ]);
    }
}
