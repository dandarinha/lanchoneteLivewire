<?php

namespace App\Livewire;

use App\Models\Cliente;
use Livewire\Component;

class ClienteEdit extends Component
{
    public $clienteId;
    public $nome;
    public $endereco;
    public $telefone;
    public $cpf;
    public $email;
    public $senha;

    public function mount($id)
    {
        $cliente = Cliente::find($id);
        $this->clienteId = $cliente->id;
        $this->nome = $cliente->nome;
        $this->endereco = $cliente->endereco;
        $this->telefone = $cliente->telefone;
        $this->cpf = $cliente->cpf;
        $this->email = $cliente->email;
        $this->senha = $cliente->senha;
    }

    public function update(){
        $cliente = Cliente::find($this->clienteId);
        $cliente->nome = $this->nome;
        $cliente->endereco = $this-> endereco;
        $cliente->telefone = $this->telefone;
        $cliente->cpf = $this->cpf;
        $cliente->email = $this->email;
        $cliente->senha = $this->senha;
        $cliente->update();

        session()->flash('Success', 'Atualizado');
        return redirect()->route('cliente.index');
    }

    public function delete(){
        $cliente = Cliente::find($this->clienteId);
        $cliente->delete();

        session()->flash('Success', 'Excluído');
        return redirect()->route('cliente.index');
    }

    public function render()
    {
        return view('livewire.cliente-edit');
    }
}
