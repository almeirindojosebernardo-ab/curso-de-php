 <?php
 class Pessoa
 {
    protected int $nome;
    protected string $idade;
    private string $bilheteDeIdentidade;


    public function __construct(string $nome, int $idade, string $bilheteDeIdentidade)
    {
        $this->nome = $nome;
        $this->idade = $idade;
        $this->bilheteDeIdentidade = $bilheteDeIdentidade;
    }
    //Getters
    function getBilhete(): string
    {
        return $this->bilheteDeIdentidade;

    }
    
    //Setters
    function setBilhete(string $bi): void 
    {
        $this->bilheteDeIdentidade = $bi;
    }
    
    public function exibirDados():void
    {

    }
 }