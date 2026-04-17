<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class ApiController extends Controller
{
    public function getClients()
    {
        $response = Http::get('http://localhost:3000/api/clients');

        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json([
            'error' => 'API not reachable'
        ], 500);
    }
}