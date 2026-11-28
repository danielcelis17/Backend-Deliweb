<?php

namespace App\Livewire;

use Livewire\Component;

class Filter extends Component
{
    public $family_id;

    public $options;

    public function render()
    {
        return view('families.show', compact('family'));
    }
}