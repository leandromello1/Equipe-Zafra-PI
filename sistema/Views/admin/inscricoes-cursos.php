<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gerenciar Inscrições | Plataforma Zafra</title>

    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/painel.css">
</head>

<body class="painel-body">

    <header class="painel-header">
        <div class="painel-header-conteudo">

            <h2>Plataforma Zafra</h2>

            <a href="index.php?controle=UsuarioController&metodo=logout"
               class="botao-sair">
                Sair
            </a>

        </div>
    </header>

    <main class="painel-container">

        <section class="painel-boas-vindas">

            <h1>Gerenciamento de Inscrições</h1>

            <p>
                Consulte as inscrições, acompanhe as vagas e gerencie
                a situação dos alunos em cada curso.
            </p>

        </section>

        <section class="painel-secao">

            <h2>Cursos cadastrados</h2>

            <?php if (!empty($erro)) { ?>

                <div class="mensagem-erro">
                    <?php echo htmlspecialchars($erro); ?>
                </div>

            <?php } ?>

            <?php if ($cursos !== null && count($cursos) > 0) { ?>

                <div class="tabela-responsiva">

                    <table class="tabela-cursos">

                        <thead>
                            <tr>
                                <th>Curso</th>
                                <th>Vagas</th>
                                <th>Confirmadas</th>
                                <th>Lista de espera</th>
                                <th>Aguardando aprovação</th>
                                <th>Total</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($cursos as $curso) { ?>

                                <tr>

                                    <td>
                                        <strong>
                                            <?php echo htmlspecialchars($curso->nome); ?>
                                        </strong>

                                        <small>
                                            <?php echo htmlspecialchars($curso->status); ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?php echo (int)$curso->vagas; ?>
                                    </td>

                                    <td>
                                        <?php echo (int)$curso->total_confirmadas; ?>
                                    </td>

                                    <td>
                                        <?php echo (int)$curso->total_lista_espera; ?>
                                    </td>

                                    <td>
                                        <?php echo (int)$curso->total_aguardando; ?>
                                    </td>

                                    <td>
                                        <?php echo (int)$curso->total_inscricoes; ?>
                                    </td>

                                    <td>

                                        <a
                                            href="index.php?controle=InscricaoController&amp;metodo=gerenciar&amp;id_curso=<?php echo (int)$curso->id_curso; ?>"
                                            class="botao-editar"
                                        >
                                            Gerenciar
                                        </a>

                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            <?php } else if ($cursos !== null) { ?>

                <p class="mensagem-vazia">
                    Ainda não existem cursos cadastrados.
                </p>

            <?php } ?>

            <p>
                <a href="admin/index.php" class="link-voltar">
                    Voltar à área administrativa
                </a>
            </p>

        </section>

    </main>

</body>
</html>
