<?php

interface ContatoRepositoryInterface
{
    public function listar(): array;               // array de Contato
    public function buscarPorId(int $id): ?Contato; // retorna Contato ou null
    public function inserir(Contato $contato): bool; // retorna true se inserido com sucesso, false caso contrário
    public function atualizar(Contato $contato): bool; // retorna true se atualizado com sucesso, false caso contrário
    public function excluir(int $id): bool; // retorna true se excluído com sucesso, false caso contrário
}
