<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('services.index');
    }

    public function show(string $slug): View
    {
        $service = config("site.services.{$slug}");

        abort_if($service === null, 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $service,
        ]);
    }
}
