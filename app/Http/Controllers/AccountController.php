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

namespace App\Http\Controllers;

use App\Http\Requests\PasswordRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Handles the user account settings page.
 */
class AccountController extends Controller
{
    /**
     * Handles the account settings form submission.
     *
     * @param Request $request The current HTTP request.
     */
    public function accountPost(Request $request): RedirectResponse
    {
        $user = Auth::user();
        assert($user instanceof User);

        $errors = [];

        try {
            $user->setFullname((string) $request->input('fullname', ''));
            $user->setTimezone((string) $request->input('timezone', ''));
            $user->save();
        } catch (\Exception $e) {
            $errors[] = sprintf('Failed to update user information: %s', $e->getMessage());
        }

        return $this->redirectWithErrors(redirect()->route('index'), $errors);
    }

    /**
     * Draws the password editor.
     *
     * @param Request $request The current HTTP request.
     */
    public function password(Request $request): View
    {
        $user = Auth::user();
        assert($user instanceof User);

        return view('password', [
            'user' => $user,
        ]);
    }

    /**
     * Handles the password edit submission.
     *
     * @param PasswordRequest $request The validated password change request.
     */
    public function passwordPost(PasswordRequest $request): RedirectResponse
    {
        $user = Auth::user();
        assert($user instanceof User);

        $user->setPassword(Hash::make($request->string('password')->toString()))->save();

        $request->session()->regenerate(true);

        return redirect()->route('index');
    }
}
