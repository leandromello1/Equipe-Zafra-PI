
<?php

// Permitir acesso somente para alunos
$tipoPermitido = "ALUNO";
require_once "../includes/verificar-acesso.php";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área do Aluno | Plataforma Zafra</title>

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
                Seja bem-vindo à sua área do aluno.
                Aqui você poderá acompanhar seus cursos e inscrições.
            </p>
        </section>

        <section class="painel-secao">
            <h2>Minha área</h2>

            <div class="painel-cards">

                <article class="painel-card">
                    <h3>Meus cursos</h3>
                    <p>
                        Consulte os cursos nos quais você está matriculado.
                    </p>
                    <span>Em desenvolvimento</span>
                </article>

                <a href="../index.php?controle=InscricaoController&metodo=minhasInscricoes"
                class="painel-card-link">

                    <article class="painel-card">

                        <h3>Minhas inscrições</h3>

                        <p>
                            Acompanhe o andamento das suas solicitações e consulte
                            a situação de cada curso.
                        </p>

                        <span>Acessar inscrições</span>

                    </article>

                </a>

                <article class="painel-card">
                    <h3>Meu perfil</h3>
                    <p>
                        Consulte e atualize seus dados pessoais.
                    </p>
                    <span>Em desenvolvimento</span>
                </article>

            </div>
        </section>

    </main>

</body>
</html>
