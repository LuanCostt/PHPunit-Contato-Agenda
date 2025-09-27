<?php
$amigos = [
    ['nome' => 'Luan', 'telefone' => '1111-1111', 'email' => 'luan@email.com', 'tipo' => 'Amigo'],
    ['nome' => 'Juan', 'telefone' => '2222-2222', 'email' => 'juanpedro@email.com', 'tipo' => 'Colega'],
    ['nome' => 'Pedro', 'telefone' => '3333-3333', 'email' => 'pedro@email.com', 'tipo' => 'Profissional'],
];

foreach ($amigos as $amigo) {
    $descricao = match ($amigo['tipo']) {
        'Amigo' => 'Este é um amigo próximo',
        'Colega' => 'Este é um colega de trabalho',
        'Profissional' => 'Este é um contato profissional',
        default => 'Tipo desconhecido',
    };

    echo "{$amigo['nome']} ({$amigo['tipo']}): $descricao<br>";
}
?>