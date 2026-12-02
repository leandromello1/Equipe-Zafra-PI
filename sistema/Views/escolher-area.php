
<?php

// Permitir acesso somente ao professor que também é administrador
$tipoPermitido = "PROFESSOR";
$exigeAdmin = true;

require_once __DIR__ . "/../includes/verificar-acesso.php";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Escolher Área | Plataforma Zafra</title>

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

            <h1>
                Olá, <?php echo htmlspecialchars($_SESSION["nome_completo"]); ?>!
            </h1>

            <p>
                Escolha qual área da Plataforma Zafra deseja acessar.
            </p>

        </section>

        <section class="painel-secao">

            <h2>Escolha uma área</h2>

            <div class="painel-cards">

                <a href="../admin/index.php" class="painel-card-link">

                    <article class="painel-card">

                        <h3>Área Administrativa</h3>

                        <p>
                            Gerencie cursos, usuários, inscrições
                            e outras atividades administrativas da escola.
                        </p>

                        <span>Acessar área</span>

                    </article>

                </a>

                <a href="../professor/index.php" class="painel-card-link">

                    <article class="painel-card">

                        <h3>Área do Professor</h3>

                        <p>
                            Acompanhe seus cursos, alunos, aulas
                            e registros de frequência.
                        </p>

                        <span>Acessar área</span>

                    </article>

                </a>

            </div>

        </section>

    </main>

</body>
</html>
