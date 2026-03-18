<?php
    $nome = 'Dashboard - Gestão de Ativos';
    include_once "./layout/header.php";

?>

    <main>
        <section class="dashboard">
            <h1>Bem-vindo à Gestão de Ativos</h1>
            <p>Este sistema ajuda você a gerenciar seus investimentos em ativos e os dividendos recebidos. Use o menu acima para navegar pelas opções.</p>
            <div class="cards">
                <div class="card">
                    <h2>Total Investido</h2>
                    <p>R$0</p>
                </div>
                <div class="card">
                    <h2>Total de Dividendos</h2>
                    <p>R$ 00,00</p>
                </div>
            </div>
        </section>
    </main>

    <?php include_once './layout/footer.php'?>