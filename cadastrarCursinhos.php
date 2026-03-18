<?php
    $nome = 'Nossos cursinhos';
    include_once "./layout/header.php";
    include_once "./classes/Cursinho.php";

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $criarCursinho = new Cursinho;

        $nome = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $preco = filter_var($_POST['preco'] ?? null,FILTER_VALIDATE_FLOAT);
        $professor = trim($_POST['professor'] ?? '');
        $duracao = filter_var($_POST['duracao'] ?? null, FILTER_VALIDATE_INT);

        //Verificar string
        if($nome === '' || $descricao === '' || $professor === ''){
            echo "<h1 class=\"h1 text-center\">Dados invalidos!</h1>";
            return;
        }

        //Verificar preço
        if(!$preco || $preco <= 0){
            echo "<h1 class=\"h1 text-center\">Preço invalida!</h1>";
            return;
        }

        //Verificar duração
        if(!$duracao || $duracao <= 0){
            echo "<h1 class=\"h1 text-center\">duração invalida!</h1>";
            return;
        }
        //Tentar criar cursinho
        try {
            $criarCursinho->criarCursinho($nome,$descricao,$preco,$professor,$duracao);
            echo "<script>alert('Cursinho cadastrado com sucesso')</script>";
        } catch(Exception $e) {
            echo "<h1 class=\"h1 text-center\">Erro interno</h1>" . $e->getMessage();
        }

    }

?>
    <!-- id	titulo	descricao	preco	professor	duracao	data_atualizacao	 -->
    <main class="container mt-5">
        <h1 class="text-center mt-4">Cadastrar Cursinhos</h1>
        <form method="POST">
            <label><i class="fa-solid fa-book"></i>Titulo:</label>
            <input type="text" name="titulo" required><br>
            <label><i class="fa-solid fa-file-pen"></i>Descricao:</label>
            <input type="text" name="descricao" required><br>
            <label><i class="fa-solid fa-dollar-sign"></i>Preço:</label>
            <input type="number" name="preco" min="0" step="0.01" required><br>
            <label><i class="fa-solid fa-user"></i>Professor:</label>
            <input type="text" name="professor" required><br>
            <label><i class="fa-solid fa-hourglass"></i>Duração:</label>
            <input type="number" name="duracao" min="0" required><br>
            <button type="submit">Cadastrar Cursinho</button>
        </form>
    </main>

    <?php include_once './layout/footer.php'?>

    