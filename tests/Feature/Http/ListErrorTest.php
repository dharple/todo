<?php

/**
 * This file is part of the TodoList package.
 *
 * (c) Doug Harple <dharple@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Tests\Feature\Http;

use App\Models\Item;
use App\Models\Section;
use App\Models\User;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\View;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * A list that fails to render should be an error, not an empty list.
 */
class ListErrorTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Creates and logs in a user with one open item.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $user = User::create([
            'fullname' => 'Test User',
            'password' => 'hashed',
            'timezone' => 'UTC',
            'username' => 'testuser',
        ]);

        $section = Section::create(['name' => 'Section', 'status' => 'Active', 'user_id' => $user->id]);

        Item::create([
            'priority'   => 5,
            'section_id' => $section->id,
            'status'     => 'Open',
            'task'       => 'Task',
            'user_id'    => $user->id,
        ]);

        $this->actingAs($user);
    }

    /**
     * Returns the templates used to render lists.
     *
     * @return array<string, array{string, string}>
     */
    public static function templateProvider(): array
    {
        return [
            'home section'       => ['/', 'partials.section.main'],
            'home wrapper'       => ['/', 'partials.list.wrapper'],
            'prioritize section' => ['/items/prioritize', 'partials.section.priority_editor'],
        ];
    }

    /**
     * Template errors are reported and result in an error page.
     *
     * @param string $url      The URL to request.
     * @param string $template The template that fails.
     *
     * @throws Exception
     */
    #[DataProvider('templateProvider')]
    public function testTemplateErrorsAreNotHidden(string $url, string $template): void
    {
        // The debug error page quotes source code, which could match below.
        config(['app.debug' => false]);

        Exceptions::fake();
        View::composer($template, fn () => throw new Exception('Template failed'));

        $this->get($url)->assertInternalServerError()->assertDontSee('No Items');

        Exceptions::assertReported(fn (Exception $e) => str_contains($e->getMessage(), 'Template failed'));
    }
}
