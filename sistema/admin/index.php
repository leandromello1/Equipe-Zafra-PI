
<?php

// Permitir acesso somente para administradores
$exigeAdmin = true;
require_once "../includes/verificar-acesso.php";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área Administrativa | Plataforma Zafra</title>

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
                Seja bem-vindo à área administrativa.
                Aqui você poderá gerenciar a plataforma e acompanhar as atividades da escola.
            </p>
        </section>

        <section class="painel-secao">
            <h2>Administração</h2>

            <div class="painel-cards">

                <a href="../index.php?controle=CursoController&metodo=listar"
                class="painel-card-link">

                    <article class="painel-card">
                        
                        <h3>Gerenciar cursos</h3>

                        <p>
                            Cadastre, consulte e gerencie as edições dos cursos.
                        </p>

                        <span>Acessar área</span>

                    </article>

                </a>

                <a href="../index.php?controle=ProfessorController&metodo=listar"
                    class="painel-card-link">

                    <article class="painel-card">

                        <h3>Gerenciar professores</h3>

                        <p>
                            Cadastre e consulte os professores e suas informações profissionais.
                        </p>

                        <span>Acessar área</span>

                    </article>

                </a>

                <article class="painel-card">
                    <h3>Gerenciar inscrições</h3>
                    <p>
                        Analise solicitações e acompanhe as inscrições dos alunos.
                    </p>
                    <span>Em desenvolvimento</span>
                </article>

                <a href="../index.php?controle=AlunoController&metodo=listar" 
                class="painel-card-link">

                    <article class="painel-card">

                        <h3>Gerenciar alunos</h3>

                        <p>
                            Consulte os alunos cadastrados e suas informações pessoais.
                        </p>

                        <span>Acessar área</span>

                    </article>

                </a>

                <a href="../index.php?controle=InscricaoController&metodo=listarCursos"
                class="painel-card-link">

                    <article class="painel-card">

                        <h3>Gerenciar inscrições</h3>

                        <p>
                            Acompanhe as inscrições dos alunos, consulte as vagas
                            e gerencie a lista de espera.
                        </p>

                        <span>Acessar área</span>

                    </article>

                </a>

            </div>
        </section>

    </main>

</body>
</html>
