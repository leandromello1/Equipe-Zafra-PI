<?php

require_once "Models/Conexao.class.php";
require_once "Models/Curso.class.php";
require_once "Models/CursoDAO.class.php";
require_once "Models/Inscricao.class.php";
require_once "Models/InscricaoDAO.class.php";

class InscricaoController
{
    // Verificar se o usuario esta logado como aluno
    private function verificarAluno()
    {
        if (session_status() === PHP_SESSION_NONE)
        {
            session_start();
        }

        // Verificar se o usuario esta logado
        if (!isset($_SESSION["id_usuario"]))
        {
            header("Location: index.php?controle=UsuarioController&metodo=login");
            exit();
        }

        // Verificar tipo de usuario
        if (($_SESSION["tipo_usuario"] ?? "") !== "ALUNO")
        {
            http_response_code(403);
            die("Acesso negado! Esta área é exclusiva para alunos.");
        }
    }


    // Verificar acesso administrativo
    private function verificarAdministrador()
    {
        if (session_status() === PHP_SESSION_NONE)
        {
            session_start();
        }

        // Verificar se o usuario esta logado
        if (!isset($_SESSION["id_usuario"]))
        {
            header("Location: index.php?controle=UsuarioController&metodo=login");
            exit();
        }

        // Verificar permissao administrativa
        if (
            ($_SESSION["tipo_usuario"] ?? "") !== "PROFESSOR"
            || empty($_SESSION["admin"])
        )
        {
            http_response_code(403);
            die("Acesso negado! Apenas administradores podem acessar esta página.");
        }
    }


    // =====================================================
    // METODO: SOLICITAR
    // Solicitar inscricao em um curso
    // =====================================================

    public function solicitar()
    {
        if (session_status() === PHP_SESSION_NONE)
        {
            session_start();
        }

        // Recuperar ID enviado pela pagina ou salvo na sessao
        $idRecebido = $_GET["id_curso"]
            ?? $_SESSION["curso_inscricao_pendente"]
            ?? "";

        $id_curso = filter_var($idRecebido, FILTER_VALIDATE_INT);

        if ($id_curso === false || $id_curso < 1)
        {
            http_response_code(400);
            die("Curso inválido.");
        }

        // Se nao estiver logado, guardar curso e encaminhar para login
        if (!isset($_SESSION["id_usuario"]))
        {
            $_SESSION["curso_inscricao_pendente"] = $id_curso;

            header("Location: index.php?controle=UsuarioController&metodo=login");
            exit();
        }

        // Permitir inscricao somente para alunos
        if (($_SESSION["tipo_usuario"] ?? "") !== "ALUNO")
        {
            http_response_code(403);
            die("Somente alunos podem solicitar inscrição em cursos.");
        }

        // Manter curso selecionado na sessao
        $_SESSION["curso_inscricao_pendente"] = $id_curso;

        // Consultar curso
        $cursoDAO = new CursoDAO();

        $curso = $cursoDAO->buscarCursoDisponivel($id_curso);

        if ($curso === null)
        {
            die("Não foi possível consultar o curso.");
        }

        if ($curso === false)
        {
            unset($_SESSION["curso_inscricao_pendente"]);

            http_response_code(404);
            die("Curso não encontrado ou não está disponível para inscrição.");
        }

        $erro = "";
        $mensagem = "";
        $inscricaoExistente = false;

        // Verificar se ja existe inscricao
        $inscricaoDAO = new InscricaoDAO();

        $existente = $inscricaoDAO->verificarInscricao(
            $_SESSION["id_usuario"],
            $id_curso
        );

        if ($existente === null)
        {
            $erro = "Não foi possível verificar sua inscrição.";
        }
        else if ($existente !== false)
        {
            $inscricaoExistente = true;

            unset($_SESSION["curso_inscricao_pendente"]);

            $mensagem = "Você já possui uma solicitação para este curso. Situação atual: "
                . $existente->status . ".";
        }

        // Processar confirmacao do formulario
        if (
            $_SERVER["REQUEST_METHOD"] == "POST"
            && empty($erro)
            && !$inscricaoExistente
        )
        {
            $inscricao = new Inscricao();

            $inscricao->setUsuarioId($_SESSION["id_usuario"]);
            $inscricao->setCursoId($id_curso);

            $inscricaoDAO = new InscricaoDAO();

            $retorno = $inscricaoDAO->cadastrarInscricao($inscricao);

            // Inscricao confirmada ou colocada na lista de espera
            if (
                $retorno === "CONFIRMADA"
                || $retorno === "LISTA_ESPERA"
            )
            {
                unset($_SESSION["curso_inscricao_pendente"]);

                header(
                    "Location: index.php?controle=InscricaoController&metodo=minhasInscricoes&sucesso=1&status=" . $retorno
                );

                exit();
            }
            // Inscricao duplicada
            else if ($retorno === "DUPLICADA")
            {
                unset($_SESSION["curso_inscricao_pendente"]);

                $inscricaoExistente = true;

                $mensagem = "Você já possui uma solicitação para este curso.";
            }
            else
            {
                $erro = "Não foi possível registrar sua inscrição. Tente novamente.";
            }
        }

        require_once "Views/solicitar-inscricao.php";
    }


    // =====================================================
    // METODO: MINHAS INSCRICOES
    // Consultar inscricoes do aluno
    // =====================================================

