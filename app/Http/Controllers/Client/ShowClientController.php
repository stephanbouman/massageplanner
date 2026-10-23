<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\AppointmentResource;
use App\Http\Resources\ClientResource;
use App\Http\Resources\CommentResource;
use App\Models\Client;

class ShowClientController extends Controller
{
    public function __invoke(Client $client)
    {
        $upcomingAppointments = $client
            ->appointments()
            ->where('date', '>', now()->subDay())
            ->orderByDesc('date')
            ->get();

        $historicAppointments = $client
            ->appointments()
            ->where('date', '<=', now()->subDay())
            ->orderByDesc('date')
            ->get();

        $comments = $client
            ->comments()
            ->orderByDesc('created_at')
            ->get();

        return inertia('Client/Show', [
            'client' => ClientResource::make($client),
            'comments' => CommentResource::collection($comments),
            'upcoming_appointments' => AppointmentResource::collection($upcomingAppointments),
            'historic_appointments' => AppointmentResource::collection($historicAppointments),
        ]);
    }
}
