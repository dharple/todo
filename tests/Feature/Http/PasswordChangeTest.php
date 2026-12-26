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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Tests for changing a password on the website.
 */
class PasswordChangeTest extends TestCase
{
    use RefreshDatabase;

    private const CURRENT = 'current password';
    private const LEAKED = 'a leaked password';
    private const VALID = 'a perfectly fine password';

    /**
     * The authenticated user for requests.
     */
    private User $user;

    /**
     * Creates a user, and fakes the data leak service.
     */
    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        Http::fake([
            'api.pwnedpasswords.com/*' => Http::response(substr(strtoupper(sha1(self::LEAKED)), 5) . ':42'),
        ]);

        $this->user = User::create([
            'fullname' => 'Test User',
            'password' => Hash::make(self::CURRENT),
            'timezone' => 'UTC',
            'username' => 'testuser',
        ]);
    }

    /**
     * Submits the password form.
     *
     * @param array<string, mixed> $input Fields that differ from a valid submission.
     */
    private function change(array $input = []): TestResponse
    {
        return $this->actingAs($this->user)->post('/password', [
            'current_password'      => self::CURRENT,
            'password'              => self::VALID,
            'password_confirmation' => self::VALID,
            ...$input,
        ]);
    }

    /**
     * Returns submissions that should be rejected.
     *
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function invalidProvider(): array
    {
        return [
            'array as current password' => [
                ['current_password' => ['x']],
                'The current password field must be a string.',
            ],
            'array as new password' => [
                ['password' => ['x'], 'password_confirmation' => ['x']],
                'The new password field must be a string.',
            ],
            'leaked' => [
                ['password' => self::LEAKED, 'password_confirmation' => self::LEAKED],
                'The given new password has appeared in a data leak.',
            ],
            'mismatched confirmation' => [
                ['password_confirmation' => 'something else entirely'],
                'The new password field confirmation does not match.',
            ],
            'missing new password' => [
                ['password' => '', 'password_confirmation' => ''],
                'The new password field is required.',
            ],
            'too short' => [
                ['password' => 'fourteen chars', 'password_confirmation' => 'fourteen chars'],
                'The new password field must be at least 15 characters.',
            ],
            'wrong current password' => [
                ['current_password' => 'wrong'],
                'The password is incorrect.',
            ],
        ];
    }

    /**
     * Changes the password, and keeps the user logged in.
     */
    public function testChangesPassword(): void
    {
        $this->change()->assertRedirect(route('index'))->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check(self::VALID, $this->user->fresh()->getPassword()));
        $this->get('/')->assertOk();
    }

    /**
     * Rejects invalid submissions, and shows why on the password page.
     *
     * @param array<string, mixed> $input   Fields that differ from a valid submission.
     * @param string               $message The expected error.
     */
    #[DataProvider('invalidProvider')]
    public function testRejectsInvalidSubmission(array $input, string $message): void
    {
        $response = $this->change($input);

        $response->assertRedirect(route('password'));
        $this->assertTrue(Hash::check(self::CURRENT, $this->user->fresh()->getPassword()));
        $this->assertSame([], session()->getOldInput());
        $this->followRedirects($response)->assertOk()->assertSee($message);
    }

    /**
     * Limits guesses at the current password, per user, even if a later guess
     * is right.
     */
    public function testThrottlesGuesses(): void
    {
        for ($i = 1; $i <= config('custom.throttling.password_change.maxAttempts'); $i++) {
            $this->change(['current_password' => 'wrong'])
                ->assertSessionHasErrors(['current_password' => 'The password is incorrect.']);
        }

        $response = $this->change();
        $response->assertRedirect(route('password'));
        $this->followRedirects($response)->assertOk()->assertSee('Too many attempts');
        $this->assertTrue(Hash::check(self::CURRENT, $this->user->fresh()->getPassword()));

        $this->user = User::create([
            'fullname' => 'Other User',
            'password' => Hash::make(self::CURRENT),
            'timezone' => 'UTC',
            'username' => 'otheruser',
        ]);
        $this->flushSession();

        $this->change()->assertRedirect(route('index'))->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check(self::VALID, $this->user->fresh()->getPassword()));
    }

    /**
     * Keeps spaces around the password, since the login form does too.
     */
    public function testKeepsSurroundingSpaces(): void
    {
        $password = ' ' . self::VALID . ' ';

        $this->change(['password' => $password, 'password_confirmation' => $password])
            ->assertRedirect(route('index'));

        $this->assertTrue(Hash::check($password, $this->user->fresh()->getPassword()));
    }
}
