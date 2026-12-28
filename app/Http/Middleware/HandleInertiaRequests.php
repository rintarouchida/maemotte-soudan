<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * @var string
     */
    protected $rootView = 'app';

    /**
     * 全画面で共通して使う値。
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'office' => [
                'name' => config('consultation.office.name'),
                'phone' => config('consultation.office.phone'),
            ],
        ];
    }
}
