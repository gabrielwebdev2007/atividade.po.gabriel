<?php
//atributos
class Motorista {
    private string $nome;
    private string $cpf;
    private int $validadeCnh;
//métado construtor
    public function __construct($nome, $cpf, $validadeCnh) {
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->validadeCnh = $validadeCnh;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getValidadeCnh() {
        return $this->validadeCnh;
    }
}
//atributos
class Veiculo {
    private string $modelo;
    private float $capacidadeTanque;
    private float $combustivelAtual;
//métado construtor
    public function __construct($modelo, $capacidadeTanque, $combustivelAtual) {
        $this->modelo = $modelo;
        $this->capacidadeTanque = $capacidadeTanque;
        $this->combustivelAtual = $combustivelAtual;
    }

    public function getModelo() {
        return $this->modelo;
    }

    public function getCombustivelAtual() {
        return $this->combustivelAtual;
    }
}
//atributos
class Viagem {
    private string $destino;
    private float $distanciaTotal;
//métado construtor
    public function __construct($destino, $distanciaTotal) {
        $this->destino = $destino;
        $this->distanciaTotal = $distanciaTotal;
    }

    // Método Getter 
    public function getDestino() {
        return $this->destino;
    }

    public function getDistanciaTotal() {
        return $this->distanciaTotal;
    }
}

//Objetos

$motorista1 = new Motorista("João Silva", "123.456.789-00", 2026);
$motorista2 = new Motorista("José Souza", "987.654.321-11", 2022); // CNH Vencida

$caminhao = new Veiculo("Volvo FH", 500, 300);

//Teste 1: CNH Vencida
echo "### Teste 1: Motorista com CNH vencida ###<br>";

$anoAtual = 2024;
$viagem1 = new Viagem("São Paulo", 400);

if ($motorista2->getValidadeCnh() < $anoAtual) {
    
    echo "Erro: Não é possível realizar a viagem para " . $viagem1->getDestino() . ". A CNH do motorista " . $motorista2->getNome() . " está vencida!<br>";
} else {
    echo "Viagem para " . $viagem1->getDestino() . " criada com sucesso!<br>";
}

echo "<br>------------------------------------<br><br>";
// Teste 2: Viagem Válida 
echo "### Teste 2: Viagem válida ###<br>";

$viagem2 = new Viagem("Rio de Janeiro", 450);

if ($motorista1->getValidadeCnh() >= $anoAtual) {
    echo "Iniciando viagem para " . $viagem2->getDestino() . " com o veículo " . $caminhao->getModelo() . " e o motorista " . $motorista1->getNome() . ".<br>";
    echo "Combustível disponível: " . $caminhao->getCombustivelAtual() . " litros.";
} else {
    echo "Erro na validação do motorista.";
}

?>