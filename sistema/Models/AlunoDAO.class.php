
<?php

require_once "Conexao.class.php";

class AlunoDAO extends Conexao
{
    public function __construct($db = null)
    {
        parent::__construct($db);
    }

    // Listar alunos cadastrados
    public function listarAlunos()
    {
        $sql = "SELECT
                    id_usuario,
                    nome_completo,
                    cpf,
                    email,
                    telefone,
                    municipio,
                    uf,
                    criado_em
                FROM usuarios
                WHERE tipo_usuario = 'ALUNO'
                AND deletado_em IS NULL
                ORDER BY nome_completo";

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
}

?>
