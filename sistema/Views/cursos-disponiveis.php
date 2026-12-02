<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cursos Disponíveis | Plataforma Zafra</title>

    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/painel.css">
</head>

<body class="painel-body">

    <header class="painel-header">
        <div class="painel-header-conteudo">

            <h2>Plataforma Zafra</h2>

            <a href="../index.html">
                Voltar ao site
            </a>

        </div>
    </header>

    <main class="painel-container">

        <section class="painel-boas-vindas">

            <h1>Cursos disponíveis</h1>

            <p>
                Confira os cursos oferecidos pela Escola Zafra
                e solicite sua inscrição.
            </p>

        </section>

        <section class="painel-secao">

            <h2>Conheça nossos cursos</h2>

            <?php if (!empty($erro)) { ?>

                <div class="mensagem-erro">
                    <?php echo htmlspecialchars($erro); ?>
                </div>

            <?php } ?>

            <?php if ($cursos !== null && count($cursos) > 0) { ?>

                <div class="catalogo-cursos">

                    <?php foreach ($cursos as $curso) { ?>

                        <article class="curso-publico-card">

                            <h3>
                                <?php echo htmlspecialchars($curso->nome); ?>
                            </h3>

                            <p>
                                <?php echo nl2br(htmlspecialchars($curso->descricao)); ?>
                            </p>

                            <div class="curso-publico-informacoes">

                                <p>
                                    <strong>Professor:</strong>
                                    <?php
                                    echo htmlspecialchars(
                                        $curso->nome_professor ?? "Não informado"
                                    );
                                    ?>
                                </p>

                                <p>
                                    <strong>Carga horária:</strong>
                                    <?php echo htmlspecialchars($curso->carga_horaria); ?> horas
                                </p>

                                <p>
                                    <strong>Período:</strong>
                                    <?php echo date("d/m/Y", strtotime($curso->data_inicio)); ?>
                                    até
                                    <?php echo date("d/m/Y", strtotime($curso->data_fim)); ?>
                                </p>

                                <p>
                                    <strong>Dias:</strong>
                                    <?php echo htmlspecialchars($curso->dias_semana); ?>
                                </p>

                                <p>
                                    <strong>Horário:</strong>
                                    <?php echo substr($curso->hora_inicio, 0, 5); ?>
                                    às
                                    <?php echo substr($curso->hora_fim, 0, 5); ?>
                                </p>

                                <p>
                                    <strong>Total de vagas:</strong>
                                    <?php echo htmlspecialchars($curso->vagas); ?>
                                </p>

                            </div>

                            <a
                                href="index.php?controle=InscricaoController&metodo=solicitar&id_curso=<?php echo (int)$curso->id_curso; ?>"
                                class="botao-primario"
                            >
                                Inscrever-se
                            </a>

                        </article>

                    <?php } ?>

                </div>

            <?php } else if ($cursos !== null) { ?>

                <p class="mensagem-vazia">
                    Não existem cursos disponíveis para inscrição no momento.
                </p>

            <?php } ?>

        </section>

    </main>

</body>
</html>
