<?php
    require_once __DIR__ . "/classes/Ativo.php";
    $ativos = new Ativo();
    $relatorio = $ativos->listarAtivos();

    $nome = 'Tabela de ativos';
    include_once "./layout/header.php"  
?>

    <h1 class="text-center mt-3">Sua lista de ativos</h1>

    <div class="container mt-4">
        
        <table class="table table-dark table-striped-columns">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Ativo</th>
                    <th scope="col">Quantidade</th>
                    <th scope="col">Preço total</th>
                </tr>
            </thead>
            <tbody>
                <!--Listar Ativos-->
                <?php $i = 1;?>
                <?php foreach($relatorio as $l): ?>
                    <?php if(false): ?>
                        <h2 class="text-center mb-3">Voçe não comprou nenhum ativo</h2>
                    <?php else:?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $l['ativo'] ?></td>
                            <td><?= $l['total_quantidade'] ?></td>
                            <td>R$<?= number_format($l['preco_medio'], 2, "," , ".") ?></td>
                        </tr>
                    <?php $i++; endif;?>
                <?php endforeach;?>
            </tbody>
        </table>

    </div>

    <?php include_once './layout/footer.php'?>