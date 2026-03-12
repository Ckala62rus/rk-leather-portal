<?php

namespace App\Http\Controllers\Inertia;

use App\Http\Controllers\Controller;
use App\Models\PhonebookGroup;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PhonebookGroupController extends Controller
{
    public function index(Request $request): Response
    {
        $groups = PhonebookGroup::query()
            ->with(['company', 'members'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $groupsData = $groups->map(function ($g) {
            return [
                'id' => $g->id,
                'name' => $g->name,
                'phone' => $g->phone,
                'description' => $g->description,
                'company' => $g->company ? ['id' => $g->company->id, 'name' => $g->company->name] : null,
                'members' => $g->members->map(fn ($m) => [
                    'position' => $m->position,
                    'phone' => $m->phone,
                ])->values()->all(),
            ];
        })->values()->all();

        return Inertia::render('PhonebookGroup', [
            'groups' => $groupsData,
        ]);
    }
}
