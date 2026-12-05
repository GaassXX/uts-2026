<?php

namespace App\Livewire;

use App\Support\PortfolioData;
use Livewire\Component;
use Livewire\WithPagination;

class ProjectPage extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilterStatus(): void { $this->resetPage(); }

    public function render()
    {
        $projects = PortfolioData::paginateProjects($this->search, $this->filterStatus, 9);

        return view('livewire.project-page', compact('projects'))
            ->layout('layouts.app');
    }
}
