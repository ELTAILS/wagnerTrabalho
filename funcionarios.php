<?php 
    require_once "./classes/Funcionario.php";

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        // Quando enviar o o cadastro esse if vai ser executado para executar o codigo
        $funcionario = new Funcionario();
        // Coleta de dados
        $nome = trim($_POST['nome'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $senha = trim($_POST['senha'] ?? '');
        $cpf = trim($_POST['cpf'] ?? '');
        
        if(!$nome || !$email || strlen($senha) < 6 || strlen($cpf) !== 11){
            echo "Dados invalidos";
        }

        if($funcionario->acharEmail($email)){
            echo "Email Já cadastrado!";
        }

        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $funcionario->cadastrarFuncionario($nome,$email,$senha_hash,$cpf);

    }

    $nome = 'Cadastro de funcionarios';
    include_once "./layout/header.php";

?>

<main>
    <h1 class="text-center mt-4">Cadastrar de funcionario</h1>
    <form method="POST">
        <label><i class="fa-solid fa-user"></i>Nome:</label>
        <input type="text" name="nome" required><br>
        <label><i class="fa-solid fa-at"></i>Email:</label>
        <input type="email" name="email" required><br>
        <label><i class="fa-solid fa-lock"></i></i>Senha:</label>
        <input type="password" name="senha" minlength="6" required><br>
        <label><i class="fa-solid fa-book" ></i>CPF:</label>
        <input type="text" name="cpf" minlength="11" maxlength="11" required><br>
        <button type="submit">Cadastrar funcionario</button>
    </form>
</main>

<?php include_once "./layout/footer.php" ?>