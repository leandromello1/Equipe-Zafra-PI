
<?php

require_once "Models/Conexao.class.php";
require_once "Models/AlunoDAO.class.php";

class AlunoController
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

    // Listar alunos
    public function listar()
    {
        $this->verificarAdministrador();

        $alunoDAO = new AlunoDAO();

        $alunos = $alunoDAO->listarAlunos();

        $erro = "";

        if ($alunos === null)
        {
            $erro = "Não foi possível consultar os alunos.";
        }

        require_once "Views/admin/alunos.php";
    }
}

?>
