<?php

class Contato
{
    private string $nome;
    private string $telefone;
    private string $email;
    private string $tipo;

    public function IniContato(string $nome, string $telefone, string $email, string $tipo): void
    {
        $this->nome = $nome;
        $this->telefone = $telefone;
        $this->email = $email;
        $this->tipo = $tipo;
    }

    public function exibirDados(): void
    {
        echo "Nome: {$this->nome}\n";
        echo "Telefone: {$this->telefone}\n";
        echo "Email: {$this->email}\n";
        echo "Tipo: {$this->tipo}\n";
    }

    public function Tipo(): string
    {
        return $this->tipo;
    }
}
?>