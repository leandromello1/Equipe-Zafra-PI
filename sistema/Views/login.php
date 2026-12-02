
<?php
    $msg = $msg ?? array("", "", "");
    $sucesso = $sucesso ?? "";
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Entrar - Plataforma Zafra</title>

    <!-- Fontes utilizadas no projeto original -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">

    <!-- CSS original e complementar -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/login.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="pagina-login">

    <!-- CABECALHO -->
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
    <main class="login-main">

        <div class="login-cabecalho">

            <span>PLATAFORMA ZAFRA</span>

            <h1>Bem-vindo de volta!</h1>

            <p>
                Entre na sua conta para acessar sua área na Escola Zafra.
            </p>

        </div>


        <!-- CARD DE LOGIN -->
        <div class="login-card">

            <div class="login-icone">
                <i class="bi bi-person-fill"></i>
            </div>

            <h2>Acessar minha conta</h2>

            <p class="login-descricao">
                Informe seu e-mail e sua senha para continuar.
            </p>


            <!-- MENSAGEM DE SUCESSO -->
            <?php if (!empty($sucesso)) { ?>

                <div class="login-alerta login-alerta-sucesso">

                    <i class="bi bi-check-circle-fill"></i>

                    <?php echo htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8'); ?>

                </div>

            <?php } ?>


            <!-- MENSAGEM DE ERRO GERAL -->
            <?php if (!empty($msg[2])) { ?>

                <div class="login-alerta login-alerta-erro">

                    <i class="bi bi-exclamation-triangle-fill"></i>

                    <?php echo htmlspecialchars($msg[2], ENT_QUOTES, 'UTF-8'); ?>

                </div>

            <?php } ?>


            <!-- FORMULARIO -->
            <form method="post" novalidate>

                <!-- EMAIL -->
                <div class="login-campo">

                    <label for="email">E-mail</label>

                    <div class="login-input">

                        <i class="bi bi-envelope"></i>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            placeholder="seuemail@exemplo.com"
                            maxlength="254"
                            autocomplete="username"
                            value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        >

                    </div>

                    <?php if (!empty($msg[0])) { ?>

                        <span class="login-erro">
                            <?php echo htmlspecialchars($msg[0], ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    <?php } ?>

                </div>


                <!-- SENHA -->
                <div class="login-campo">

                    <label for="senha">Senha</label>

                    <div class="login-input">

                        <i class="bi bi-lock"></i>

                        <input
                            type="password"
                            name="senha"
                            id="senha"
                            placeholder="Digite sua senha"
                            autocomplete="current-password"
                        >

                    </div>

                    <?php if (!empty($msg[1])) { ?>

                        <span class="login-erro">
                            <?php echo htmlspecialchars($msg[1], ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    <?php } ?>

                </div>


                <!-- BOTAO -->
                <button type="submit" class="login-botao">

                    <i class="bi bi-box-arrow-in-right"></i>

                    Entrar na plataforma

                </button>

            </form>


            <!-- LINK PARA CADASTRO -->
            <div class="login-cadastro">

                <p>
                    Ainda não possui uma conta?
                </p>

                <a href="index.php?controle=UsuarioController&metodo=inserir">
                    Criar minha conta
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
