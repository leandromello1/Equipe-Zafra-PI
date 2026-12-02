
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gerenciar Alunos | Plataforma Zafra</title>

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

            <h1>Gerenciamento de Alunos</h1>

            <p>
                Consulte os alunos que possuem cadastro na Plataforma Zafra.
            </p>

        </section>

        <section class="painel-secao">

            <div class="painel-acoes">

                <h2>Alunos cadastrados</h2>

                <span class="total-alunos">
                    <?php echo ($alunos !== null) ? count($alunos) : 0; ?>
                    alunos
                </span>

            </div>

            <?php if (!empty($erro)) { ?>

                <div class="mensagem-erro">
                    <?php echo htmlspecialchars($erro); ?>
                </div>

            <?php } ?>

            <?php if ($alunos !== null && count($alunos) > 0) { ?>

                <div class="tabela-responsiva">

                    <table class="tabela-cursos">

                        <thead>
                            <tr>
                                <th>Nome completo</th>
                                <th>CPF</th>
                                <th>E-mail</th>
                                <th>Telefone</th>
                                <th>Município</th>
                                <th>Data do cadastro</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($alunos as $aluno) { ?>

                                <tr>

                                    <td>
                                        <?php echo htmlspecialchars($aluno->nome_completo); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($aluno->cpf); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($aluno->email); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($aluno->telefone); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($aluno->municipio . " - " . $aluno->uf); ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo $aluno->criado_em
                                            ? date("d/m/Y", strtotime($aluno->criado_em))
                                            : "-";
                                        ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            <?php } else if ($alunos !== null) { ?>

                <p class="mensagem-vazia">
                    Ainda não existem alunos cadastrados na plataforma.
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