    public function minhasInscricoes()
    {
        $this->verificarAluno();

        $inscricaoDAO = new InscricaoDAO();

        $inscricoes = $inscricaoDAO->listarMinhasInscricoes(
            $_SESSION["id_usuario"]
        );

        $erro = "";
        $sucesso = "";

        // Verificar mensagem de sucesso
        if (isset($_GET["sucesso"]) && $_GET["sucesso"] == 1)
        {
            if (
                isset($_GET["status"])
                && $_GET["status"] == "CONFIRMADA"
            )
            {
                $sucesso = "Sua inscrição foi confirmada automaticamente! Você garantiu sua vaga.";
            }
            else if (
                isset($_GET["status"])
                && $_GET["status"] == "LISTA_ESPERA"
            )
            {
                $sucesso = "As vagas foram preenchidas. Sua inscrição foi registrada na lista de espera.";
            }
            else
            {
                $sucesso = "Solicitação de inscrição registrada com sucesso!";
            }
        }

        // Verificar erro na consulta
        if ($inscricoes === null)
        {
            $erro = "Não foi possível consultar suas inscrições.";
        }

        require_once "Views/minhas-inscricoes.php";
    }


    // =====================================================
    // METODO: LISTAR CURSOS
    // Listar cursos para gerenciamento administrativo
    // =====================================================

    public function listarCursos()
    {
        $this->verificarAdministrador();

        $inscricaoDAO = new InscricaoDAO();

        $cursos = $inscricaoDAO->listarCursosComInscricoes();

        $erro = "";

        if ($cursos === null)
        {
            $erro = "Não foi possível consultar os cursos.";
        }

        require_once "Views/admin/inscricoes-cursos.php";
    }


    // =====================================================
    // METODO: GERENCIAR
    // Consultar inscricoes de um curso
    // =====================================================

    public function gerenciar()
    {
        $this->verificarAdministrador();

        // Validar ID do curso
        $id_curso = filter_var(
            $_GET["id_curso"] ?? "",
            FILTER_VALIDATE_INT
        );

        if ($id_curso === false || $id_curso < 1)
        {
            http_response_code(400);
            die("ID do curso inválido.");
        }

        // Buscar dados do curso
        $cursoDAO = new CursoDAO();

        $curso = $cursoDAO->buscarCurso($id_curso);

        if ($curso === null)
        {
            die("Não foi possível consultar o curso.");
        }

        if ($curso === false)
        {
            http_response_code(404);
            die("Curso não encontrado.");
        }

        // Buscar inscricoes do curso
        $inscricaoDAO = new InscricaoDAO();

        $inscricoes = $inscricaoDAO->listarInscricoesPorCurso(
            $id_curso
        );

        $erro = "";
        $sucesso = "";

        // Mensagens de retorno
        if (isset($_GET["resultado"]))
        {
            if ($_GET["resultado"] == "confirmada")
            {
                $sucesso = "Inscrição confirmada com sucesso!";
            }
            else if ($_GET["resultado"] == "recusada")
            {
                $sucesso = "Inscrição recusada com sucesso!";
            }
        }

        // Verificar erro na atualizacao
        if (isset($_GET["erro"]))
        {
            $erro = "Não foi possível atualizar a inscrição.";
        }

        if ($inscricoes === null)
        {
            $erro = "Não foi possível consultar as inscrições.";
        }

        require_once "Views/admin/inscricoes-curso.php";
    }


    // =====================================================
    // METODO: ALTERAR STATUS
    // Confirmar ou recusar inscricao
    // =====================================================

    public function alterarStatus()
    {
        $this->verificarAdministrador();

        // Permitir alteracao somente por POST
        if ($_SERVER["REQUEST_METHOD"] != "POST")
        {
            http_response_code(405);
            die("Método não permitido.");
        }

        // Receber ID da inscricao
        $id_inscricao = filter_var(
            $_POST["id_inscricao"] ?? "",
            FILTER_VALIDATE_INT
        );

        $acao = $_POST["acao"] ?? "";

        if ($id_inscricao === false || $id_inscricao < 1)
        {
            die("ID da inscrição inválido.");
        }

        // Definir novo status
        if ($acao == "confirmar")
        {
            $novoStatus = "CONFIRMADA";
        }
        else if ($acao == "recusar")
        {
            $novoStatus = "RECUSADA";
        }
        else
        {
            die("Ação inválida.");
        }

        // Buscar inscricao
        $inscricaoDAO = new InscricaoDAO();

        $inscricao = $inscricaoDAO->buscarInscricaoParaAdministracao(
            $id_inscricao
        );

        if ($inscricao === null)
        {
            die("Não foi possível consultar a inscrição.");
        }

        if ($inscricao === false)
        {
            die("Inscrição não encontrada.");
        }

        // Verificar se a inscricao pode ser alterada
        if (
            $inscricao->status != "LISTA_ESPERA"
            && $inscricao->status != "AGUARDANDO_APROVACAO"
        )
        {
            header(
                "Location: index.php?controle=InscricaoController&metodo=gerenciar&id_curso="
                . (int)$inscricao->curso_id . "&erro=1"
            );

            exit();
        }

        // Atualizar status
        $inscricaoDAO = new InscricaoDAO();

        $retorno = $inscricaoDAO->atualizarStatusInscricao(
            $id_inscricao,
            $novoStatus
        );

        if ($retorno)
        {
            $resultado = ($novoStatus == "CONFIRMADA")
                ? "confirmada"
                : "recusada";

            header(
                "Location: index.php?controle=InscricaoController&metodo=gerenciar&id_curso="
                . (int)$inscricao->curso_id
                . "&resultado=" . $resultado
            );

            exit();
        }

        header(
            "Location: index.php?controle=InscricaoController&metodo=gerenciar&id_curso="
            . (int)$inscricao->curso_id . "&erro=1"
        );

        exit();
    }

}

?>
