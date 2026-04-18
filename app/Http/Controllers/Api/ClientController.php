<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use App\Services\T24Service;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    protected $t24Service;

    public function __construct(T24Service $t24Service)
    {
        $this->t24Service = $t24Service;
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            // 'search' => 'nullable|string',
            'page' => 'nullable|integer',
            'per_page' => 'nullable|integer|max:100',
        ]);
        $clients = Client::query()->paginate($validated['per_page'] ?? 15, ['*'], 'page', $validated['page'] ?? 1);

        return ClientResource::collection($clients);
    }

    public function getClientDetails($id)
    {
        $client = Client::with(['comptes.transactions', 'credits'])
            ->where('id', $id)
            ->orWhere('numero_client', $id)
            ->first();

        if (! $client) {
            return response()->json(['message' => 'Client not found'], 404);
        }

        return response()->json($client);
    }

    public function show($id)
    {
        $client = Client::where('id_client', $id)->firstOrFail();

        return new ClientResource($client);
    }

    public function syncFromT24(Client $client)
    {
        $remote = $this->t24Service->fetchClient($client->numero_client);

        $client->update([
            'nom' => $remote['last_name'] ?? $client->nom,
            'prenom' => $remote['first_name'] ?? $client->prenom,
            'cin' => $remote['id_number'] ?? $client->cin,
            'date_naissance' => $remote['birth_date'] ?? $client->date_naissance,
            'telephone' => $remote['phone'] ?? $client->telephone,
            'email' => $remote['email'] ?? $client->email,
            'adresse' => $remote['address'] ?? $client->adresse,
            'type_client' => $remote['client_type'] ?? $client->type_client,
        ]);

        return new ClientResource($client);
    }
}
