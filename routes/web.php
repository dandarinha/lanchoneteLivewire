<?php


use Illuminate\Support\Facades\Route;
use App\Livewire\ClienteCreate;
use App\Livewire\ClienteEdit;
use App\Livewire\ClienteIndex;
use App\Livewire\FuncionarioCreate;
use App\Livewire\FuncionarioEdit;
use App\Livewire\FuncionarioIndex;
use App\Livewire\PedidoCreate;
use App\Livewire\PedidoEdit;
use App\Livewire\PedidoIndex;
use App\Livewire\ProdutoCreate;
use App\Livewire\ProdutoEdit;
use App\Livewire\ProdutoIndex;

Route::get('cliente/create', ClienteCreate::class)->name('cliente.create');
Route::get('cliente', ClienteIndex::class)->name('cliente.index');
Route::get('cliente/edit/{id}', ClienteEdit::class)->name('cliente.edit');

Route::get('funcionario/create', FuncionarioCreate::class)->name('funcionario.create');
Route::get('funcionario', FuncionarioIndex::class)->name('funcionario.index');
Route::get('funcionario/edit/{id}', FuncionarioEdit::class)->name('funcionario.edit');

Route::get('pedido/create', PedidoCreate::class)->name('pedido.create');
Route::get('pedido', PedidoIndex::class)->name('pedido.index');
Route::get('pedido/edit/{id}', PedidoEdit::class)->name('pedido.edit');

Route::get('produto/create', ProdutoCreate::class)->name('produto.create');
Route::get('produto', ProdutoIndex::class)->name('produto.index');
Route::get('produto/edit/{id}', ProdutoEdit::class)->name('produto.edit');
