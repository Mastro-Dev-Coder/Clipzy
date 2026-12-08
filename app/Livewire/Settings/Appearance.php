<?php

namespace App\Livewire\Settings;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Impostazioni aspetto')]
#[Layout('components.layouts.settings')]
class Appearance extends Component
{
    public string $theme = 'dark';

    public function mount(): void
    {
        $this->theme = session('theme', 'dark');
    }

    public function updatedTheme(string $value): void
    {
        session(['theme' => $value]);
        $this->dispatch('theme-changed', theme: $value);
    }
}
