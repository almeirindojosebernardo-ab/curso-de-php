<?php

class Pessoa
{
    // Atributos
    protected string $nome;
    public int $idade;
    public string $genero;
    public float $altura;
    private string $bilheteDeIdentidade;

    function __construct(string $nome)
    {
        $this->nome = $nome;
    }

    // Getter do nome (protected não é acessível de fora)
    function getNome(): string
    {
        return $this->nome;
    }

    // Setters: modificam
    function setBilheteDeIdentidade(string $bi): void
    {
        $this->bilheteDeIdentidade = $bi;
    }
    function setIdade(int $idade): void 
    {
        $this->idade = $idade;
    }

    // Getters: acedem
    function getBilheteDeIdentidade(): string
    {
        return $this->bilheteDeIdentidade;
    }
    function getIdade() : int 
    {
        return $this->idade;
    }

}

class Funcionario extends Pessoa
{
    public string $cargo;
    public string $departamento;
    public string $horaDeEntrada;
    public string $horaDeSaida;

    public function apresentar(): void
    {
        // $this->nome funciona aqui porque é protected e esta classe herda
        echo "{$this->nome} é {$this->cargo} no departamento {$this->departamento}" . PHP_EOL;
    }
}

class Programador extends Pessoa
{
    public string $linkGitHub;
    public string $nivel;
    public string $stackBuilder;
}

$pessoa = new Pessoa("Almeirindo");
$pessoa->setIdade(20);
$pessoa->genero = "Masculino";
$pessoa->altura = 1.87;
$pessoa->setBilheteDeIdentidade("000000000XX000"); // valor fictício

echo "Nome: " . $pessoa->getNome() . PHP_EOL;
echo "Idade: {$pessoa->idade} anos" . PHP_EOL;
echo "Género: {$pessoa->genero}" . PHP_EOL;
echo "Altura: {$pessoa->altura} m" . PHP_EOL;
echo "BI: " . $pessoa->getBilheteDeIdentidade() . PHP_EOL;

// Herança em ação
$func = new Funcionario("Maria");
$func->cargo = "Analista";
$func->departamento = "TI";
$func->apresentar();