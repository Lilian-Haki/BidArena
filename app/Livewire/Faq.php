<?php

namespace App\Livewire;

use Livewire\Component;

class Faq extends Component
{
    public ?int $openIndex = 0;

    public function toggle(int $index): void
    {
        $this->openIndex = $this->openIndex === $index ? null : $index;
    }

    public function render()
    {
        return view('livewire.pages.faq');
    }
}
