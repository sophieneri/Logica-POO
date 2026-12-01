<?php

class Data
{
    public $dia;
    public $mes;
    public $ano;

    public function __construct($dia, $mes, $ano)
    {
        if (checkdate($mes, $dia, $ano)) {
            $this->dia = $dia;
            $this->mes = $mes;
            $this->ano = $ano;
        } else {
            echo "Data inválida!";
        }
    }

    public function formatar()
    {
        return sprintf("%02d/%02d/%04d", $this->dia, $this->mes, $this->ano);
    }
}

// Criando uma data
$data = new Data(1, 12, 2026);

// Exibindo a data
echo $data->formatar();

?>