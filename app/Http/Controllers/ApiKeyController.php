<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ApiKeyController extends Controller
{
    public function index(Request $request): Response
    {
        $apiKeys = ApiKey::where('user_id', $request->user()->id)->latest()->get();

        return Inertia::render('API/Index', ['apiKeys' => $apiKeys]);
    }

    public function create(): Response
    {
        return Inertia::render('API/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        ApiKey::create([
            'user_id' => $request->user()->id,
            'name' => $data['name'],
        ]);

        return redirect()->route('api-keys.index');
    }

    public function edit(Request $request, ApiKey $apiKey): Response
    {
        abort_unless($apiKey->user_id === $request->user()->id, 403);

        return Inertia::render('API/Edit', ['apiKey' => $apiKey]);
    }

    public function update(Request $request, ApiKey $apiKey): RedirectResponse
    {
        abort_unless($apiKey->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $apiKey->update($data);

        return redirect()->route('api-keys.index');
    }

    public function destroy(Request $request, ApiKey $apiKey): RedirectResponse
    {
        abort_unless($apiKey->user_id === $request->user()->id, 403);

        $apiKey->delete();

        return redirect()->route('api-keys.index');
    }
}
