<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/ContatoAgenda.php';

class ContatoAgendaTest extends TestCase
{
    public function testTipoLuan()
    {
        $contato = new Contato();
        $contato->IniContato("Luan", "1111-1111", "luan@email.com", "Amigo");

        $this->assertEquals("Amigo", $contato->Tipo());
    }

    public function testTipoJuan()
    {
        $contato = new Contato();
        $contato->IniContato("Juan", "2222-2222", "juan@email.com", "Colega");

        $this->assertEquals("Colega", $contato->Tipo());
    }

    public function testTipoPedro()
    {
        $contato = new Contato();
        $contato->IniContato("Pedro", "3333-3333", "pedro@email.com", "Profissional");

        $this->assertEquals("Profissional", $contato->Tipo());
    }
}
?>