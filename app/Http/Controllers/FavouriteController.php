<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Job;
use App\Services\FavoriteService;
use Illuminate\Http\RedirectResponse;

final class FavouriteController extends Controller
{
    public function __construct(
        private FavoriteService $favoriteService
    ) {
    }

    public function favorite(Job $job): RedirectResponse
    {
        $user = auth()->user();

        $this->favoriteService->toggleFavorite($user, $job);

        return back();
    }
}
