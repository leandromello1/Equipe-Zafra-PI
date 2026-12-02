
<?php
    require_once "Models/Conexao.class.php";
    require_once "Models/UsuarioDAO.class.php";
    require_once "Models/Usuario.class.php";

    // Iniciar a sessao
    if(session_status() === PHP_SESSION_NONE)
    {
        session_start();
    }

    class UsuarioController
    {
        // =====================================================
        // METODO: INSERIR
        // Realiza o cadastro de novos usuarios.
        // =====================================================

        public function inserir()
        {
            $msg = array_fill(0, 12, "");
            $sucesso = "";

            if($_SERVER["REQUEST_METHOD"] == "POST")
            {
                $erro = false;

                // Receber os dados do formulario
                $nome = trim($_POST["nome_completo"] ?? "");
                $cpf = preg_replace('/\D/', '', $_POST["cpf"] ?? "");
                $email = trim($_POST["email"] ?? "");
                $senha = $_POST["senha"] ?? "";
                $confirma = $_POST["confirma"] ?? "";
                $endereco = trim($_POST["endereco"] ?? "");
                $bairro = trim($_POST["bairro"] ?? "");
                $cep = preg_replace('/\D/', '', $_POST["cep"] ?? "");
                $municipio = trim($_POST["municipio"] ?? "");
                $uf = strtoupper(trim($_POST["uf"] ?? ""));
                $telefone = trim($_POST["telefone"] ?? "");
                $data_nascimento = $_POST["data_nascimento"] ?? "";


                // Verificar nome
                if(empty($nome))
                {
                    $erro = true;
                    $msg[0] = "Preencha seu nome completo.";
                }

                // Verificar CPF
                if(empty($cpf))
                {
                    $erro = true;
                    $msg[1] = "Preencha seu CPF.";
                }
                else if(strlen($cpf) != 11)
                {
                    $erro = true;
                    $msg[1] = "O CPF deve possuir 11 digitos.";
                }

                // Verificar email
                if(empty($email))
                {
                    $erro = true;
                    $msg[2] = "Preencha seu e-mail.";
                }
                else if(!filter_var($email, FILTER_VALIDATE_EMAIL))
                {
                    $erro = true;
                    $msg[2] = "Informe um e-mail valido.";
                }

                // Verificar senha
                if(empty($senha))
                {
                    $erro = true;
                    $msg[3] = "Preencha sua senha.";
                }

                // Verificar confirmacao de senha
                if(empty($confirma))
                {
                    $erro = true;
                    $msg[4] = "Confirme sua senha.";
                }

                if(!$erro && $senha != $confirma)
                {
                    $erro = true;
                    $msg[4] = "As senhas nao conferem.";
                }

                // Verificar endereco
                if(empty($endereco))
                {
                    $erro = true;
                    $msg[5] = "Preencha seu endereco.";
                }

                // Verificar bairro
                if(empty($bairro))
                {
                    $erro = true;
                    $msg[6] = "Preencha seu bairro.";
                }

                // Verificar CEP
                if(empty($cep))
                {
                    $erro = true;
                    $msg[7] = "Preencha seu CEP.";
                }
                else if(strlen($cep) != 8)
                {
                    $erro = true;
                    $msg[7] = "O CEP deve possuir 8 digitos.";
                }

                // Verificar municipio
                if(empty($municipio))
                {
                    $erro = true;
                    $msg[8] = "Preencha seu municipio.";
                }

                // Verificar UF
                if(empty($uf))
                {
                    $erro = true;
                    $msg[9] = "Preencha sua UF.";
                }
                else if(strlen($uf) != 2)
                {
                    $erro = true;
                    $msg[9] = "Informe uma UF com 2 letras.";
                }

                // Verificar telefone
                if(empty($telefone))
                {
                    $erro = true;
                    $msg[10] = "Preencha seu telefone.";
                }

                // Verificar data de nascimento
                $data = DateTime::createFromFormat('Y-m-d', $data_nascimento);

                if(empty($data_nascimento) || !$data ||
                   $data->format('Y-m-d') != $data_nascimento)
                {
                    $erro = true;
                    $msg[11] = "Informe uma data de nascimento valida.";
                }


                // Verificar se CPF ou email ja existem
                if(!$erro)
                {
                    $usuarioDAO = new UsuarioDAO();

                    $existentes = $usuarioDAO->verificarCadastro(
                        $cpf,
                        $email
                    );

                    if($existentes === null)
                    {
                        $erro = true;
                        $sucesso = "Nao foi possivel verificar os dados. Tente novamente.";
                    }
                    else
                    {
                        foreach($existentes as $registro)
                        {
                            if($registro->cpf == $cpf)
                            {
                                $msg[1] = "Este CPF ja esta cadastrado.";
                                $erro = true;
                            }

                            if($registro->email == $email)
                            {
                                $msg[2] = "Este e-mail ja esta cadastrado.";
                                $erro = true;
                            }
                        }
                    }
                }


                // Cadastrar usuario
                if(!$erro)
                {
                    // Criptografar a senha
                    $senha_hash = password_hash(
                        $senha,
                        PASSWORD_DEFAULT
                    );

                    // Criar objeto Usuario
                    $usuario = new Usuario(
                        0,
                        $nome,
                        $cpf,
                        $email,
                        $senha_hash,
                        $endereco,
                        $bairro,
                        $cep,
                        $municipio,
                        $uf,
                        $telefone,
                        $data_nascimento,
                        "ALUNO",
                        false
                    );

                    // Cadastrar no banco de dados
                    $usuarioDAO = new UsuarioDAO();

                    $retorno = $usuarioDAO->cadastrarUsuario($usuario);

                    if($retorno == "Usuário cadastrado com sucesso")
                    {
                        $sucesso = "Cadastro realizado com sucesso! Agora voce pode fazer login.";
                    }
                    else
                    {
                        $sucesso = "Nao foi possivel realizar o cadastro. Tente novamente.";
                    }
                }
            }

            // Exibir formulario de cadastro
            require_once "Views/cadastro.php";

        }// Fim do metodo inserir

        // =====================================================
        // METODO: LOGIN
        // Realiza a autenticacao dos usuarios.
        // =====================================================        
        public function login()
        {
            $msg = array("", "", "");
            $sucesso = "";

            if ($_SERVER["REQUEST_METHOD"] == "POST")
            {
                $erro = false;

                // Receber os dados do formulario
                $email = trim($_POST["email"] ?? "");
                $senha = $_POST["senha"] ?? "";

                // Verificar email
                if (empty($email))
                {
                    $msg[0] = "Preencha seu e-mail.";
                    $erro = true;
                }
                else if (!filter_var($email, FILTER_VALIDATE_EMAIL))
                {
                    $msg[0] = "Informe um e-mail valido.";
                    $erro = true;
                }

                // Verificar senha
                if (empty($senha))
                {
                    $msg[1] = "Preencha sua senha.";
                    $erro = true;
                }

                if (!$erro)
                {
                    // Criar objeto Usuario
                    $usuario = new Usuario();
                    $usuario->setEmail($email);

                    // Consultar usuario no banco
                    $usuarioDAO = new UsuarioDAO();

                    $retorno = $usuarioDAO->verificarUsuario($usuario);

                    if ($retorno === null)
                    {
                        $msg[2] = "Nao foi possivel realizar o login. Tente novamente.";
                    }
                    else if (count($retorno) > 0)
                    {
                        // Verificar a senha
                        if (password_verify($senha, $retorno[0]->senha))
                        {
                            // Atualizar identificador da sessao
                            session_regenerate_id(true);

                            // Armazenar dados na sessao
                            $_SESSION["id_usuario"] = $retorno[0]->id_usuario;
                            $_SESSION["nome_completo"] = $retorno[0]->nome_completo;
                            $_SESSION["tipo_usuario"] = $retorno[0]->tipo_usuario;
                            $_SESSION["admin"] = (bool)$retorno[0]->admin;

                            // Verificar se o usuario e administrador
                            if (
                                $_SESSION["tipo_usuario"] == "PROFESSOR"
                                && !empty($_SESSION["admin"])
                            )
                            {
                                unset($_SESSION["curso_inscricao_pendente"]);

                                header("Location: Views/escolher-area.php");
                                exit();
                            }

                            // Redirecionar aluno
                            if ($_SESSION["tipo_usuario"] == "ALUNO")
                            {
                                // Verificar se existe um curso selecionado anteriormente
                                if (isset($_SESSION["curso_inscricao_pendente"]))
                                {
                                    header(
                                        "Location: index.php?controle=InscricaoController&metodo=solicitar"
                                    );
                                }
                                else
                                {
                                    header("Location: aluno/index.php");
                                }

                                exit();
                            }

                            // Redirecionar professor
                            if ($_SESSION["tipo_usuario"] == "PROFESSOR")
                            {
                                unset($_SESSION["curso_inscricao_pendente"]);

                                header("Location: professor/index.php");
                                exit();
                            }

                            // Caso o tipo de usuario nao seja reconhecido
                            http_response_code(403);
                            die("Tipo de usuario nao reconhecido.");
                        }
                        else
                        {
                            $msg[2] = "E-mail ou senha incorretos.";
                        }
                    }
                    else
                    {
                        $msg[2] = "E-mail ou senha incorretos.";
                    }
                }
            }

            // Exibir formulario de login caso nao tenha ocorrido redirecionamento
            require_once "Views/login.php";
        }// Fim do metodo login

        public function logout()
        {
            // Limpar os dados da sessao
            $_SESSION = array();

            // Encerrar o cookie da sessao
            if(ini_get("session.use_cookies"))
            {
                $parametros = session_get_cookie_params();

                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $parametros["path"],
                    $parametros["domain"],
                    $parametros["secure"],
                    $parametros["httponly"]
                );
            }

            // Destruir a sessao
            session_destroy();

            // Retornar para a tela de login
            header("Location: index.php?controle=UsuarioController&metodo=login");
            die();
        }

    }// Fim da classe UsuarioController
?>