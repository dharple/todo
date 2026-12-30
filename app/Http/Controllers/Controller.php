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

use Illuminate\Http\RedirectResponse;

/**
 * Base controller class.
 */
abstract class Controller
{
    /**
     * Adds any errors to a redirect, along with the submitted input, so that
     * the form can be filled in again.
     *
     * @param RedirectResponse   $redirect The redirect to add to.
     * @param array<int, string> $errors   The errors to report, if any.
     */
    protected function redirectWithErrors(RedirectResponse $redirect, array $errors): RedirectResponse
    {
        $redirect->with('controller_errors', $errors);

        return empty($errors) ? $redirect : $redirect->withInput();
    }
}
