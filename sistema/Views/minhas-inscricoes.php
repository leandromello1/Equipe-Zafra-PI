
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Minhas Inscrições | Plataforma Zafra</title>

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

            <h1>Minhas inscrições</h1>

            <p>
                Acompanhe suas solicitações e a situação de cada curso.
            </p>

        </section>

        <section class="painel-secao">

            <?php if (!empty($sucesso)) { ?>

                <div class="mensagem-sucesso">
                    <?php echo htmlspecialchars($sucesso); ?>
                </div>

            <?php } ?>

            <?php if (!empty($erro)) { ?>

                <div class="mensagem-erro">
                    <?php echo htmlspecialchars($erro); ?>
                </div>

            <?php } ?>

            <?php if ($inscricoes !== null && count($inscricoes) > 0) { ?>

                <div class="tabela-responsiva">

                    <table class="tabela-cursos">

                        <thead>
                            <tr>
                                <th>Curso</th>
                                <th>Período</th>
                                <th>Horário</th>
                                <th>Data da solicitação</th>
                                <th>Situação</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($inscricoes as $inscricao) {

                                $situacoes = array(
                                    "AGUARDANDO_APROVACAO" => "Aguardando aprovação",
                                    "CONFIRMADA" => "Inscrição confirmada",
                                    "LISTA_ESPERA" => "Lista de espera",
                                    "RECUSADA" => "Inscrição recusada",
                                    "CANCELADA" => "Inscrição cancelada",
                                    "CONCLUIDA" => "Curso concluído"
                                );

                                $situacao = $situacoes[$inscricao->status]
                                    ?? $inscricao->status;

                            ?>

                                <tr>

                                    <td>
                                        <strong>
                                            <?php echo htmlspecialchars($inscricao->nome); ?>
                                        </strong>

                                        <small>
                                            <?php echo htmlspecialchars($inscricao->carga_horaria); ?> horas
                                        </small>
                                    </td>

                                    <td>
                                        <?php echo date("d/m/Y", strtotime($inscricao->data_inicio)); ?>
                                        até
                                        <?php echo date("d/m/Y", strtotime($inscricao->data_fim)); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($inscricao->dias_semana); ?>

                                        <small>
                                            <?php echo substr($inscricao->hora_inicio, 0, 5); ?>
                                            às
                                            <?php echo substr($inscricao->hora_fim, 0, 5); ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?php echo date("d/m/Y", strtotime($inscricao->data_inscricao)); ?>
                                    </td>

                                    <td>
                                        <span class="status-inscricao">
                                            <?php echo htmlspecialchars($situacao); ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            <?php } else if ($inscricoes !== null) { ?>

                <p class="mensagem-vazia">
                    Você ainda não possui solicitações de inscrição.
                </p>

            <?php } ?>

            <div class="painel-acoes">

                <a href="index.php?controle=CursoController&metodo=disponiveis"
                   class="botao-primario">
                    Consultar cursos disponíveis
                </a>

                <a href="aluno/index.php" class="link-voltar">
                    Voltar à área do aluno
                </a>

            </div>

        </section>

    </main>

</body>
</html>
