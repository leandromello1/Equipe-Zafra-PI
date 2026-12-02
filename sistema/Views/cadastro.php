
<?php
    $msg = $msg ?? array_fill(0, 12, "");
    $sucesso = $sucesso ?? "";

    $avisoSucesso = (
        !empty($sucesso) &&
        stripos($sucesso, "sucesso") !== false
    );
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Criar Conta - Plataforma Zafra</title>

    <!-- Fontes utilizadas no projeto original -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">

    <!-- CSS original e CSS complementar -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/cadastro.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="pagina-cadastro">

    <!-- CABEÇALHO -->
    <header class="header-main">

        <div class="logo">
            <a href="../index.html">
                <img src="../img/Icone.png" alt="Logo Zafra">
            </a>
        </div>

        <nav class="navbar">
            <div class="nav-container">
                <ul class="nav-links">
                    <li><a href="../index.html">Início</a></li>
                    <li><a href="../sobre-nos.html">Sobre Nós</a></li>
                    <li><a href="../curso.html">Curso</a></li>
                    <li>
                        <a href="index.php?controle=UsuarioController&metodo=login" class="btn-login">
                            Entrar
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

    </header>


    <!-- CONTEUDO PRINCIPAL -->
    <main class="cadastro-main">

        <div class="cadastro-cabecalho">

            <span>PLATAFORMA ZAFRA</span>

            <h1>Crie sua conta</h1>

            <p>
                Preencha seus dados para criar sua conta e ter acesso
                à plataforma da Escola Zafra.
            </p>

        </div>


        <!-- FORMULARIO DE CADASTRO -->
        <div class="cadastro-card">

            <?php if (!empty($sucesso)) { ?>

                <div class="cadastro-alerta <?php echo $avisoSucesso ? 'cadastro-alerta-sucesso' : 'cadastro-alerta-erro'; ?>">

                    <?php if ($avisoSucesso) { ?>
                        <i class="bi bi-check-circle-fill"></i>
                    <?php } else { ?>
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    <?php } ?>

                    <?php echo htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8'); ?>

                </div>

            <?php } ?>


            <form method="post" novalidate>

                <!-- DADOS PESSOAIS -->
                <section class="cadastro-secao">

                    <h2>
                        <i class="bi bi-person"></i>
                        Dados pessoais
                    </h2>

                    <div class="cadastro-grid">

                        <!-- Nome completo -->
                        <div class="cadastro-campo campo-largo">

                            <label for="nome_completo">Nome completo</label>

                            <input
                                type="text"
                                name="nome_completo"
                                id="nome_completo"
                                placeholder="Digite seu nome completo"
                                maxlength="255"
                                value="<?php echo htmlspecialchars($_POST['nome_completo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            >

                            <?php if (!empty($msg[0])) { ?>
                                <span class="cadastro-erro">
                                    <?php echo htmlspecialchars($msg[0], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php } ?>

                        </div>


                        <!-- CPF -->
                        <div class="cadastro-campo">

                            <label for="cpf">CPF</label>

                            <input
                                type="text"
                                name="cpf"
                                id="cpf"
                                placeholder="000.000.000-00"
                                maxlength="14"
                                inputmode="numeric"
                                value="<?php echo htmlspecialchars($_POST['cpf'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            >

                            <?php if (!empty($msg[1])) { ?>
                                <span class="cadastro-erro">
                                    <?php echo htmlspecialchars($msg[1], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php } ?>

                        </div>


                        <!-- Data de nascimento -->
                        <div class="cadastro-campo">

                            <label for="data_nascimento">Data de nascimento</label>

                            <input
                                type="date"
                                name="data_nascimento"
                                id="data_nascimento"
                                value="<?php echo htmlspecialchars($_POST['data_nascimento'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            >

                            <?php if (!empty($msg[11])) { ?>
                                <span class="cadastro-erro">
                                    <?php echo htmlspecialchars($msg[11], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php } ?>

                        </div>


                        <!-- Telefone -->
                        <div class="cadastro-campo campo-largo">

                            <label for="telefone">Telefone</label>

                            <input
                                type="tel"
                                name="telefone"
                                id="telefone"
                                placeholder="(14) 99999-9999"
                                maxlength="20"
                                value="<?php echo htmlspecialchars($_POST['telefone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            >

                            <?php if (!empty($msg[10])) { ?>
                                <span class="cadastro-erro">
                                    <?php echo htmlspecialchars($msg[10], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php } ?>

                        </div>

                    </div>

                </section>


                <!-- ENDERECO -->
                <section class="cadastro-secao">

                    <h2>
                        <i class="bi bi-geo-alt"></i>
                        Endereço
                    </h2>

                    <div class="cadastro-grid">

                        <!-- Endereço -->
                        <div class="cadastro-campo campo-largo">

                            <label for="endereco">Endereço</label>

                            <input
                                type="text"
                                name="endereco"
                                id="endereco"
                                placeholder="Rua, avenida e número"
                                maxlength="255"
                                value="<?php echo htmlspecialchars($_POST['endereco'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            >

                            <?php if (!empty($msg[5])) { ?>
                                <span class="cadastro-erro">
                                    <?php echo htmlspecialchars($msg[5], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php } ?>

                        </div>


                        <!-- Bairro -->
                        <div class="cadastro-campo">

                            <label for="bairro">Bairro</label>

                            <input
                                type="text"
                                name="bairro"
                                id="bairro"
                                placeholder="Seu bairro"
                                maxlength="100"
                                value="<?php echo htmlspecialchars($_POST['bairro'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            >

                            <?php if (!empty($msg[6])) { ?>
                                <span class="cadastro-erro">
                                    <?php echo htmlspecialchars($msg[6], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php } ?>

                        </div>


                        <!-- CEP -->
                        <div class="cadastro-campo">

                            <label for="cep">CEP</label>

                            <input
                                type="text"
                                name="cep"
                                id="cep"
                                placeholder="00000-000"
                                maxlength="9"
                                inputmode="numeric"
                                value="<?php echo htmlspecialchars($_POST['cep'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            >

                            <?php if (!empty($msg[7])) { ?>
                                <span class="cadastro-erro">
                                    <?php echo htmlspecialchars($msg[7], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php } ?>

                        </div>


                        <!-- Municipio -->
                        <div class="cadastro-campo">

                            <label for="municipio">Município</label>

                            <input
                                type="text"
                                name="municipio"
                                id="municipio"
                                placeholder="Sua cidade"
                                maxlength="100"
                                value="<?php echo htmlspecialchars($_POST['municipio'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            >

                            <?php if (!empty($msg[8])) { ?>
                                <span class="cadastro-erro">
                                    <?php echo htmlspecialchars($msg[8], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php } ?>

                        </div>


                        <!-- UF -->
                        <div class="cadastro-campo">

                            <label for="uf">UF</label>

                            <input
                                type="text"
                                name="uf"
                                id="uf"
                                placeholder="SP"
                                maxlength="2"
                                value="<?php echo htmlspecialchars($_POST['uf'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            >

                            <?php if (!empty($msg[9])) { ?>
                                <span class="cadastro-erro">
                                    <?php echo htmlspecialchars($msg[9], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php } ?>

                        </div>

                    </div>

                </section>


                <!-- DADOS DE ACESSO -->
                <section class="cadastro-secao">

                    <h2>
                        <i class="bi bi-lock"></i>
                        Dados de acesso
                    </h2>

                    <div class="cadastro-grid">

                        <!-- Email -->
                        <div class="cadastro-campo campo-largo">

                            <label for="email">E-mail</label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                placeholder="seuemail@exemplo.com"
                                maxlength="255"
                                value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            >

                            <?php if (!empty($msg[2])) { ?>
                                <span class="cadastro-erro">
                                    <?php echo htmlspecialchars($msg[2], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php } ?>

                        </div>


                        <!-- Senha -->
                        <div class="cadastro-campo">

                            <label for="senha">Senha</label>

                            <input
                                type="password"
                                name="senha"
                                id="senha"
                                placeholder="Crie sua senha"
                                autocomplete="new-password"
                            >

                            <?php if (!empty($msg[3])) { ?>
                                <span class="cadastro-erro">
                                    <?php echo htmlspecialchars($msg[3], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php } ?>

                        </div>


                        <!-- Confirmacao de senha -->
                        <div class="cadastro-campo">

                            <label for="confirma">Confirmar senha</label>

                            <input
                                type="password"
                                name="confirma"
                                id="confirma"
                                placeholder="Digite novamente sua senha"
                                autocomplete="new-password"
                            >

                            <?php if (!empty($msg[4])) { ?>
                                <span class="cadastro-erro">
                                    <?php echo htmlspecialchars($msg[4], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php } ?>

                        </div>

                    </div>

                </section>


                <!-- BOTAO DE CADASTRO -->
                <div class="cadastro-botoes">

                    <button type="submit" class="cadastro-botao">
                        <i class="bi bi-person-plus-fill"></i>
                        Criar minha conta
                    </button>

                </div>

            </form>


            <!-- LINK PARA LOGIN -->
            <div class="cadastro-login">

                Já possui uma conta?

                <a href="index.php?controle=UsuarioController&metodo=login">
                    Entrar
                </a>

            </div>

        </div>

    </main>


    <!-- RODAPE -->
    <footer class="footer-main">

        <div class="footer-container">

            <div class="footer-column brand-col">

                <div class="footer-logo">
                    <img src="../img/Logo.png" alt="Logo Zafra">
                </div>

                <p class="footer-descricao">
                    Educação gratuita e de qualidade para transformar vidas
                    e construir um futuro melhor.
                </p>

            </div>

            <div class="footer-column">

                <h3>NAVEGAÇÃO</h3>

                <ul>
                    <li><a href="../index.html">Início</a></li>
                    <li><a href="../sobre-nos.html">Sobre Nós</a></li>
                    <li><a href="../curso.html">Curso</a></li>
                </ul>

            </div>

            <div class="footer-column contact-col">

                <h3>CONTATO</h3>

                <ul>
                    <li>
                        <i class="bi bi-envelope"></i>
                        escola.prof.zafra@gmail.com
                    </li>

                    <li>
                        <i class="bi bi-pin-map-fill"></i>
                        José Lúcio de Carvalho, 779 B - Jaú
                    </li>

                    <li>
                        <i class="bi bi-whatsapp"></i>
                        (14) 99688-1600 - Fale conosco
                    </li>
                </ul>

            </div>

            <div class="footer-column">

                <h3>NOSSAS REDES</h3>

                <ul>
                    <li>
                        <a href="#">
                            <i class="bi bi-instagram"></i>
                            @escola.prof.zafra
                        </a>
                    </li>
                </ul>

            </div>

        </div>

        <div class="footer-bottom">

            <div class="footer-divisória"></div>

            <p>
                &copy; 2025 Escola de Formação Profissional Prof. Zafra.
                Todos os direitos reservados.
            </p>

        </div>

    </footer>

</body>
</html>
