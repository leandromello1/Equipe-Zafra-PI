<?php

require_once "Conexao.class.php";
require_once "Inscricao.class.php";

class InscricaoDAO extends Conexao
{
    public function __construct($db = null)
    {
        parent::__construct($db);
    }

    // Verificar se o aluno ja possui inscricao nesse curso
    public function verificarInscricao($usuario_id, $curso_id)
    {
        $sql = "SELECT id_inscricao, status
                FROM inscricoes
                WHERE usuario_id = ?
                AND curso_id = ?
                AND deletado_em IS NULL";

        try
        {
            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(1, $usuario_id, PDO::PARAM_INT);
            $stmt->bindValue(2, $curso_id, PDO::PARAM_INT);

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

    
    // Cadastrar solicitacao de inscricao
    public function cadastrarInscricao($inscricao)
    {
        try
        {
            // Iniciar transacao
            $this->db->beginTransaction();

            // Consultar e bloquear o curso durante a operacao
            $sql = "SELECT vagas
                    FROM cursos
                    WHERE id_curso = ?
                    AND status = 'ATIVO'
                    AND deletado_em IS NULL
                    AND data_fim >= CURDATE()
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(
                1,
                $inscricao->getCursoId(),
                PDO::PARAM_INT
            );

            $stmt->execute();

            $curso = $stmt->fetch(PDO::FETCH_OBJ);

            if (!$curso)
            {
                $this->db->rollBack();
                $this->db = null;

                return false;
            }

            // Verificar se o aluno ja possui inscricao
            $sql = "SELECT id_inscricao
                    FROM inscricoes
                    WHERE usuario_id = ?
                    AND curso_id = ?
                    AND deletado_em IS NULL
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(
                1,
                $inscricao->getUsuarioId(),
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                2,
                $inscricao->getCursoId(),
                PDO::PARAM_INT
            );

            $stmt->execute();

            $existente = $stmt->fetch(PDO::FETCH_OBJ);

            if ($existente)
            {
                $this->db->commit();
                $this->db = null;

                return "DUPLICADA";
            }

            // Contar alunos com inscricoes confirmadas
            $sql = "SELECT COUNT(*) AS total_confirmadas
                    FROM inscricoes
                    WHERE curso_id = ?
                    AND status = 'CONFIRMADA'
                    AND deletado_em IS NULL";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(
                1,
                $inscricao->getCursoId(),
                PDO::PARAM_INT
            );

            $stmt->execute();

            $resultado = $stmt->fetch(PDO::FETCH_OBJ);

            $totalConfirmadas = (int)$resultado->total_confirmadas;

            // Definir automaticamente o status
            if ($totalConfirmadas < (int)$curso->vagas)
            {
                $status = "CONFIRMADA";
            }
            else
            {
                $status = "LISTA_ESPERA";
            }

            // Cadastrar inscricao
            $sql = "INSERT INTO inscricoes
                    (
                        usuario_id,
                        curso_id,
                        data_inscricao,
                        status
                    )
                    VALUES (?, ?, CURRENT_TIMESTAMP, ?)";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(
                1,
                $inscricao->getUsuarioId(),
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                2,
                $inscricao->getCursoId(),
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                3,
                $status,
                PDO::PARAM_STR
            );

            $stmt->execute();

            // Confirmar transacao
            $this->db->commit();

            $this->db = null;

            return $status;
        }
        catch(PDOException $e)
        {
            // Desfazer operacoes em caso de erro
            if ($this->db && $this->db->inTransaction())
            {
                $this->db->rollBack();
            }

            $this->db = null;

            return false;
        }
    }

    // Listar inscricoes de um aluno
    public function listarMinhasInscricoes($usuario_id)
    {
        $sql = "SELECT
                    i.id_inscricao,
                    i.data_inscricao,
                    i.status,
                    c.id_curso,
                    c.nome,
                    c.carga_horaria,
                    c.data_inicio,
                    c.data_fim,
                    c.dias_semana,
                    c.hora_inicio,
                    c.hora_fim
                FROM inscricoes i
                INNER JOIN cursos c
                    ON i.curso_id = c.id_curso
                WHERE i.usuario_id = ?
                AND i.deletado_em IS NULL
                ORDER BY i.data_inscricao DESC";

        try
        {
            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(1, $usuario_id, PDO::PARAM_INT);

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


    // Listar cursos com resumo das inscricoes
    public function listarCursosComInscricoes()
    {
        $sql = "SELECT
                    c.id_curso,
                    c.nome,
                    c.vagas,
                    c.status,
                    c.data_inicio,
                    c.data_fim,

                    COUNT(i.id_inscricao) AS total_inscricoes,

                    SUM(
                        CASE
                            WHEN i.status = 'CONFIRMADA' THEN 1
                            ELSE 0
                        END
                    ) AS total_confirmadas,

                    SUM(
                        CASE
                            WHEN i.status = 'LISTA_ESPERA' THEN 1
                            ELSE 0
                        END
                    ) AS total_lista_espera,

                    SUM(
                        CASE
                            WHEN i.status = 'AGUARDANDO_APROVACAO' THEN 1
                            ELSE 0
                        END
                    ) AS total_aguardando

                FROM cursos c

                LEFT JOIN inscricoes i
                    ON c.id_curso = i.curso_id
                    AND i.deletado_em IS NULL

                WHERE c.deletado_em IS NULL

                GROUP BY
                    c.id_curso,
                    c.nome,
                    c.vagas,
                    c.status,
                    c.data_inicio,
                    c.data_fim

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

    // Listar inscricoes de um curso especifico
    public function listarInscricoesPorCurso($curso_id)
    {
        $sql = "SELECT
                    i.id_inscricao,
                    i.usuario_id,
                    i.curso_id,
                    i.data_inscricao,
                    i.status,
                    u.nome_completo,
                    u.cpf,
                    u.email,
                    u.telefone

                FROM inscricoes i

                INNER JOIN usuarios u
                    ON i.usuario_id = u.id_usuario

                WHERE i.curso_id = ?
                AND i.deletado_em IS NULL
                AND u.deletado_em IS NULL

                ORDER BY i.data_inscricao ASC, i.id_inscricao ASC";

        try
        {
            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(1, $curso_id, PDO::PARAM_INT);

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

    // Buscar inscricao para administracao
    public function buscarInscricaoParaAdministracao($id_inscricao)
    {
        $sql = "SELECT
                    id_inscricao,
                    curso_id,
                    status
                FROM inscricoes
                WHERE id_inscricao = ?
                AND deletado_em IS NULL";

        try
        {
            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(1, $id_inscricao, PDO::PARAM_INT);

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

    // Atualizar status de uma inscricao
    public function atualizarStatusInscricao($id_inscricao, $status)
    {
        $sql = "UPDATE inscricoes
                SET status = ?
                WHERE id_inscricao = ?
                AND deletado_em IS NULL
                AND status IN ('LISTA_ESPERA', 'AGUARDANDO_APROVACAO')";

        try
        {
            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(1, $status, PDO::PARAM_STR);
            $stmt->bindValue(2, $id_inscricao, PDO::PARAM_INT);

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

}

?>
