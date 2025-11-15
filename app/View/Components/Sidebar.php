<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Sidebar extends Component
{
    public $items;

    /**
     * Create a new component instance.
     * Accepts an array of items or builds defaults.
     */
    public function __construct($items = null)
    {
        if ($items && is_array($items)) {
            $this->items = $items;
            return;
        }

        // default items
        $this->items = [
            ['label' => 'Panel Principal', 'route' => 'panel.principal', 'icon' => '📊'],
            ['label' => 'Ventas', 'route' => 'ventas.index', 'icon' => '💰'],
            ['label' => 'Clientes', 'route' => 'clientes.index', 'icon' => '👥'],
            ['label' => 'Reportes', 'route' => 'reportes.index', 'icon' => '📈'],
            ['label' => 'Ganadores', 'route' => 'ganadores.index', 'icon' => '🏆'],
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.sidebar');
    }
}
