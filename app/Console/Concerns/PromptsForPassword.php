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

namespace App\Console\Concerns;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * Prompts for a new password on the console, and validates it.
 */
trait PromptsForPassword
{
    /**
     * Prompts for a new password, and reports any validation errors.
     *
     * @return ?string The password, or null if it was not valid.
     */
    protected function promptForPassword(): ?string
    {
        $password = (string) $this->secret('Set password to');
        $confirm  = (string) $this->secret('Confirm password');

        $validator = Validator::make([
            'password'              => $password,
            'password_confirmation' => $confirm,
        ], [
            'password' => ['bail', 'required', 'string', 'confirmed', Password::defaults()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return null;
        }

        return $password;
    }
}
