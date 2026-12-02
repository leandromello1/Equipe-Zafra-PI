
<?php

require_once "Conexao.class.php";
require_once "Usuario.class.php";
require_once "Professor.class.php";

class ProfessorDAO extends Conexao
{
    public function __construct($db = null)
    {
        parent::__construct($db);
    }

    // Cadastrar professor e sua conta de usuario
    public function cadastrarProfessor($usuario, $professor)
    {
        try
        {
            // Iniciar transacao
            $this->db->beginTransaction();

            // Cadastrar usuario
            $sql = "INSERT INTO usuarios
                    (
                        nome_completo,
                        cpf,
                        email,
                        senha,
                        endereco,
                        bairro,
                        cep,
                        municipio,
                        uf,
                        telefone,
                        data_nascimento,
                        tipo_usuario,
                        admin
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'PROFESSOR', FALSE)";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(1, $usuario->getNome_Completo(), PDO::PARAM_STR);
            $stmt->bindValue(2, $usuario->getCpf(), PDO::PARAM_STR);
            $stmt->bindValue(3, $usuario->getEmail(), PDO::PARAM_STR);
            $stmt->bindValue(4, $usuario->getSenha(), PDO::PARAM_STR);
            $stmt->bindValue(5, $usuario->getEndereco(), PDO::PARAM_STR);
            $stmt->bindValue(6, $usuario->getBairro(), PDO::PARAM_STR);
            $stmt->bindValue(7, $usuario->getCep(), PDO::PARAM_STR);
            $stmt->bindValue(8, $usuario->getMunicipio(), PDO::PARAM_STR);
            $stmt->bindValue(9, $usuario->getUf(), PDO::PARAM_STR);
            $stmt->bindValue(10, $usuario->getTelefone(), PDO::PARAM_STR);
            $stmt->bindValue(11, $usuario->getData_Nascimento(), PDO::PARAM_STR);

            $stmt->execute();

            // Recuperar ID do usuario cadastrado
            $id_usuario = $this->db->lastInsertId();

            // Cadastrar registro na tabela professores
            $sql = "INSERT INTO professores
                    (
                        usuario_id,
                        especialidade
                    )
                    VALUES (?, ?)";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(1, $id_usuario, PDO::PARAM_INT);
            $stmt->bindValue(2, $professor->getEspecialidade(), PDO::PARAM_STR);

            $stmt->execute();

            // Confirmar transacao
            $this->db->commit();

            $this->db = null;

            return true;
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

    // Listar professores cadastrados
    public function listarProfessores()
    {
        $sql = "SELECT
                    p.id_professor,
                    u.id_usuario,
                    u.nome_completo,
                    u.cpf,
                    u.email,
                    u.telefone,
                    p.especialidade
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
}

?>
