<?php

namespace App\Livewire\Pages;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Livewire\Component;

class HomePage extends Component
{
    public function render()
    {
        return view('livewire.pages.home-page', [
            'profile' => Profile::query()->active()->latest()->first(),
            'skills' => Skill::query()
                ->visible()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
            'featuredProjects' => Project::query()
                ->featured()
                ->orderBy('sort_order')
                ->latest()
                ->take(3)
                ->get(),
        ])->layout('components.layouts.portfolio', [
            'title' => 'Home',
        ]);
    }
}