
<?php

require_once "Models/Conexao.class.php";
require_once "Models/Curso.class.php";
require_once "Models/CursoDAO.class.php";

class CursoController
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

    // Exibir listagem de cursos
    public function listar()
    {
        $this->verificarAdministrador();

        $cursoDAO = new CursoDAO();

        $cursos = $cursoDAO->listarCursos();

        $sucesso = "";
        $erro = "";

        if (isset($_GET["sucesso"]) && $_GET["sucesso"] == 1)
        {
            $sucesso = "Curso cadastrado com sucesso!";
        }

        if ($cursos === null)
        {
            $erro = "Não foi possível consultar os cursos.";
        }

        require_once "Views/admin/cursos.php";
    }

    // Cadastrar novo curso
    public function cadastrar()
    {
        $this->verificarAdministrador();

        $modoEdicao = false;
        $tituloFormulario = "Cadastrar Curso";
        $id_curso = 0;

        $erro = "";

        // Consultar professores disponíveis
        $cursoDAO = new CursoDAO();

        $professores = $cursoDAO->listarProfessores();

        // Valores iniciais do formulário
        $professor_id = "";
        $nome = "";
        $descricao = "";
        $carga_horaria = "";
        $data_inicio = "";
        $data_fim = "";
        $dias_semana = "";
        $hora_inicio = "";
        $hora_fim = "";
        $vagas = "";
        $status = "ATIVO";

        if ($_SERVER["REQUEST_METHOD"] == "POST")
        {
            // Receber dados do formulário
            $professor_id = $_POST["professor_id"] ?? "";
            $nome = trim($_POST["nome"] ?? "");
            $descricao = trim($_POST["descricao"] ?? "");
            $carga_horaria = $_POST["carga_horaria"] ?? "";
            $data_inicio = $_POST["data_inicio"] ?? "";
            $data_fim = $_POST["data_fim"] ?? "";
            $dias_semana = trim($_POST["dias_semana"] ?? "");
            $hora_inicio = $_POST["hora_inicio"] ?? "";
            $hora_fim = $_POST["hora_fim"] ?? "";
            $vagas = $_POST["vagas"] ?? "";
            $status = $_POST["status"] ?? "";

            $erro = "";

            // Validar professor
            $professorValido = false;

            if (is_array($professores))
            {
                foreach ($professores as $professor)
                {
                    if ((string)$professor->id_professor === (string)$professor_id)
                    {
                        $professorValido = true;
                        break;
                    }
                }
            }

            if (!$professorValido)
            {
                $erro = "Selecione um professor válido.";
            }

            // Validar campos obrigatórios
            else if (
                empty($nome) ||
                empty($descricao) ||
                empty($carga_horaria) ||
                empty($data_inicio) ||
                empty($data_fim) ||
                empty($dias_semana) ||
                empty($hora_inicio) ||
                empty($hora_fim) ||
                empty($vagas)
            )
            {
                $erro = "Preencha todos os campos obrigatórios.";
            }

            // Validar carga horária e vagas
            else if (
                filter_var($carga_horaria, FILTER_VALIDATE_INT) === false ||
                $carga_horaria < 1 ||
                $carga_horaria > 255 ||
                filter_var($vagas, FILTER_VALIDATE_INT) === false ||
                $vagas < 1 ||
                $vagas > 65535
            )
            {
                $erro = "Informe uma carga horária ou quantidade de vagas válida.";
            }

            // Validar datas
            else if (
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data_inicio) ||
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data_fim)
            )
            {
                $erro = "Informe datas válidas.";
            }
            else
            {
                $inicio = DateTime::createFromFormat('!Y-m-d', $data_inicio);
                $fim = DateTime::createFromFormat('!Y-m-d', $data_fim);

                if (
                    !$inicio ||
                    !$fim ||
                    $inicio->format('Y-m-d') !== $data_inicio ||
                    $fim->format('Y-m-d') !== $data_fim ||
                    $fim < $inicio
                )
                {
                    $erro = "Verifique as datas de início e término do curso.";
                }
            }

            // Validar horários
            if (empty($erro))
            {
                $horaInicioValida = preg_match(
                    '/^(?:[01]\d|2[0-3]):[0-5]\d$/',
                    $hora_inicio
                );

                $horaFimValida = preg_match(
                    '/^(?:[01]\d|2[0-3]):[0-5]\d$/',
                    $hora_fim
                );

                if (
                    !$horaInicioValida ||
                    !$horaFimValida ||
                    $hora_fim <= $hora_inicio
                )
                {
                    $erro = "Verifique os horários informados.";
                }
            }

            // Validar status
            if (empty($erro))
            {
                $statusPermitidos = array("ATIVO", "ENCERRADO", "INATIVO");

                if (!in_array($status, $statusPermitidos))
                {
                    $erro = "Selecione um status válido.";
                }
            }

            // Cadastrar curso
            if (empty($erro))
            {
                $curso = new Curso();

                $curso->setProfessorId($professor_id);
                $curso->setNome($nome);
                $curso->setDescricao($descricao);
                $curso->setCargaHoraria($carga_horaria);
                $curso->setDataInicio($data_inicio);
                $curso->setDataFim($data_fim);
                $curso->setDiasSemana($dias_semana);
                $curso->setHoraInicio($hora_inicio);
                $curso->setHoraFim($hora_fim);
                $curso->setVagas($vagas);
                $curso->setStatus($status);

                // Criar nova conexão para inserir
                $cursoDAO = new CursoDAO();

                $retorno = $cursoDAO->cadastrarCurso($curso);

                if ($retorno)
                {
                    header("Location: index.php?controle=CursoController&metodo=listar&sucesso=1");
                    exit();
                }
                else
                {
                    $erro = "Não foi possível cadastrar o curso. Tente novamente.";
                }
            }
        }

        require_once "Views/admin/cadastrar-curso.php";
    }


    // Editar um curso
    public function editar()
    {
        $this->verificarAdministrador();

        // Receber e validar o ID do curso
        $id_curso = filter_var(
            $_GET["id_curso"] ?? "",
            FILTER_VALIDATE_INT
        );

        if ($id_curso === false || $id_curso < 1)
        {
            http_response_code(400);
            die("ID do curso inválido.");
        }

        // Buscar o curso
        $cursoDAO = new CursoDAO();

        $cursoAtual = $cursoDAO->buscarCurso($id_curso);

        if ($cursoAtual === null)
        {
            die("Não foi possível consultar o curso.");
        }

        if ($cursoAtual === false)
        {
            http_response_code(404);
            die("Curso não encontrado.");
        }

        // Consultar professores disponíveis
        $cursoDAO = new CursoDAO();

        $professores = $cursoDAO->listarProfessores();

        if ($professores === null)
        {
            die("Não foi possível consultar os professores.");
        }

        // Preencher formulário com os dados atuais
        $professor_id = $cursoAtual->professor_id;
        $nome = $cursoAtual->nome;
        $descricao = $cursoAtual->descricao;
        $carga_horaria = $cursoAtual->carga_horaria;
        $data_inicio = $cursoAtual->data_inicio;
        $data_fim = $cursoAtual->data_fim;
        $dias_semana = $cursoAtual->dias_semana;
        $hora_inicio = substr($cursoAtual->hora_inicio, 0, 5);
        $hora_fim = substr($cursoAtual->hora_fim, 0, 5);
        $vagas = $cursoAtual->vagas;
        $status = $cursoAtual->status;

        $erro = "";

        $modoEdicao = true;
        $tituloFormulario = "Editar Curso";

        // Verificar envio do formulário
        if ($_SERVER["REQUEST_METHOD"] == "POST")
        {
            // Receber os dados enviados
            $professor_id = $_POST["professor_id"] ?? "";
            $nome = trim($_POST["nome"] ?? "");
            $descricao = trim($_POST["descricao"] ?? "");
            $carga_horaria = $_POST["carga_horaria"] ?? "";
            $data_inicio = $_POST["data_inicio"] ?? "";
            $data_fim = $_POST["data_fim"] ?? "";
            $dias_semana = trim($_POST["dias_semana"] ?? "");
            $hora_inicio = $_POST["hora_inicio"] ?? "";
            $hora_fim = $_POST["hora_fim"] ?? "";
            $vagas = $_POST["vagas"] ?? "";
            $status = $_POST["status"] ?? "";

            // Verificar professor selecionado
            $professorValido = false;

            foreach ($professores as $professor)
            {
                if ((string)$professor->id_professor === (string)$professor_id)
                {
                    $professorValido = true;
                    break;
                }
            }

            if (!$professorValido)
            {
                $erro = "Selecione um professor válido.";
            }

            // Verificar campos obrigatórios
            else if (
                empty($nome) ||
                empty($descricao) ||
                empty($carga_horaria) ||
                empty($data_inicio) ||
                empty($data_fim) ||
                empty($dias_semana) ||
                empty($hora_inicio) ||
                empty($hora_fim) ||
                empty($vagas)
            )
            {
                $erro = "Preencha todos os campos obrigatórios.";
            }

            // Validar carga horária e vagas
            else if (
                filter_var($carga_horaria, FILTER_VALIDATE_INT) === false ||
                $carga_horaria < 1 ||
                $carga_horaria > 255 ||
                filter_var($vagas, FILTER_VALIDATE_INT) === false ||
                $vagas < 1 ||
                $vagas > 65535
            )
            {
                $erro = "Informe uma carga horária ou quantidade de vagas válida.";
            }

            // Validar datas
            else if (
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data_inicio) ||
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data_fim)
            )
            {
                $erro = "Informe datas válidas.";
            }
            else
            {
                $inicio = DateTime::createFromFormat('!Y-m-d', $data_inicio);
                $fim = DateTime::createFromFormat('!Y-m-d', $data_fim);

                if (
                    !$inicio ||
                    !$fim ||
                    $inicio->format('Y-m-d') !== $data_inicio ||
                    $fim->format('Y-m-d') !== $data_fim ||
                    $fim < $inicio
                )
                {
                    $erro = "Verifique as datas de início e término do curso.";
                }
            }

            // Validar horários
            if (empty($erro))
            {
                $horaInicioValida = preg_match(
                    '/^(?:[01]\d|2[0-3]):[0-5]\d$/',
                    $hora_inicio
                );

                $horaFimValida = preg_match(
                    '/^(?:[01]\d|2[0-3]):[0-5]\d$/',
                    $hora_fim
                );

                if (
                    !$horaInicioValida ||
                    !$horaFimValida ||
                    $hora_fim <= $hora_inicio
                )
                {
                    $erro = "Verifique os horários informados.";
                }
            }

            // Validar status
            if (empty($erro))
            {
                $statusPermitidos = array(
                    "ATIVO",
                    "ENCERRADO",
                    "INATIVO"
                );

                if (!in_array($status, $statusPermitidos))
                {
                    $erro = "Selecione um status válido.";
                }
            }

            // Atualizar curso
            if (empty($erro))
            {
                $curso = new Curso();

                $curso->setProfessorId($professor_id);
                $curso->setNome($nome);
                $curso->setDescricao($descricao);
                $curso->setCargaHoraria($carga_horaria);
                $curso->setDataInicio($data_inicio);
                $curso->setDataFim($data_fim);
                $curso->setDiasSemana($dias_semana);
                $curso->setHoraInicio($hora_inicio);
                $curso->setHoraFim($hora_fim);
                $curso->setVagas($vagas);
                $curso->setStatus($status);

                $cursoDAO = new CursoDAO();

                $retorno = $cursoDAO->atualizarCurso($curso, $id_curso);

                if ($retorno)
                {
                    header(
                        "Location: index.php?controle=CursoController&metodo=listar&editado=1"
                    );
                    exit();
                }
                else
                {
                    $erro = "Não foi possível atualizar o curso. Tente novamente.";
                }
            }
        }

        // Exibir formulário preenchido
        require_once "Views/admin/cadastrar-curso.php";
    }

    // Excluir um curso
    public function excluir()
    {
        $this->verificarAdministrador();

        // A exclusão só pode acontecer por POST
        if ($_SERVER["REQUEST_METHOD"] != "POST")
        {
            http_response_code(405);
            die("Método não permitido.");
        }

        // Receber ID do curso
        $id_curso = filter_var(
            $_POST["id_curso"] ?? "",
            FILTER_VALIDATE_INT
        );

        if ($id_curso === false || $id_curso < 1)
        {
            header(
                "Location: index.php?controle=CursoController&metodo=listar&erro=1"
            );
            exit();
        }

        $cursoDAO = new CursoDAO();

        $retorno = $cursoDAO->excluirCurso($id_curso);

        if ($retorno)
        {
            header(
                "Location: index.php?controle=CursoController&metodo=listar&excluido=1"
            );
            exit();
        }
        else
        {
            header(
                "Location: index.php?controle=CursoController&metodo=listar&erro=1"
            );
            exit();
        }
    }


    // Exibir catalogo publico de cursos
    public function disponiveis()
    {
        $cursoDAO = new CursoDAO();

        $cursos = $cursoDAO->listarCursosDisponiveis();

        $erro = "";

        if ($cursos === null)
        {
            $erro = "Não foi possível consultar os cursos disponíveis.";
        }

        require_once "Views/cursos-disponiveis.php";
    }

}

?>
