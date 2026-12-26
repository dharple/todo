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

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Validates a password change.
 *
 * The field names match the ones that Laravel never trims or flashes to the
 * session.
 */
class PasswordRequest extends FormRequest
{
    /**
     * The route to redirect to if validation fails.
     *
     * @var string
     */
    protected $redirectRoute = 'password';

    /**
     * Returns the names to use for fields in error messages.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'password' => 'new password',
        ];
    }

    /**
     * Returns the validation rules for the request.
     *
     * @return array<string, array<int, Password|string>>
     */
    public function rules(): array
    {
        return [
            'current_password' => ['bail', 'required', 'string', 'current_password'],
            'password'         => ['bail', 'required', 'string', 'confirmed', Password::defaults()],
        ];
    }
}
