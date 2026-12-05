<?php
//Reutilizando o código da primeira classe feita para usar com modificadores de acesso
class Caneta
{
    public $modelo;
    public $cor;
    private $ponta;
    protected $carga;
    protected $tampada;

    public function rabiscar()
    {

        if ($this->tampada == true) {
            echo "<p>ERRO: Eu não posso rabiscar</p>";
        } else {

            echo "<p>Posso Rabiscar</p>";
        }
    }

    private  function tampar()
    {
        $this->tampada = true;
    }

    private function destampar()
    {
        $this->tampada = false;
    }

    //Testando a função para realmente ver se eu entendi
    function metadinha()
    {
        echo "<p>Se decida meu filho</p>";
    }
}
