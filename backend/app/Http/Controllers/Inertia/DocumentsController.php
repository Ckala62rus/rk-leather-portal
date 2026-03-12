<?php

namespace App\Http\Controllers\Inertia;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DocumentsController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route('contacts', [
            'department' => $request->get('department'),
            'tab' => 'documents',
        ]);
    }

    public function files(Request $request): Response
    {
        return Inertia::render('Documents/Files');
    }
}
