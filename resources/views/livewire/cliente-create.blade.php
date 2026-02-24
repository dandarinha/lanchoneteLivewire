<div class="mt-5">
    <div class="card">
        <h5 class="card-header">Cadastro de Clientes</h5>
        <div class="body">
            <form wire:submit.prevent="store">
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" class="form-control" wire:model="nome" name="nome" id="nome" placeholder="Insira seu nome">
                </div>

                <div class="mb-3">
                    <label for="endereco" class="form-label">Endereço</label>
                    <input type="text" class="form-control" wire:model="endereco" name="endereco" id="endereco"
                    placeholder="Insira seu endereço">
                </div>

                <div class="mb-3">
                    <label for="telefone" class="form-label">Telefone</label>
                    <input type="text" class="form-control" wire:model="telefone" name="telefone" id="telefone" placeholder="Insira seu telefone">
                </div>


                <div class="mb-3">
                    <button type="submit" class="btn btn-success">Salvar</button>
                </div>

            </form>
        </div>
    </div>
    
</div>