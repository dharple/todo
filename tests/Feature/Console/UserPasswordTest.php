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

namespace Tests\Feature\Console;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Tests for the console commands that set a password.
 */
class UserPasswordTest extends TestCase
{
    use RefreshDatabase;

    private const VALID = 'a perfectly fine password';

    /**
     * Fakes the data leak service.
     */
    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        Http::fake(['api.pwnedpasswords.com/*' => Http::response('')]);
    }

    /**
     * Adds a user, then changes their password.
     */
    public function testAddsUserAndChangesPassword(): void
    {
        $this->artisan('user:add', ['username' => 'testuser'])
            ->expectsQuestion('Set password to', self::VALID)
            ->expectsQuestion('Confirm password', self::VALID)
            ->assertSuccessful()
            ->run();

        $this->assertTrue(Hash::check(self::VALID, User::firstOrFail()->getPassword()));

        $this->artisan('user:password', ['username' => 'testuser'])
            ->expectsQuestion('Set password to', self::VALID . '!')
            ->expectsQuestion('Confirm password', self::VALID . '!')
            ->assertSuccessful()
            ->run();

        $this->assertTrue(Hash::check(self::VALID . '!', User::firstOrFail()->getPassword()));
    }

    /**
     * Rejects a password that does not match its confirmation.
     */
    public function testRejectsMismatchedConfirmation(): void
    {
        $this->artisan('user:add', ['username' => 'testuser'])
            ->expectsQuestion('Set password to', self::VALID)
            ->expectsQuestion('Confirm password', 'something else entirely')
            ->expectsOutput('The password field confirmation does not match.')
            ->assertFailed()
            ->run();

        $this->assertSame(0, User::count());
    }

    /**
     * Rejects a password that is too short.
     */
    public function testRejectsShortPassword(): void
    {
        $this->artisan('user:add', ['username' => 'testuser'])
            ->expectsQuestion('Set password to', 'short')
            ->expectsQuestion('Confirm password', 'short')
            ->expectsOutput('The password field must be at least 15 characters.')
            ->assertFailed()
            ->run();

        $this->assertSame(0, User::count());
    }
}
