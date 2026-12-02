
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastrar Professor | Plataforma Zafra</title>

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

            <h1>Cadastrar Professor</h1>

            <p>
                Preencha os dados pessoais e profissionais para criar
                o acesso do professor à plataforma.
            </p>

        </section>

        <section class="painel-secao">

            <?php if (!empty($erro)) { ?>

                <div class="mensagem-erro">
                    <?php echo htmlspecialchars($erro); ?>
                </div>

            <?php } ?>

            <form
                method="POST"
                action="index.php?controle=ProfessorController&amp;metodo=cadastrar"
                class="formulario-cursos"
                novalidate
            >

                <h2>Dados pessoais</h2>

                <div class="campo-cursos">
                    <label for="nome_completo">Nome completo</label>

                    <input
                        type="text"
                        id="nome_completo"
                        name="nome_completo"
                        value="<?php echo htmlspecialchars($nome_completo, ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>

                <div class="formulario-cursos-colunas">

                    <div class="campo-cursos">
                        <label for="cpf">CPF</label>

                        <input
                            type="text"
                            id="cpf"
                            name="cpf"
                            maxlength="14"
                            placeholder="Somente números ou com pontuação"
                            value="<?php echo htmlspecialchars($cpf, ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                    </div>

                    <div class="campo-cursos">
                        <label for="data_nascimento">Data de nascimento</label>

                        <input
                            type="date"
                            id="data_nascimento"
                            name="data_nascimento"
                            value="<?php echo htmlspecialchars($data_nascimento); ?>"
                            required
                        >
                    </div>

                </div>

                <div class="campo-cursos">
                    <label for="email">E-mail de acesso</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>

                <div class="campo-cursos">
                    <label for="senha">Senha inicial</label>

                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <h2>Endereço e contato</h2>

                <div class="campo-cursos">
                    <label for="endereco">Endereço</label>

                    <input
                        type="text"
                        id="endereco"
                        name="endereco"
                        value="<?php echo htmlspecialchars($endereco, ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>

                <div class="formulario-cursos-colunas">

                    <div class="campo-cursos">
                        <label for="bairro">Bairro</label>

                        <input
                            type="text"
                            id="bairro"
                            name="bairro"
                            value="<?php echo htmlspecialchars($bairro, ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                    </div>

                    <div class="campo-cursos">
                        <label for="cep">CEP</label>

                        <input
                            type="text"
                            id="cep"
                            name="cep"
                            maxlength="9"
                            value="<?php echo htmlspecialchars($cep, ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                    </div>

                </div>

                <div class="formulario-cursos-colunas">

                    <div class="campo-cursos">
                        <label for="municipio">Município</label>

                        <input
                            type="text"
                            id="municipio"
                            name="municipio"
                            value="<?php echo htmlspecialchars($municipio, ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                    </div>

                    <div class="campo-cursos">
                        <label for="uf">UF</label>

                        <input
                            type="text"
                            id="uf"
                            name="uf"
                            maxlength="2"
                            placeholder="Ex.: SP"
                            value="<?php echo htmlspecialchars($uf, ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                    </div>

                </div>

                <div class="campo-cursos">
                    <label for="telefone">Telefone</label>

                    <input
                        type="tel"
                        id="telefone"
                        name="telefone"
                        value="<?php echo htmlspecialchars($telefone, ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>

                <h2>Dados profissionais</h2>

                <div class="campo-cursos">
                    <label for="especialidade">Especialidade</label>

                    <input
                        type="text"
                        id="especialidade"
                        name="especialidade"
                        placeholder="Ex.: Informática, Administração, Marketing..."
                        value="<?php echo htmlspecialchars($especialidade, ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>

                <div class="painel-acoes">

                    <a
                        href="index.php?controle=ProfessorController&amp;metodo=listar"
                        class="botao-secundario"
                    >
                        Cancelar
                    </a>

                    <button type="submit" class="botao-primario">
                        Cadastrar professor
                    </button>

                </div>

            </form>

        </section>

    </main>

</body>
</html>
