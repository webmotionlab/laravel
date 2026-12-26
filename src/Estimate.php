<?php

namespace WebMotionLab;

use Illuminate\Contracts\View\View;
use Livewire\Component;

final class Estimate extends Component
{
    public string $quantity = '1';
    public ?int $total = null;

    public function calculate(): void
    {
        $this->total = null;
        $data = $this->validate(['quantity' => 'required|integer|between:1,20']);
        $this->total = 12 * (int) $data['quantity'];
    }

    public function render(): View
    {
        return view('lab::estimate');
    }
}
