<?php

namespace Tests\Unit;

use App\Contracts\DocumentRepositoryInterface;
use App\DTOs\DocumentFileCreateDTO;
use App\DTOs\DocumentFolderCreateDTO;
use App\Models\Document;
use App\Services\DocumentService;
use App\Services\FileService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\UploadedFile;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use Tests\TestCase;

class DocumentServiceTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var DocumentRepositoryInterface&MockInterface */
    private $documentRepository;
    /** @var FileService&MockInterface */
    private $fileService;
    private DocumentService $documentService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->documentRepository = Mockery::mock(DocumentRepositoryInterface::class);
        $this->fileService = Mockery::mock(FileService::class);
        $this->documentService = new DocumentService($this->documentRepository, $this->fileService);
    }

    public function test_get_by_department(): void
    {
        $collection = new EloquentCollection([]);

        $this->documentRepository
            ->shouldReceive('getByDepartmentAndParent')
            ->once()
            ->with(1, null)
            ->andReturn($collection);

        $this->assertSame($collection, $this->documentService->getByDepartment(1));
    }

    public function test_get_all(): void
    {
        $collection = new EloquentCollection([]);

        $this->documentRepository
            ->shouldReceive('getAllByDepartment')
            ->once()
            ->with(3)
            ->andReturn($collection);

        $this->assertSame($collection, $this->documentService->getAll(3));
    }

    public function test_get_folder_tree_builds_tree(): void
    {
        $parent = (object) ['id' => 1, 'name' => 'Parent', 'parent_id' => null];
        $child = (object) ['id' => 2, 'name' => 'Child', 'parent_id' => 1];
        $sibling = (object) ['id' => 3, 'name' => 'Sibling', 'parent_id' => null];

        $this->documentRepository
            ->shouldReceive('getFoldersByDepartment')
            ->once()
            ->with(5)
            ->andReturn(new EloquentCollection([$parent, $child, $sibling]));

        $tree = $this->documentService->getFolderTree(5);

        $this->assertCount(2, $tree);

        $parentNode = collect($tree)->firstWhere('label', 'Parent');
        $this->assertNotNull($parentNode);
        $this->assertCount(1, $parentNode['children']);
        $this->assertSame('Child', $parentNode['children'][0]['label']);
    }

    public function test_create_folder_uses_repository(): void
    {
        $document = new Document();
        $dto = DocumentFolderCreateDTO::fromArray(['department_id' => 1, 'name' => 'New Folder']);

        $this->documentRepository
            ->shouldReceive('createDocument')
            ->once()
            ->with([
                'department_id' => 1,
                'parent_id' => null,
                'name' => 'New Folder',
                'type' => 'folder',
            ])
            ->andReturn($document);

        $this->assertSame($document, $this->documentService->createFolder($dto));
    }

    public function test_create_file_attaches_media(): void
    {
        $document = new Document();
        $file = UploadedFile::fake()->create('file.pdf', 10, 'application/pdf');
        $dto = DocumentFileCreateDTO::fromArray(['department_id' => 2, 'name' => 'Doc'], $file);

        $this->documentRepository
            ->shouldReceive('createDocument')
            ->once()
            ->with([
                'department_id' => 2,
                'parent_id' => null,
                'name' => 'Doc',
                'type' => 'file',
            ])
            ->andReturn($document);

        $this->fileService
            ->shouldReceive('attachFileToDocument')
            ->once()
            ->with($document, $file);

        $this->assertSame($document, $this->documentService->createFile($dto));
    }

    public function test_delete_returns_false_when_document_missing(): void
    {
        $this->documentRepository
            ->shouldReceive('findById')
            ->once()
            ->with(10)
            ->andReturn(null);

        $this->assertFalse($this->documentService->delete(10));
    }

    public function test_delete_clears_media_and_deletes_document(): void
    {
        $document = Mockery::mock(Document::class)->makePartial();
        $document->shouldReceive('getAttribute')->andReturnUsing(fn ($key) => $key === 'id' ? 7 : null);
        $document->shouldReceive('clearMediaCollection')->once()->with('files');
        $document->shouldReceive('delete')->once()->andReturn(true);

        $this->documentRepository
            ->shouldReceive('findById')
            ->once()
            ->with(7)
            ->andReturn($document);

        $this->documentRepository
            ->shouldReceive('getChildren')
            ->once()
            ->with(7)
            ->andReturn(new EloquentCollection([]));

        $this->assertTrue($this->documentService->delete(7));
    }
}
