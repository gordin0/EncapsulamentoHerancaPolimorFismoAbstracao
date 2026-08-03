
<!-- exercicio1 -->
<?php
class Usuario {
    private $nome;
    private $email;

    public function __construct($nome, $email) {
        $this->nome = $nome;
        $this->email = $email;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function exibirDados() {
        echo "Nome: " . $this->nome . "\n";
        echo "Email: " . $this->email . "\n";
    }
}

class Administrador extends Usuario {
    private $nivelAcesso;

    public function __construct($nome, $email, $nivelAcesso) {
        parent::__construct($nome, $email);
        $this->nivelAcesso = $nivelAcesso;
    }

    public function getNivelAcesso() {
        return $this->nivelAcesso;
    }

    public function setNivelAcesso($nivelAcesso) {
        $this->nivelAcesso = $nivelAcesso;
    }

    public function exibirDados() {
        parent::exibirDados();
        echo "Nível de Acesso: " . $this->nivelAcesso . "\n";
    }
}

// Programa principal
$admin = new Administrador("João Silva", "joao@empresa.com", "Básico");
$admin->setNivelAcesso("Admin");
$admin->exibirDados();
?>




<!-- exercico2 -->
<?php
class Produto {
    protected $nome;
    protected $preco;

    public function __construct($nome, $preco) {
        $this->nome = $nome;
        $this->preco = $preco;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getPreco() {
        return $this->preco;
    }

    public function setPreco($preco) {
        $this->preco = $preco;
    }

    public function mostrarProduto() {
        echo "Produto: " . $this->nome . "\n";
        echo "Preço: R$ " . number_format($this->preco, 2, ',', '.') . "\n";
    }
}

class Notebook extends Produto {
    private $memoriaRAM;

    public function __construct($nome, $preco, $memoriaRAM) {
        parent::__construct($nome, $preco);
        $this->memoriaRAM = $memoriaRAM;
    }

    public function getMemoriaRAM() {
        return $this->memoriaRAM;
    }

    public function setMemoriaRAM($memoriaRAM) {
        $this->memoriaRAM = $memoriaRAM;
    }

    public function mostrarProduto() {
        parent::mostrarProduto();
        echo "Memória RAM: " . $this->memoriaRAM . " GB\n";
    }
}

// Programa principal
$notebook = new Notebook("Dell Inspiron", 3500.00, 8);
$notebook->setMemoriaRAM(16);
$notebook->mostrarProduto();
?>




<!-- exercicio3 -->
<?php
class Funcionario {
    private $nome;
    private $salario;

    public function __construct($nome, $salario) {
        $this->nome = $nome;
        $this->salario = $salario;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getSalario() {
        return $this->salario;
    }

    public function setSalario($salario) {
        $this->salario = $salario;
    }

    public function mostrarFuncionario() {
        echo "Nome: " . $this->nome . "\n";
        echo "Salário: R$ " . number_format($this->salario, 2, ',', '.') . "\n";
    }
}

class Desenvolvedor extends Funcionario {
    private $linguagemPrincipal;

    public function __construct($nome, $salario, $linguagemPrincipal) {
        parent::__construct($nome, $salario);
        $this->linguagemPrincipal = $linguagemPrincipal;
    }

    public function getLinguagemPrincipal() {
        return $this->linguagemPrincipal;
    }

    public function setLinguagemPrincipal($linguagemPrincipal) {
        $this->linguagemPrincipal = $linguagemPrincipal;
    }

    public function mostrarFuncionario() {
        parent::mostrarFuncionario();
        echo "Linguagem Principal: " . $this->linguagemPrincipal . "\n";
    }
}

// Programa principal
$dev = new Desenvolvedor("Maria Santos", 5000.00, "PHP");
$dev->setSalario(5500.00);
$dev->mostrarFuncionario();
?>





<!-- exercicio4 -->
<?php
class Pessoa {
    protected $nome;
    protected $idade;

    public function __construct($nome, $idade) {
        $this->nome = $nome;
        $this->idade = $idade;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getIdade() {
        return $this->idade;
    }

    public function setIdade($idade) {
        $this->idade = $idade;
    }

    public function apresentar() {
        echo "Nome: " . $this->nome . "\n";
        echo "Idade: " . $this->idade . " anos\n";
    }
}

class Aluno extends Pessoa {
    private $curso;

    public function __construct($nome, $idade, $curso) {
        parent::__construct($nome, $idade);
        $this->curso = $curso;
    }

    public function getCurso() {
        return $this->curso;
    }

    public function setCurso($curso) {
        $this->curso = $curso;
    }

    public function apresentar() {
        parent::apresentar();
        echo "Curso: " . $this->curso . "\n";
    }
}

// Programa principal
$aluno = new Aluno("Pedro Oliveira", 20, "Engenharia de Software");
$aluno->setIdade(21);
$aluno->apresentar();
?>




