<?php

namespace App\Livewire;

use App\Models\Pedido;
use Livewire\Component;

class PedidoIndex extends Component
{
    public function render()
    {
        $pedidos = Pedido::all();
        return view('livewire.pedido-index');
    }
}
