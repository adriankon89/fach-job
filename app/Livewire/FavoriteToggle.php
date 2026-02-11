<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Job;
use Livewire\Component;

final class FavoriteToggle extends Component
{
    public Job $job;
    public bool $isFavorited;

    public function mount(Job $job): void
    {
        $this->job = $job;
        $this->isFavorited = auth()->check() && auth()->user()->favorites()->where('job_offer_id', $job->id)->exists();
    }

    public function toggleFavorite(): void
    {
        if (!auth()->check()) {
            return;
        }

        $user = auth()->user();

        if ($this->isFavorited) {
            $user->favorites()->detach($this->job->id);
            $this->isFavorited = false;
        } else {
            $user->favorites()->attach($this->job->id);
            $this->isFavorited = true;
        }
    }

    public function render()
    {
        return view('livewire.favorite-toggle');
    }
}