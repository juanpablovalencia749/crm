<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Models\Client;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index(Request $request, Client $client)
    {
        $this->authorizeClient($request, $client);

        $contacts = $client->contacts()->orderBy('name')->get()->map(function ($contact) use ($client) {
            return array_merge($contact->toArray(), [
                'is_primary' => $client->primary_contact_id === $contact->id,
            ]);
        });

        return response()->json($contacts);
    }

    public function store(StoreContactRequest $request, Client $client)
    {
        $this->authorizeClient($request, $client);

        $contact = DB::transaction(function () use ($request, $client) {
            $attributes = array_merge($request->validated(), [
                'user_id' => $request->user()->id,
            ]);

            $contact = $client->contacts()->create($attributes);

            if ($request->boolean('is_primary')) {
                $client->update(['primary_contact_id' => $contact->id]);
            }

            return $contact;
        });

        return response()->json(array_merge($contact->toArray(), [
            'is_primary' => $client->primary_contact_id === $contact->id,
        ]), 201);
    }

    public function show(Request $request, Contact $contact)
    {
        $this->authorizeContact($request, $contact);

        return response()->json(array_merge($contact->toArray(), [
            'is_primary' => $contact->client->primary_contact_id === $contact->id,
        ]));
    }

    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $this->authorizeContact($request, $contact);

        $contact = DB::transaction(function () use ($request, $contact) {
            $contact->update($request->validated());

            if ($request->boolean('is_primary')) {
                $contact->client->update(['primary_contact_id' => $contact->id]);
            } elseif ($contact->client->primary_contact_id === $contact->id) {
                $contact->client->update(['primary_contact_id' => null]);
            }

            return $contact;
        });

        return response()->json(array_merge($contact->toArray(), [
            'is_primary' => $contact->client->primary_contact_id === $contact->id,
        ]));
    }

    public function destroy(Request $request, Contact $contact)
    {
        $this->authorizeContact($request, $contact);

        if ($contact->client->primary_contact_id === $contact->id) {
            $contact->client->update(['primary_contact_id' => null]);
        }

        $contact->delete();

        return response()->noContent();
    }

    protected function authorizeClient(Request $request, Client $client): void
    {
        if ($client->user_id !== $request->user()->id) {
            abort(404);
        }
    }

    protected function authorizeContact(Request $request, Contact $contact): void
    {
        if ($contact->client->user_id !== $request->user()->id) {
            abort(404);
        }
    }
}
