
<?php

require_once "Models/Conexao.class.php";
require_once "Models/Usuario.class.php";
require_once "Models/UsuarioDAO.class.php";
require_once "Models/Professor.class.php";
require_once "Models/ProfessorDAO.class.php";

class ProfessorController
{
    // Verificar acesso administrativo
    private function verificarAdministrador()
    {
        if (session_status() === PHP_SESSION_NONE)
        {
            session_start();
        }

        if (!isset($_SESSION["id_usuario"]))
        {
            header("Location: index.php?controle=UsuarioController&metodo=login");
            exit();
        }

        if (
            ($_SESSION["tipo_usuario"] ?? "") !== "PROFESSOR"
            || empty($_SESSION["admin"])
        )
        {
            http_response_code(403);
            die("Acesso negado! Apenas administradores podem acessar esta página.");
        }
    }

    // Listar professores
    public function listar()
    {
        $this->verificarAdministrador();

        $professorDAO = new ProfessorDAO();

        $professores = $professorDAO->listarProfessores();

        $sucesso = "";
        $erro = "";

        if (isset($_GET["sucesso"]) && $_GET["sucesso"] == 1)
        {
            $sucesso = "Professor cadastrado com sucesso!";
        }

        if ($professores === null)
        {
            $erro = "Não foi possível consultar os professores.";
        }

        require_once "Views/admin/professores.php";
    }

    // Cadastrar professor
    public function cadastrar()
    {
        $this->verificarAdministrador();

        $erro = "";

        // Valores iniciais do formulario
        $nome_completo = "";
        $cpf = "";
        $email = "";
        $senha = "";
        $endereco = "";
        $bairro = "";
        $cep = "";
        $municipio = "";
        $uf = "";
        $telefone = "";
        $data_nascimento = "";
        $especialidade = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST")
        {
            // Receber dados do formulario
            $nome_completo = trim($_POST["nome_completo"] ?? "");
            $cpf = preg_replace('/\D/', '', $_POST["cpf"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $senha = $_POST["senha"] ?? "";
            $endereco = trim($_POST["endereco"] ?? "");
            $bairro = trim($_POST["bairro"] ?? "");
            $cep = preg_replace('/\D/', '', $_POST["cep"] ?? "");
            $municipio = trim($_POST["municipio"] ?? "");
            $uf = strtoupper(trim($_POST["uf"] ?? ""));
            $telefone = trim($_POST["telefone"] ?? "");
            $data_nascimento = $_POST["data_nascimento"] ?? "";
            $especialidade = trim($_POST["especialidade"] ?? "");

            // Verificar campos obrigatorios
            if (
                empty($nome_completo) ||
                empty($cpf) ||
                empty($email) ||
                empty($senha) ||
                empty($endereco) ||
                empty($bairro) ||
                empty($cep) ||
                empty($municipio) ||
                empty($uf) ||
                empty($telefone) ||
                empty($data_nascimento) ||
                empty($especialidade)
            )
            {
                $erro = "Preencha todos os campos obrigatórios.";
            }

            // Validar email
            else if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            {
                $erro = "Informe um e-mail válido.";
            }

            // Validar CPF
            else if (strlen($cpf) != 11)
            {
                $erro = "Informe um CPF com 11 números.";
            }

            // Validar CEP
            else if (strlen($cep) != 8)
            {
                $erro = "Informe um CEP com 8 números.";
            }

            // Validar UF
            else if (strlen($uf) != 2)
            {
                $erro = "Informe uma UF válida com 2 letras.";
            }

            // Validar data de nascimento
            else
            {
                $data = DateTime::createFromFormat('!Y-m-d', $data_nascimento);

                if (
                    !$data ||
                    $data->format('Y-m-d') !== $data_nascimento
                )
                {
                    $erro = "Informe uma data de nascimento válida.";
                }
            }

            // Verificar se CPF ou email ja estao cadastrados
            if (empty($erro))
            {
                $usuarioDAO = new UsuarioDAO();

                $retorno = $usuarioDAO->verificarCadastro($cpf, $email);

                if ($retorno === null)
                {
                    $erro = "Não foi possível verificar os dados cadastrados.";
                }
                else if (count($retorno) > 0)
                {
                    $erro = "CPF ou e-mail já cadastrado.";
                }
            }

            // Cadastrar professor
            if (empty($erro))
            {
                // Criar objeto Usuario
                $usuario = new Usuario();

                $usuario->setNome_completo($nome_completo);
                $usuario->setCpf($cpf);
                $usuario->setEmail($email);

                // Armazenar senha criptografada
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                $usuario->setSenha($senhaHash);

                $usuario->setEndereco($endereco);
                $usuario->setBairro($bairro);
                $usuario->setCep($cep);
                $usuario->setMunicipio($municipio);
                $usuario->setUf($uf);
                $usuario->setTelefone($telefone);
                $usuario->setData_nascimento($data_nascimento);

                $usuario->setTipo_usuario("PROFESSOR");
                $usuario->setAdmin(false);

                // Criar objeto Professor
                $professor = new Professor();
                $professor->setEspecialidade($especialidade);

                // Salvar no banco de dados
                $professorDAO = new ProfessorDAO();

                $retorno = $professorDAO->cadastrarProfessor(
                    $usuario,
                    $professor
                );

                if ($retorno)
                {
                    header(
                        "Location: index.php?controle=ProfessorController&metodo=listar&sucesso=1"
                    );
                    exit();
                }
                else
                {
                    $erro = "Não foi possível cadastrar o professor. Verifique os dados e tente novamente.";
                }
            }
        }

        require_once "Views/admin/cadastrar-professor.php";
    }
}

?>
