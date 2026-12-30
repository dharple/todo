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
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Tests for logging in.
 */
class LoginTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'secret';

    private const USERNAME = 'known';

    /**
     * Creates a user.
     */
    protected function setUp(): void
    {
        parent::setUp();

        User::create([
            'fullname' => 'Test User',
            'password' => Hash::make(self::PASSWORD),
            'timezone' => 'UTC',
            'username' => self::USERNAME,
        ]);
    }

    /**
     * Returns passwords that should be rejected, and the expected error.
     *
     * @return array<string, array{mixed, string}>
     */
    public static function invalidPasswordProvider(): array
    {
        return [
            'array'                       => [['x'], 'The password field must be a string.'],
            'array of the right password' => [[self::PASSWORD], 'The password field must be a string.'],
            'empty'                       => ['', 'The password field is required.'],
            'wrong'                       => ['wrong', 'Invalid credentials.'],
        ];
    }

    /**
     * Pads failed logins for unknown emails, which skip the password check, so
     * that they take as long as those for known emails.
     */
    public function testFailedLoginsArePadded(): void
    {
        $start = hrtime(true);
        $this->post('/login', ['username' => 'unknown', 'password' => 'wrong'])
            ->assertSessionHasErrors('username');

        $this->assertGreaterThanOrEqual(500, (hrtime(true) - $start) / 1e6);
    }

    /**
     * Rejects bad passwords the same way for known and unknown usernames, so
     * that the response doesn't reveal which exist.
     *
     * @param mixed  $password The password to submit.
     * @param string $message  The expected error.
     */
    #[DataProvider('invalidPasswordProvider')]
    public function testInvalidPasswordDoesNotRevealUsers(mixed $password, string $message): void
    {
        foreach ([self::USERNAME, 'unknown'] as $username) {
            $response = $this->post('/login', ['username' => $username, 'password' => $password]);

            $response->assertRedirect(route('login'));
            $this->assertSame(['username' => $username], session()->getOldInput());
            $this->followRedirects($response)->assertOk()
                ->assertSee($message)
                ->assertSeeHtml('value="' . $username . '"');
        }

        $this->assertGuest();
    }

    /**
     * Still accepts passwords that predate the current password rules.
     */
    public function testLogsInWithShortPassword(): void
    {
        $this->post('/login', ['username' => self::USERNAME, 'password' => self::PASSWORD])
            ->assertRedirect(route('index'));

        $this->assertAuthenticated();
    }

    /**
     * Rejects an array in place of the username, even with the right password,
     * since it would avoid the limit on attempts per username.
     */
    public function testNonStringUsernameIsRejected(): void
    {
        $response = $this->post('/login', ['username' => [self::USERNAME], 'password' => self::PASSWORD]);

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->followRedirects($response)->assertOk()->assertSee('The username field must be a string.');
    }
}
