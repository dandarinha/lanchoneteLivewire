<?php

namespace App\Livewire;

use App\Models\Pedido;
use App\Models\Produto;
use Livewire\Component;

class PedidoEdit extends Component
{
    public $produto_id;
    public $pedido_id;
    public $data_hora;
    public $pedido_cliente;
    public $valor_total;
    public $valor_desconto;
    public $forma_pagamento;
    public $produtos_pedido;

    public function mount($id)
    {
        $pedido = Pedido::find($id);
        if($pedido==null){
            session()->flash('Erro', 'Pedido Não Encontrado');
        }
        $produto = Produto::find($pedido->produto_id);
        if($produto==null){
            session()->flash('Erro', 'Produto Não Encontrado');
        }

        

        $this->pedido_id = $pedido->id;
        $this->produto_id = $pedido->produto_id;
        $this->data_hora = $pedido->data_hora;
        $this->pedido_cliente = $pedido->pedido_cliente;
        $this->valor_total = $pedido->valor_total;
        $this->forma_pagamento = $pedido->forma_pagamento;
        $this->produtos_pedido = $pedido->produtos_pedido;


    }

       public function update(){
        $pedido = Pedido::find($this->pedidoId);
        $pedido->data_hora = $this->data_hora;
        $pedido->pedido_cliente = $this-> pedido_cliente;
        $pedido->valor_total = $this->valor_total;
        $pedido->forma_pagamento = $this->forma_pagamento;
        $pedido->produtos_pedido = $this->produtos_pedido;
        $pedido->update();

        session()->flash('Success', 'Atualizado');
        return redirect()->route('pedido.index');
    }

        public function delete(){
        $pedido = Pedido::find($this->pedidoId);
        $pedido->delete();

        session()->flash('Success', 'Excluído');
        return redirect()->route('pedido.index');
    }


    public function render()
    {
        return view('livewire.pedido-edit');
    }
}
