
<?php

require_once "Conexao.class.php";
require_once "Curso.class.php";

class CursoDAO extends Conexao
{
    public function __construct($db = null)
    {
        parent::__construct($db);
    }

    // Listar professores disponíveis
    public function listarProfessores()
    {
        $sql = "SELECT p.id_professor, u.nome_completo
                FROM professores p
                INNER JOIN usuarios u
                    ON p.usuario_id = u.id_usuario
                WHERE p.deletado_em IS NULL
                AND u.deletado_em IS NULL
                AND u.tipo_usuario = 'PROFESSOR'
                ORDER BY u.nome_completo";

        try
        {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            $retorno = $stmt->fetchAll(PDO::FETCH_OBJ);

            $this->db = null;

            return $retorno;
        }
        catch(PDOException $e)
        {
            $this->db = null;
            return null;
        }
    }

    // Cadastrar curso
    public function cadastrarCurso($curso)
    {
        $sql = "INSERT INTO cursos
                (
                    professor_id,
                    nome,
                    descricao,
                    carga_horaria,
                    data_inicio,
                    data_fim,
                    dias_semana,
                    hora_inicio,
                    hora_fim,
                    vagas,
                    status,
                    url_inscricao,
                    descricao_link,
                    link_ativo
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NULL, NULL, FALSE)";

        try
        {
            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(1, $curso->getProfessorId(), PDO::PARAM_INT);
            $stmt->bindValue(2, $curso->getNome(), PDO::PARAM_STR);
            $stmt->bindValue(3, $curso->getDescricao(), PDO::PARAM_STR);
            $stmt->bindValue(4, $curso->getCargaHoraria(), PDO::PARAM_INT);
            $stmt->bindValue(5, $curso->getDataInicio(), PDO::PARAM_STR);
            $stmt->bindValue(6, $curso->getDataFim(), PDO::PARAM_STR);
            $stmt->bindValue(7, $curso->getDiasSemana(), PDO::PARAM_STR);
            $stmt->bindValue(8, $curso->getHoraInicio(), PDO::PARAM_STR);
            $stmt->bindValue(9, $curso->getHoraFim(), PDO::PARAM_STR);
            $stmt->bindValue(10, $curso->getVagas(), PDO::PARAM_INT);
            $stmt->bindValue(11, $curso->getStatus(), PDO::PARAM_STR);

            $retorno = $stmt->execute();

            $this->db = null;

            return $retorno;
        }
        catch(PDOException $e)
        {
            $this->db = null;
            return false;
        }
    }

    // Listar cursos cadastrados
    public function listarCursos()
    {
        $sql = "SELECT
                    c.id_curso,
                    c.nome,
                    c.descricao,
                    c.carga_horaria,
                    c.data_inicio,
                    c.data_fim,
                    c.dias_semana,
                    c.hora_inicio,
                    c.hora_fim,
                    c.vagas,
                    c.status,
                    u.nome_completo AS nome_professor
                FROM cursos c
                LEFT JOIN professores p
                    ON c.professor_id = p.id_professor
                    AND p.deletado_em IS NULL
                LEFT JOIN usuarios u
                    ON p.usuario_id = u.id_usuario
                    AND u.deletado_em IS NULL
                WHERE c.deletado_em IS NULL
                ORDER BY c.id_curso DESC";

        try
        {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            $retorno = $stmt->fetchAll(PDO::FETCH_OBJ);

            $this->db = null;

            return $retorno;
        }
        catch(PDOException $e)
        {
            $this->db = null;
            return null;
        }
    }
    

    // Buscar um curso pelo seu ID
    public function buscarCurso($id_curso)
    {
        $sql = "SELECT *
                FROM cursos
                WHERE id_curso = ?
                AND deletado_em IS NULL";

        try
        {
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(1, $id_curso, PDO::PARAM_INT);
            $stmt->execute();

            $retorno = $stmt->fetch(PDO::FETCH_OBJ);

            $this->db = null;

            return $retorno;
        }
        catch(PDOException $e)
        {
            $this->db = null;
            return null;
        }
    }

