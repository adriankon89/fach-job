<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Job;
use App\Models\User;

final class FavoriteService
{
    public function toggleFavorite(User $user, Job $job): void
    {
        if ($user->favorites()->where('job_offer_id', $job->id)->exists()) {
            $user->favorites()->detach($job->id);
        } else {
            $user->favorites()->attach($job->id);
        }
    }
}