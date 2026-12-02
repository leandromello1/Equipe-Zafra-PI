
<?php

// Permitir acesso somente para professores
$tipoPermitido = "PROFESSOR";
require_once "../includes/verificar-acesso.php";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área do Professor | Plataforma Zafra</title>

    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/painel.css">
</head>

<body class="painel-body">

    <header class="painel-header">
        <div class="painel-header-conteudo">
            <h2>Plataforma Zafra</h2>

            <a href="../index.php?controle=UsuarioController&metodo=logout"
               class="botao-sair">
                Sair
            </a>
        </div>
    </header>

    <main class="painel-container">

        <section class="painel-boas-vindas">
            <h1>Olá, <?php echo htmlspecialchars($_SESSION["nome_completo"]); ?>!</h1>

            <p>
                Seja bem-vindo à área do professor.
                Aqui você poderá acompanhar suas atividades e seus alunos.
            </p>
        </section>

        <section class="painel-secao">
            <h2>Área do professor</h2>

            <div class="painel-cards">

                <article class="painel-card">
                    <h3>Meus cursos</h3>
                    <p>
                        Consulte e acompanhe os cursos sob sua responsabilidade.
                    </p>
                    <span>Em desenvolvimento</span>
                </article>

                <article class="painel-card">
                    <h3>Alunos inscritos</h3>
                    <p>
                        Consulte os alunos inscritos nos seus cursos.
                    </p>
                    <span>Em desenvolvimento</span>
                </article>

                <article class="painel-card">
                    <h3>Aulas e presenças</h3>
                    <p>
                        Registre aulas e acompanhe a frequência dos alunos.
                    </p>
                    <span>Em desenvolvimento</span>
                </article>

            </div>
        </section>

    </main>

</body>
</html>
