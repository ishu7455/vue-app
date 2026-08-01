<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
{
    $menus = collect(config('sidebar'))
        ->map(function ($menu) {

            $menu['title'] = __('sidebar.' . $menu['key']);

            if (isset($menu['children'])) {

                $menu['children'] = collect($menu['children'])
                    ->map(function ($child) {

                        $child['title'] =
                            __('sidebar.' . $child['key']);

                        return $child;
                    })
                    ->toArray();
            }

            return $menu;
        });

    return array_merge(parent::share($request), [
        'menus' => $menus,
        'flash' => [
            'message' => $request->session()->get('message'),
        ],
        'translations' => [
        'app_name' => __('sidebar.app_name'),
        'search' => __('sidebar.search'),
        'home' => __('sidebar.home'),
        'contact' => __('sidebar.contact'),
        'name' => __('name'),
        'email' => __('sidebar.email'),
        'password' => __('sidebar.password'),
        'user_create' => __('sidebar.user_create'),
    ]
    ]);
}
}
