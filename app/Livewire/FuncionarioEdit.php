<?php

namespace App\Livewire;

use App\Models\Funcionario;
use Livewire\Component;

class FuncionarioEdit extends Component
{
    public $funcionarioId;
    public $nome;
    public $cpf;
    public $email;
    public $senha;

    public function mount($id)
    {
        $funcionario = Funcionario::find($id);
        $this->funcionarioId = $funcionario->id;
        $this->nome = $funcionario->nome;
        $this->cpf = $funcionario->cpf;
        $this->email = $funcionario->email;
        $this->senha = $funcionario->senha;
    }

        public function update(){
        $funcionario = Funcionario::find($this->funcionarioId);
        $funcionario->nome = $this->nome;
        $funcionario->cpf = $this->cpf;
        $funcionario->email = $this->email;
        $funcionario->senha = $this->senha;
        $funcionario->update();

        session()->flash('Success', 'Atualizado');
        return redirect()->route('funcionario.index');
    }

    public function delete(){
        $cliente = Funcionario::find($this->funcionarioId);
        $cliente->delete();

        session()->flash('Success', 'Excluido');
        return redirect()->route('funcionario.index');
    }

    public function render()
    {
        return view('livewire.funcionario-edit');
    }
}
