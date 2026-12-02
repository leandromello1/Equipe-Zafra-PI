
<?php

// Calcular quantidade de confirmados e lista de espera
$totalConfirmadas = 0;
$totalListaEspera = 0;
$totalAguardando = 0;

if ($inscricoes !== null)
{
    foreach ($inscricoes as $inscricao)
    {
        if ($inscricao->status == "CONFIRMADA")
        {
            $totalConfirmadas++;
        }
        else if ($inscricao->status == "LISTA_ESPERA")
        {
            $totalListaEspera++;
        }
        else if ($inscricao->status == "AGUARDANDO_APROVACAO")
        {
            $totalAguardando++;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inscrições do Curso | Plataforma Zafra</title>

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

            <h1>
                <?php echo htmlspecialchars($curso->nome); ?>
            </h1>

            <p>
                Gerenciamento das inscrições deste curso.
            </p>

        </section>

        <section class="painel-secao">

            <h2>Resumo das inscrições</h2>

            <div class="painel-cards">

                <article class="painel-card">
                    <h3>Vagas disponíveis no cadastro</h3>
                    <p class="numero-resumo">
                        <?php echo (int)$curso->vagas; ?>
                    </p>
                </article>

                <article class="painel-card">
                    <h3>Inscrições confirmadas</h3>
                    <p class="numero-resumo">
                        <?php echo $totalConfirmadas; ?>
                    </p>
                </article>

                <article class="painel-card">
                    <h3>Lista de espera</h3>
                    <p class="numero-resumo">
                        <?php echo $totalListaEspera; ?>
                    </p>
                </article>

            </div>

            <?php if ($totalConfirmadas > (int)$curso->vagas) { ?>

                <div class="mensagem-aviso">
                    Este curso possui inscrições confirmadas acima
                    do limite original de vagas, após aprovação administrativa.
                </div>

            <?php } ?>

        </section>

        <section class="painel-secao">

            <h2>Alunos inscritos</h2>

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
                                <th>Aluno</th>
                                <th>E-mail</th>
                                <th>Telefone</th>
                                <th>Data da inscrição</th>
                                <th>Situação</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($inscricoes as $inscricao) {

                                $situacoes = array(
                                    "AGUARDANDO_APROVACAO" => "Aguardando aprovação",
                                    "CONFIRMADA" => "Confirmada",
                                    "LISTA_ESPERA" => "Lista de espera",
                                    "RECUSADA" => "Recusada",
                                    "CANCELADA" => "Cancelada",
                                    "CONCLUIDA" => "Concluída"
                                );

                                $situacao = $situacoes[$inscricao->status]
                                    ?? $inscricao->status;

                            ?>

                                <tr>

                                    <td>
                                        <strong>
                                            <?php echo htmlspecialchars($inscricao->nome_completo); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($inscricao->email); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($inscricao->telefone); ?>
                                    </td>

                                    <td>
                                        <?php echo date(
                                            "d/m/Y H:i",
                                            strtotime($inscricao->data_inscricao)
                                        ); ?>
                                    </td>

                                    <td>
                                        <span class="status-inscricao">
                                            <?php echo htmlspecialchars($situacao); ?>
                                        </span>
                                    </td>

                                    <td class="acoes-curso">

                                        <?php
                                        if (
                                            $inscricao->status == "LISTA_ESPERA" ||
                                            $inscricao->status == "AGUARDANDO_APROVACAO"
                                        ) {
                                        ?>

                                            <!-- Confirmar inscricao -->
                                            <form
                                                method="POST"
                                                action="index.php?controle=InscricaoController&amp;metodo=alterarStatus"
                                                onsubmit="return confirm('Deseja confirmar a inscrição deste aluno?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id_inscricao"
                                                    value="<?php echo (int)$inscricao->id_inscricao; ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="acao"
                                                    value="confirmar"
                                                >

                                                <button type="submit" class="botao-confirmar">
                                                    Confirmar
                                                </button>

                                            </form>

                                            <!-- Recusar inscricao -->
                                            <form
                                                method="POST"
                                                action="index.php?controle=InscricaoController&amp;metodo=alterarStatus"
                                                onsubmit="return confirm('Deseja realmente recusar esta inscrição?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id_inscricao"
                                                    value="<?php echo (int)$inscricao->id_inscricao; ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="acao"
                                                    value="recusar"
                                                >

                                                <button type="submit" class="botao-excluir">
                                                    Recusar
                                                </button>

                                            </form>

                                        <?php } else { ?>

                                            <span class="sem-acao">Sem ações</span>

                                        <?php } ?>

                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            <?php } else if ($inscricoes !== null) { ?>

                <p class="mensagem-vazia">
                    Ainda não existem inscrições para este curso.
                </p>

            <?php } ?>

            <p>
                <a
                    href="index.php?controle=InscricaoController&metodo=listarCursos"
                    class="link-voltar"
                >
                    Voltar aos cursos
                </a>
            </p>

        </section>

    </main>

</body>
</html>
