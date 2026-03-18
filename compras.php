<?php
    require_once 'classes/Compra.php';

        $nome = 'Suas ações';
        include_once "./layout/header.php";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $compra = new Compra();
        $compra->adicionarCompra($_POST['ativo'], $_POST['quantidade'], $_POST['valor_unitario'], $_POST['data_compra']);
        echo "<h1 class=\"text-center mt-3\">Compra adicionada com sucesso!</h1>";
    }

?>

    

    <h1 class="text-center mt-4">Cadastrar Compra</h1>
    <form method="POST">
        <label>Ativo:</label>
        <input type="text" name="ativo" required><br>
        <label>Quantidade:</label>
        <input type="number" name="quantidade" required><br>
        <label>Valor Unitário:</label>
        <input type="number" step="0.01" name="valor_unitario" required><br>
        <label>Data da Compra:</label>
        <input type="date" name="data_compra" required><br>
        <button type="submit">Cadastrar</button>
    </form>

    <?php include_once "./layout/footer.php" ?>