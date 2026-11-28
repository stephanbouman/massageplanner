<?php

namespace App\Http\Controllers\Client;

use App\Enums\Gender;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class StoreClientController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:clients'],
            'phone' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', Rule::enum(Gender::class)],
            'birth_date' => ['nullable', 'date'],
        ]);

        $client = new Client;
        $client->first_name = $request->first_name;
        $client->gender = $request->enum('gender', Gender::class);
        $client->last_name = $request->last_name;
        $client->phone = $request->phone;
        $client->email = $request->email;
        $client->birth_date = $request->date('birth_date');
        $client->save();

        return to_route('clients.index');
    }
}
