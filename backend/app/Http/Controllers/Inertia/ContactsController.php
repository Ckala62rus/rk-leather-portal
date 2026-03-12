<?php

namespace App\Http\Controllers\Inertia;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Department;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class ContactsController extends Controller
{
    public function index(Request $request): Response
    {
        $departments = Department::query()
            ->orderBy('sort_order')
            ->get(['id', 'name']);

        $departmentId = $request->get('department');
        $activeTab = $request->get('tab', 'contacts');
        $parentId = $request->get('parent');
        $contacts = collect();
        $documents = collect();

        $selectedDepartment = $departmentId
            ? Department::query()->find($departmentId)
            : $departments->first();

        if ($selectedDepartment) {
            if ($activeTab === 'documents') {
                $documents = Document::query()
                    ->where('department_id', $selectedDepartment->id)
                    ->when($parentId, fn($q) => $q->where('parent_id', $parentId), fn($q) => $q->whereNull('parent_id'))
                    ->orderBy('sort_order')
                    ->get(['id', 'name', 'type', 'description']);

                if (Schema::hasTable('media')) {
                    $documents = $documents->map(function ($document) {
                        $media = $document->getFirstMedia('files');
                        return [
                            'id' => $document->id,
                            'name' => $document->name,
                            'type' => $document->type,
                            'parent_id' => $document->parent_id,
                            'description' => $document->description,
                            'file' => $media ? [
                                'url' => $media->getUrl(),
                                'mime_type' => $media->mime_type,
                                'extension' => $media->extension,
                                'name' => $media->name,
                                'size' => $media->size,
                            ] : null,
                        ];
                    });
                }
            } else {
                $contacts = Contact::query()
                    ->where('department_id', $selectedDepartment->id)
                    ->orderBy('sort_order')
                    ->get(['id', 'full_name', 'position', 'email', 'phone']);
            }
        }

        return Inertia::render('Contacts', [
            'departments' => $departments,
            'selectedDepartment' => $selectedDepartment,
            'contacts' => $contacts,
            'documents' => $documents,
            'activeTab' => $activeTab,
            'parentId' => $parentId,
        ]);
    }
}
