
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Confirmar Inscrição | Plataforma Zafra</title>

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

            <h1>Solicitar inscrição</h1>

            <p>
                Confira os dados do curso antes de confirmar sua solicitação.
            </p>

        </section>

        <section class="painel-secao">

            <?php if (!empty($erro)) { ?>

                <div class="mensagem-erro">
                    <?php echo htmlspecialchars($erro); ?>
                </div>

            <?php } ?>

            <?php if (!empty($mensagem)) { ?>

                <div class="mensagem-sucesso">
                    <?php echo htmlspecialchars($mensagem); ?>
                </div>

                <p>
                    <a href="index.php?controle=InscricaoController&metodo=minhasInscricoes"
                       class="botao-primario">
                        Ver minhas inscrições
                    </a>
                </p>

            <?php } else if (empty($erro)) { ?>

                <div class="curso-confirmacao">

                    <h2><?php echo htmlspecialchars($curso->nome); ?></h2>

                    <p>
                        <?php echo nl2br(htmlspecialchars($curso->descricao)); ?>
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

                <div class="mensagem-aviso">
                    Ao confirmar sua inscrição, o sistema verificará automaticamente
                    a disponibilidade de vagas.

                    <br><br>

                    Se ainda houver vagas, sua inscrição será confirmada
                    automaticamente. Caso todas as vagas estejam preenchidas,
                    você será incluído na lista de espera.
                </div>

                <form
                    method="POST"
                    action="index.php?controle=InscricaoController&amp;metodo=solicitar&amp;id_curso=<?php echo (int)$curso->id_curso; ?>"
                    class="formulario-cursos"
                >

                    <div class="painel-acoes">

                        <a href="index.php?controle=CursoController&metodo=disponiveis"
                           class="botao-secundario">
                            Voltar aos cursos
                        </a>

                        <button type="submit" class="botao-primario">
                            Confirmar inscrição
                        </button>

                    </div>

                </form>

            <?php } ?>

        </section>

    </main>

</body>
</html>
