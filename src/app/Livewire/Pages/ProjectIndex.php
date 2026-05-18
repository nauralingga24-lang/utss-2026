<?php

namespace App\Livewire\Pages;

use App\Models\Project;
use Livewire\Component;

class ProjectIndex extends Component
{
    public function render()
    {
        return view('livewire.pages.project-index', [
            'projects' => Project::query()
                ->orderBy('sort_order')
                ->latest()
                ->get(),
        ])->layout('components.layouts.portfolio', [
            'title' => 'Showcase Project',
        ]);
    }
}