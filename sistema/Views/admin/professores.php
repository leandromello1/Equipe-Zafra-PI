
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gerenciar Professores | Plataforma Zafra</title>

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

            <h1>Gerenciamento de Professores</h1>

            <p>
                Consulte os professores cadastrados na Escola Zafra
                e registre novos profissionais.
            </p>

        </section>

        <section class="painel-secao">

            <div class="painel-acoes">

                <h2>Professores cadastrados</h2>

                <a href="index.php?controle=ProfessorController&metodo=cadastrar"
                   class="botao-primario">
                    Cadastrar professor
                </a>

            </div>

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

            <?php if ($professores !== null && count($professores) > 0) { ?>

                <div class="tabela-responsiva">

                    <table class="tabela-cursos">

                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>CPF</th>
                                <th>E-mail</th>
                                <th>Telefone</th>
                                <th>Especialidade</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($professores as $professor) { ?>

                                <tr>

                                    <td>
                                        <?php echo htmlspecialchars($professor->nome_completo); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($professor->cpf); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($professor->email); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($professor->telefone); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($professor->especialidade); ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            <?php } else if ($professores !== null) { ?>

                <p class="mensagem-vazia">
                    Ainda não existem professores cadastrados.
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
