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
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\View;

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
        return empty($errors) ? $redirect : $redirect->withErrors($errors)->withInput();
    }

    /**
     * Adds any errors found while loading a page to the ones from the previous
     * request.  View::withErrors() on its own would replace them.
     *
     * @param View               $view   The view to add to.
     * @param array<int, string> $errors The errors to report, if any.
     */
    protected function viewWithErrors(View $view, array $errors): View
    {
        if (empty($errors)) {
            return $view;
        }

        $previous = session('errors');
        $messages = new MessageBag($previous instanceof ViewErrorBag ? $previous->getBag('default')->getMessages() : []);

        return $view->withErrors($messages->merge(new MessageBag(['page' => $errors])));
    }
}
