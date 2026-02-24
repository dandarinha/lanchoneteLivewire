<?php

namespace App\Livewire;

use App\Models\Pedido;
use Livewire\Component;

class PedidoCreate extends Component
{
    public $pedido_id;
    public $produto_id;
    public $data_hora;
    public $cliente_id;
    public $quantidade;
    public $valor_total;
    public $valor_desconto;
    public $itens_pedido;
    public $forma_pagamento;
    public $produtos_pedido;

    public function store()
    {
        Pedido::create([
        'produto_id'=>$this->produto_id,
        'data_hora' => $this->data_hora,
        'cliente_id' => $this->cliente_id,
        'quantidade' => $this->quantidade,
        'valor_total' => $this->valor_total,
        'status'=> $this->status,
        'valor_desconto' => $this->valor_desconto,
        'forma_pagamento' => $this->forma_pagamento,
        ]);

        session()->flash('Success', 'Cadastrado');
        return redirect()->route('pedido.index');
    }

    public function render()
    {
        return view('livewire.pedido-create');
    }
}
