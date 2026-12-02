
<?php
// Esta tela é carregada pelo CursoController
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gerenciar Cursos | Plataforma Zafra</title>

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
            <h1>Gerenciamento de Cursos</h1>

            <p>
                Consulte e cadastre as edições dos cursos da Escola Zafra.
            </p>
        </section>

        <section class="painel-secao">

            <div class="painel-acoes">

                <h2>Cursos cadastrados</h2>

                <a href="index.php?controle=CursoController&metodo=cadastrar"
                   class="botao-primario">
                    Cadastrar curso
                </a>

            </div>



            <?php

            if (isset($_GET["editado"]) && $_GET["editado"] == 1)
            {
                $sucesso = "Curso atualizado com sucesso!";
            }
            else if (isset($_GET["excluido"]) && $_GET["excluido"] == 1)
            {
                $sucesso = "Curso excluído com sucesso!";
            }

            ?>

            <?php if (!empty($sucesso)) { ?>

                <div class="mensagem-sucesso">
                    <?php echo htmlspecialchars($sucesso); ?>
                </div>

            <?php } ?>

            

            <?php if (isset($_GET["erro"]) && $_GET["erro"] == 1) { ?>

                <div class="mensagem-erro">
                    Não foi possível excluir o curso. Verifique se ele existe e tente novamente.
                </div>

            <?php } ?>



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
                                <th>Professor</th>
                                <th>Período</th>
                                <th>Horário</th>
                                <th>Vagas</th>
                                <th>Status</th>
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
                                            <?php echo htmlspecialchars($curso->carga_horaria); ?> horas
                                        </small>
                                    </td>

                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            $curso->nome_professor ?? "Professor não disponível"
                                        );
                                        ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo date("d/m/Y", strtotime($curso->data_inicio));
                                        ?>
                                        até
                                        <?php
                                        echo date("d/m/Y", strtotime($curso->data_fim));
                                        ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($curso->dias_semana); ?>

                                        <small>
                                            <?php echo substr($curso->hora_inicio, 0, 5); ?>
                                            às
                                            <?php echo substr($curso->hora_fim, 0, 5); ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($curso->vagas); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($curso->status); ?>
                                    </td>

                                    <td class="acoes-curso">

                                        <a
                                            href="index.php?controle=CursoController&amp;metodo=editar&amp;id_curso=<?php echo (int)$curso->id_curso; ?>"
                                            class="botao-editar"
                                        >
                                            Editar
                                        </a>

                                        <form
                                            method="POST"
                                            action="index.php?controle=CursoController&amp;metodo=excluir"
                                            onsubmit="return confirm('Tem certeza que deseja excluir este curso?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="id_curso"
                                                value="<?php echo (int)$curso->id_curso; ?>"
                                            >

                                            <button type="submit" class="botao-excluir">
                                                Excluir
                                            </button>

                                        </form>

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
