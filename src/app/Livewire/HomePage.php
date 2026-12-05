<?php

namespace App\Livewire;

use App\Support\PortfolioData;
use Livewire\Component;

class HomePage extends Component
{
    public function render()
    {
        $profile     = PortfolioData::profile();
        $projects    = PortfolioData::featuredProjects(3);
        $experiences = PortfolioData::experiences();

        return view('livewire.home-page', compact('profile', 'projects', 'experiences'))
            ->layout('layouts.app');
    }
}
