<?php

namespace WebMotionLab;

use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Component;

final class Preferences extends Component
{
    private const OPTIONS = ['daily', 'weekly', 'off'];

    public string $digest = 'weekly';

    public function mount(): void
    {
        $this->digest = $this->stored() ?? 'weekly';
    }

    public function save(): void
    {
        $this->validate(['digest' => ['required', Rule::in(self::OPTIONS)]]);
        session(['lab.digest' => $this->digest]);
        $this->dispatch('digest-updated', digest: $this->digest);
    }

    public function render(): View
    {
        return view('lab::preferences', ['saved' => $this->stored()]);
    }

    // The host app shares this session key, so ignore values the form cannot show.
    private function stored(): ?string
    {
        $value = session('lab.digest');

        return in_array($value, self::OPTIONS, true) ? $value : null;
    }
}
