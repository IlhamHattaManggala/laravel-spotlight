<?php

declare(strict_types=1);

namespace Manggala\Spotlight\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Manggala\Spotlight\Facades\Spotlight;

final class SpotlightMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (class_exists(Inertia::class)) {
            Inertia::share([
                'spotlight' => function () use ($request) {
                    $user = $request->user();
                    $commands = Spotlight::getCommandsForUser($user);

                    return [
                        'commands' => $commands->map(fn ($cmd) => $cmd->toArray())->values()->toArray(),
                        'config' => config('spotlight.keybinding'),
                        'ui' => config('spotlight.ui'),
                    ];
                },
            ]);
        }

        return $next($request);
    }
}
