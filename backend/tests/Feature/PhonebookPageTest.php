<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Phonebook;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Тесты публичной страницы /phonebook. */
class PhonebookPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'Laravel User', 'slug' => 'laravel-user']);
    }

    public function test_phonebook_page_loads_with_items(): void
    {
        $company = Company::create(['name' => 'ООО Рога', 'sort_order' => 0]);
        Phonebook::create([
            'full_name' => 'Иванов И.И.',
            'position' => 'Директор',
            'phone' => '123',
            'company_id' => $company->id,
        ]);

        $response = $this->get('/phonebook');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Phonebook')
            ->has('items', 1)
            ->where('items.0.full_name', 'Иванов И.И.')
            ->where('items.0.company_name', 'ООО Рога')
        );
    }

    public function test_phonebook_page_loads_empty(): void
    {
        $response = $this->get('/phonebook');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Phonebook')
            ->has('items', 0)
        );
    }
}
