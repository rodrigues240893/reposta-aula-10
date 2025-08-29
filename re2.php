<?php
// Definindo a time rafael
class Flamengo {
    public $time;
    public $clube;
    public $ano;

    // Construtor para inicializar o objeto
    public function __construct($time, $clube, $ano) {
        $this->time = $time;
        $this->clube= $clube;
        $this->ano = $ano;
    }

    // Método para exibir informações
    public function exibir() {
        echo "Rafael: {$this->time} {$this->clube} ({$this->ano})<br>";
    }
}

// Criando objetos (instâncias)
$Rafael = new Flamengo ("Rubro negro", "Flamengo", "200");



// Usando métodos
$Rafael->exibir();
?>