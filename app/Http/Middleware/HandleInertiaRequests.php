<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): string|null
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
   public function share(Request $request): array
{
    return [
        ...parent::share($request),

        'auth' => [
            'user' => $request->user(),
        ],

        // Notifications visibles dans le header
        'notifications' => function () use ($request) {

            if (!$request->user()) {
                return [];
            }

            // ADMIN → toutes les notifications non lues
            if ($request->user()->role === 'admin') {
                return \App\Models\Notification::whereNull('read_at')
                    ->latest()
                    ->limit(6)
                    ->get();
            }

            // USER → ses propres notifications + notifications globales envoyées par l'admin
            return \App\Models\Notification::where(function($q) use ($request) {
                    $q->where('user_id', $request->user()->id)
                      ->orWhere('type', 'global');
                })
                ->whereNull('read_at')
                ->latest()
                ->limit(10)
                ->get();
        },

          //  Ajout des flash messages
          'flash' => [
            'success' => fn () => $request->session()->get('flash.success'),
            'error'   => fn () => $request->session()->get('flash.error'),
            'warning' => fn () => $request->session()->get('flash.warning'),
        ],
    ];
}


}
