<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_homepage_is_rendered(): void
    {
        $response = $this->get('/');

        $response->assertOk()->assertSee('ArchHire');
    }

    public function test_every_migrated_page_is_rendered_by_laravel(): void
    {
        $pages = File::allFiles(resource_path('views/legacy/views'));

        $this->assertCount(37, $pages);

        foreach ($pages as $page) {
            $relativePath = str_replace('\\', '/', $page->getRelativePathname());
            [$area, $filename] = explode('/', $relativePath, 2);
            $pageName = substr($filename, 0, -4);

            if (in_array($area, ['admin', 'candidate', 'employer'], true)) {
                $this->actingAs(User::factory()->create(['role' => $area, 'status' => 'active']));
            }

            $this->get("/views/{$area}/{$pageName}.php")->assertOk();
        }
    }
}
