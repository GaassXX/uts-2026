<?php

namespace App\Livewire;

use App\Support\PortfolioData;
use Livewire\Component;

class AboutPage extends Component
{
    public function render()
    {
        $profile = PortfolioData::profile();
        $experiences = PortfolioData::experiences();

        return view('livewire.about-page', compact('profile', 'experiences'))
            ->layout('layouts.app');
    }
}
