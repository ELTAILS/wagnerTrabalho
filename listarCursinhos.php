<?php
    require_once "./classes/Cursinho.php";
    $nome = 'Cadastrar cursinhos';
    include_once "./layout/header.php";
   
    $Cursinho = new Cursinho;
    $totalCursinho = $Cursinho->listarCursinhos();
    
?>

    <main class="container mt-5">
        <!--Cads de cursinhos-->
        <!-- id	titulo	descricao	preco	professor	duracao	data_atualizacao	 -->
        <div style="display: grid; grid-template-columns: 33% 33% 33%;">
            <?php foreach($totalCursinho as $f): ?>
                <div class="card mt-5 mb-5" style="width: 18rem; margin-left: 1rem;">
            
                    <div class="card-body">
                        <h5 class="card-title"><strong>Curso: </strong><?= htmlspecialchars($f['titulo'])?></h5>
                        <p class="card-text" style="color: #000000;"><strong>Desc: </strong><?= htmlspecialchars($f['descricao'])?></p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>R$<?= htmlspecialchars(number_format($f['preco'], 2, ",", "."))?></strong></li>
                        <li class="list-group-item">Professor: <strong><?= htmlspecialchars(ucfirst($f['professor']))?></strong></li>
                        <li class="list-group-item">Duração: <strong><?= htmlspecialchars($f['duracao'])?></strong></li>
                        <li class="list-group-item"><strong>Data de atualização: </strong><?= htmlspecialchars(date('d/m/Y', strtotime($f['data_atualizacao']))) ?></li>
                        <li class="list-group-item"><a href="#">Comprar</a></li>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <?php include_once './layout/footer.php'?>