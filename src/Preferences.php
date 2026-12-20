<?php

namespace WebMotionLab;

use Illuminate\Contracts\View\View;
use Livewire\Component;

final class Preferences extends Component
{
    public string $digest = 'weekly';

    public function mount(): void
    {
        $this->digest = session('lab.digest', 'weekly');
    }

    public function save(): void
    {
        $this->validate(['digest' => 'required|in:daily,weekly,off']);
        session(['lab.digest' => $this->digest]);
        $this->dispatch('digest-updated', digest: $this->digest);
    }

    public function render(): View
    {
        return view('lab::preferences');
    }
}
