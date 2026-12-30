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

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Every page should show errors from Laravel's shared error bag, along with
 * any that it finds while loading.
 */
class ErrorMessagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Creates and logs in a user.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::create([
            'fullname' => 'Test User',
            'password' => 'hashed',
            'timezone' => 'UTC',
            'username' => 'testuser',
        ]));
    }

    /**
     * Returns the pages that show errors.
     *
     * @return array<string, array{string}>
     */
    public static function pageProvider(): array
    {
        return [
            'account password' => ['/password'],
            'bulk add'         => ['/items/bulk-add'],
            'history'          => ['/history'],
            'home'             => ['/'],
            'item edit'        => ['/items/edit'],
            'prioritize'       => ['/items/prioritize'],
            'section edit'     => ['/sections'],
        ];
    }

    /**
     * Errors from a form submission are shown after the redirect.
     */
    public function testErrorsAreShownAfterRedirect(): void
    {
        $this->followingRedirects()
            ->post('/', ['editButton' => 'Edit'])
            ->assertOk()
            ->assertSee('<div class="alert alert-danger">Please select one or more items to edit</div>', false);
    }

    /**
     * Errors found while loading a page don't replace earlier ones.
     *
     * @param string $url     A URL with an invalid value.
     * @param string $message The error for the invalid value.
     */
    #[DataProvider('invalidUrlProvider')]
    public function testPageErrorsAreAddedToSharedErrors(string $url, string $message): void
    {
        $this->withSharedError('Shared error')
            ->get($url)
            ->assertOk()
            ->assertSeeInOrder(['Shared error', $message]);
    }

    /**
     * Returns URLs that cause an error while the page loads.
     *
     * @return array<string, array{string, string}>
     */
    public static function invalidUrlProvider(): array
    {
        return [
            'history' => ['/history?view=nope', 'Invalid selector'],
            'home'    => ['/?filter_closed=nope', 'Invalid value for closed filter'],
        ];
    }

    /**
     * Every page shows errors from the shared error bag.
     *
     * @param string $url The URL to request.
     */
    #[DataProvider('pageProvider')]
    public function testSharedErrorsAreShown(string $url): void
    {
        $this->withSharedError('Shared <error>')
            ->get($url)
            ->assertOk()
            ->assertSee('<div class="alert alert-danger">Shared &lt;error&gt;</div>', false);
    }

    /**
     * No errors are shown when there aren't any.
     *
     * @param string $url The URL to request.
     */
    #[DataProvider('pageProvider')]
    public function testNoErrorsByDefault(string $url): void
    {
        $this->get($url)->assertOk()->assertDontSee('alert-danger');
    }

    /**
     * Adds an error to the session, in the format that Laravel stores the
     * shared error bag in between requests.
     *
     * @param string $message The error message.
     */
    private function withSharedError(string $message): static
    {
        return $this->withSession([
            'errors' => ['default' => ['format' => ':message', 'messages' => ['task' => [$message]]]],
        ]);
    }
}
