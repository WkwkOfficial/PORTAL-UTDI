<?php

namespace App\Http\Controllers;

use App\Services\PortalPayload;

class HomeController extends Controller
{
    public function index(PortalPayload $portal)
    {
        $payload = $portal->build();

        return view('home', [
            'categoriesPayload' => $payload['categories'],
            'serviceCardsPayload' => $payload['cards'],
            'announcements' => $payload['announcements'],
        ]);
    }
}
