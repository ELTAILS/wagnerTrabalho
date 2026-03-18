<?php
    require_once 'classes/Funcionario.php';

    $nome = 'Nossa equipe de funcionario';
    include_once "./layout/header.php";

    $funcionario = new Funcionario;
    $totalFuncionario = $funcionario->listarFuncionarios();

?>

<div class="container">
    <h2 class="text-center mt-4 mb-3">Nossa grande equipe de funcionarios</h2>

    <table class="table table-dark table-striped-columns">
        <thead>
            <tr>
                <th scope="col">Numero</th>
                <th scope="col">Nome</th>
                <th scope="col">Email</th>
            </tr>
        </thead>
        <tbody>
            <!--Listar Funcionarios-->
            <?php $i = 1;?>
            <?php foreach($totalFuncionario as $f): ?>
                <tr>
                    <td><?= $i ?></td>
                    <td><?= htmlentities($f['nome']) ?></td>
                    <td><?= htmlentities($f['email']) ?></td>
                </tr>
            <?php $i++; endforeach;?>
        </tbody>
    </table>
</div>

<?php include_once "./layout/footer.php";?>