    // Atualizar os dados de um curso
    public function atualizarCurso($curso, $id_curso)
    {
        $sql = "UPDATE cursos SET
                    professor_id = ?,
                    nome = ?,
                    descricao = ?,
                    carga_horaria = ?,
                    data_inicio = ?,
                    data_fim = ?,
                    dias_semana = ?,
                    hora_inicio = ?,
                    hora_fim = ?,
                    vagas = ?,
                    status = ?
                WHERE id_curso = ?
                AND deletado_em IS NULL";

        try
        {
            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(1, $curso->getProfessorId(), PDO::PARAM_INT);
            $stmt->bindValue(2, $curso->getNome(), PDO::PARAM_STR);
            $stmt->bindValue(3, $curso->getDescricao(), PDO::PARAM_STR);
            $stmt->bindValue(4, $curso->getCargaHoraria(), PDO::PARAM_INT);
            $stmt->bindValue(5, $curso->getDataInicio(), PDO::PARAM_STR);
            $stmt->bindValue(6, $curso->getDataFim(), PDO::PARAM_STR);
            $stmt->bindValue(7, $curso->getDiasSemana(), PDO::PARAM_STR);
            $stmt->bindValue(8, $curso->getHoraInicio(), PDO::PARAM_STR);
            $stmt->bindValue(9, $curso->getHoraFim(), PDO::PARAM_STR);
            $stmt->bindValue(10, $curso->getVagas(), PDO::PARAM_INT);
            $stmt->bindValue(11, $curso->getStatus(), PDO::PARAM_STR);
            $stmt->bindValue(12, $id_curso, PDO::PARAM_INT);

            $retorno = $stmt->execute();

            $this->db = null;

            return $retorno;
        }
        catch(PDOException $e)
        {
            $this->db = null;
            return false;
        }
    }

    // Excluir um curso logicamente
    public function excluirCurso($id_curso)
    {
        $sql = "UPDATE cursos
                SET deletado_em = CURRENT_TIMESTAMP
                WHERE id_curso = ?
                AND deletado_em IS NULL";

        try
        {
            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(1, $id_curso, PDO::PARAM_INT);

            $stmt->execute();

            $retorno = ($stmt->rowCount() > 0);

            $this->db = null;

            return $retorno;
        }
        catch(PDOException $e)
        {
            $this->db = null;
            return false;
        }
    }


    // Listar cursos disponíveis para o público
    public function listarCursosDisponiveis()
    {
        $sql = "SELECT
                    c.id_curso,
                    c.nome,
                    c.descricao,
                    c.carga_horaria,
                    c.data_inicio,
                    c.data_fim,
                    c.dias_semana,
                    c.hora_inicio,
                    c.hora_fim,
                    c.vagas,
                    u.nome_completo AS nome_professor
                FROM cursos c
                LEFT JOIN professores p
                    ON c.professor_id = p.id_professor
                    AND p.deletado_em IS NULL
                LEFT JOIN usuarios u
                    ON p.usuario_id = u.id_usuario
                    AND u.deletado_em IS NULL
                WHERE c.status = 'ATIVO'
                AND c.deletado_em IS NULL
                AND c.data_fim >= CURDATE()
                ORDER BY c.data_inicio, c.nome";

        try
        {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            $retorno = $stmt->fetchAll(PDO::FETCH_OBJ);

            $this->db = null;

            return $retorno;
        }
        catch(PDOException $e)
        {
            $this->db = null;
            return null;
        }
    }

    // Buscar um curso disponível pelo ID
    public function buscarCursoDisponivel($id_curso)
    {
        $sql = "SELECT
                    id_curso,
                    nome,
                    descricao,
                    carga_horaria,
                    data_inicio,
                    data_fim,
                    dias_semana,
                    hora_inicio,
                    hora_fim,
                    vagas
                FROM cursos
                WHERE id_curso = ?
                AND status = 'ATIVO'
                AND deletado_em IS NULL
                AND data_fim >= CURDATE()";

        try
        {
            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(1, $id_curso, PDO::PARAM_INT);

            $stmt->execute();

            $retorno = $stmt->fetch(PDO::FETCH_OBJ);

            $this->db = null;

            return $retorno ? $retorno : false;
        }
        catch(PDOException $e)
        {
            $this->db = null;
            return null;
        }
    }

}

?>
