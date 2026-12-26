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

namespace App\Console\Commands;

use App\Console\Concerns\PromptsForPassword;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

/**
 * Changes a user's password.
 */
#[Description("Changes a user's password")]
#[Signature('user:password {username : User whose password is to be changed}')]
class UserPasswordCommand extends Command
{
    use PromptsForPassword;

    /**
     * Executes the command.
     */
    public function handle(): int
    {
        $username = (string) $this->argument('username');

        $password = $this->promptForPassword();

        if ($password === null) {
            return self::FAILURE;
        }

        $user = User::where('username', $username)->first();

        if ($user === null) {
            $this->error(sprintf('User "%s" not found', $username));
            return self::FAILURE;
        }

        $user->setPassword(Hash::make($password))->save();

        $this->info('User updated');

        return self::SUCCESS;
    }
}
