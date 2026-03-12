<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\DepartmentServiceInterface;
use App\Contracts\DocumentServiceInterface;
use App\DTOs\DocumentFileCreateDTO;
use App\DTOs\DocumentFolderCreateDTO;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class DocumentsPageController extends AdminController
{
    public function __construct(
        private readonly DocumentServiceInterface $documentService,
        private readonly DepartmentServiceInterface $departmentService
    ) {
        parent::__construct();
    }

    public function index(Request $request): Response
    {
        $user = $request->user();
        $isAdmin = $user?->isAdministrator() ?? false;
        $userDepartmentId = $user?->department_id;

        $departmentId = $request->get('department');
        $parentId = $request->get('parent');
        $folderTree = [];

        // Явный запрос «все подразделения» (админ сбросил фильтр)
        if ($departmentId === 'all') {
            $departmentId = null;
        }
        // Если отдел не выбран в запросе и не «все», но у пользователя назначен отдел — по умолчанию показываем только его
        elseif ($departmentId === null && $userDepartmentId !== null) {
            $departmentId = (string) $userDepartmentId;
        }

        $documents = collect();
        $allDocuments = collect();
        if ($isAdmin) {
            if ($departmentId) {
                $documents = $this->documentService->getByDepartment((int) $departmentId, $parentId ? (int) $parentId : null);
                $allDocuments = $this->documentService->getAll((int) $departmentId);
                $folderTree = $this->documentService->getFolderTree((int) $departmentId);
            } else {
                $allDocuments = $this->documentService->getAll();
                $documents = $allDocuments->whereNull('parent_id')->values();
            }
        } else {
            // Обычный пользователь: видит только свой отдел
            if (!$userDepartmentId) {
                // Нет привязки отдела — документов не показываем
                $documents = collect();
                $allDocuments = collect();
            } else {
                $departmentId = (string) $userDepartmentId;
                $documents = $this->documentService->getByDepartment($userDepartmentId, $parentId ? (int) $parentId : null);
                $allDocuments = $this->documentService->getAll($userDepartmentId);
                $folderTree = $this->documentService->getFolderTree($userDepartmentId);
            }
        }

        if (Schema::hasTable('media')) {
            $documents->load('department');
            $allDocuments->load('department');
            $mapDocument = function ($document) {
                $media = $document->getFirstMedia('files');
                return [
                    'id' => $document->id,
                    'name' => $document->name,
                    'type' => $document->type,
                    'parent_id' => $document->parent_id,
                    'department_id' => $document->department_id,
                    'department_name' => $document->department?->name ?? '—',
                    'file' => $media ? [
                        'url' => $media->getUrl(),
                        'mime_type' => $media->mime_type,
                        'extension' => $media->extension,
                        'name' => $media->name,
                    ] : null,
                ];
            };

            $documents = $documents->map($mapDocument);
            $allDocuments = $allDocuments->map($mapDocument);
        }

        return Inertia::render('Admin/Documents/Index', [
            'departments' => $this->departmentService->getAllDepartments()->map(function ($dept) {
                return [
                    'id' => $dept->id,
                    'name' => $dept->name,
                ];
            }),
            'documents' => $documents,
            'allDocuments' => $allDocuments,
            'selectedDepartmentId' => $departmentId,
            'showAllDepartments' => $isAdmin && $departmentId === null,
            'parentId' => $parentId,
            'folderTree' => $folderTree,
            'currentUserDepartmentId' => $userDepartmentId,
            'isAdmin' => $isAdmin,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $isAdmin = $user?->isAdministrator() ?? false;
        $userDepartmentId = $user?->department_id;

        $data = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'parent_id' => ['nullable', 'integer', 'exists:documents,id'],
            'type' => ['required', 'in:folder,file'],
            'name' => ['required', 'string', 'max:255'],
            'file' => ['nullable', 'file', 'max:51200'],
        ]);

        if (!$isAdmin) {
            if (!$userDepartmentId) {
                abort(403, 'Нет привязки к подразделению');
            }
            if ((int) $data['department_id'] !== (int) $userDepartmentId) {
                abort(403, 'Нет прав на работу с этим подразделением');
            }
        }

        if ($data['type'] === 'folder') {
            $dto = DocumentFolderCreateDTO::fromArray($data);
            $this->documentService->createFolder($dto);
        } else {
            if (!$request->hasFile('file')) {
                return redirect()->back()->withErrors(['file' => 'Файл обязателен для загрузки']);
            }

            $dto = DocumentFileCreateDTO::fromArray($data, $request->file('file'));
            $this->documentService->createFile($dto);
        }

        return redirect()->back();
    }

    public function destroy(int $document): RedirectResponse
    {
        $user = request()->user();
        $isAdmin = $user?->isAdministrator() ?? false;
        $userDepartmentId = $user?->department_id;

        if (!$isAdmin && $userDepartmentId) {
            // Проверяем принадлежность документа отделу пользователя через репозиторий
            $doc = app(\App\Contracts\DocumentRepositoryInterface::class)->findById($document);
            if ($doc && (int) $doc->department_id !== (int) $userDepartmentId) {
                abort(403, 'Нет прав на удаление документа другого подразделения');
            }
        }

        $this->documentService->delete($document);

        return redirect()->back();
    }
}
