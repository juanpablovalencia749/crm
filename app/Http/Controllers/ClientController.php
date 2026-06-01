<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->clients()->withCount('contacts');

        if ($request->filled('search')) {
            $query->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('company_name', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('state')) {
            $query->where('state', $request->state);
        }

        return $query->orderBy('name')->get();
    }

    public function show(Request $request, Client $client)
    {
        $this->authorizeClient($request, $client);

        return $client->loadCount('contacts');
    }

    public function store(StoreClientRequest $request)
    {
        $client = $request->user()->clients()->create($request->validated());

        return response()->json($client, 201);
    }

    public function update(UpdateClientRequest $request, Client $client)
    {
        $this->authorizeClient($request, $client);

        $client->update($request->validated());

        return response()->json($client);
    }

    public function destroy(Request $request, Client $client)
    {
        $this->authorizeClient($request, $client);

        $client->delete();

        return response()->noContent();
    }

    protected function authorizeClient(Request $request, Client $client): void
    {
        if ($client->user_id !== $request->user()->id) {
            abort(404);
        }
    }
}
