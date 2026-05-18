<?php

namespace App\Livewire\Pages;

use App\Models\Project;
use Livewire\Component;

class ProjectShow extends Component
{
    public Project $project;

    public function mount(string $slug): void
    {
        $this->project = Project::query()
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function render()
    {
        return view('livewire.pages.project-show')
            ->layout('components.layouts.portfolio', [
                'title' => $this->project->title,
            ]);
    }
}