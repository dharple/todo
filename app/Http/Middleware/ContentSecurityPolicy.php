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

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds the configured Content-Security-Policy header to web responses.
 */
class ContentSecurityPolicy
{
    /**
     * Joins directive names and their sources into a policy string.
     *
     * @param array<string, list<string>> $directives Directive names mapped to their sources.
     */
    private function buildPolicy(array $directives): string
    {
        $parts = [];
        foreach ($directives as $name => $sources) {
            $parts[] = trim($name . ' ' . implode(' ', $sources));
        }

        return implode('; ', $parts);
    }

    /**
     * Sets the policy header, or its report-only variant, on the response.
     *
     * @param Request $request The incoming request.
     * @param Closure $next    The next handler in the pipeline.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // A fresh nonce on every response allows the layout's script and
        // stylesheet tags, which read it from Vite::cspNonce(), so it has to be
        // set before the page renders.
        $nonce = Vite::useCspNonce(base64_encode(random_bytes(16)));

        $response = $next($request);

        $directives = (array) config('custom.csp.directives', []);

        foreach (['script-src', 'style-src'] as $name) {
            if (isset($directives[$name])) {
                $directives[$name][] = "'nonce-" . $nonce . "'";
            }
        }

        $policy = $this->buildPolicy($directives);
        if ($policy === '') {
            return $response;
        }

        $header = 'Content-Security-Policy';
        if (config('custom.csp.report_only')) {
            $header .= '-Report-Only';
        }

        $response->headers->set($header, $policy);

        return $response;
    }
}
