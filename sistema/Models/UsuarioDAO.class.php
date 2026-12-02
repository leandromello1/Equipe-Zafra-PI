
<?php
    class UsuarioDAO extends Conexao
    {
        public function __construct($db = null)
        {
            parent::__construct($db);
        }

        public function verificarCadastro($cpf, $email)
        {
            $sql = "SELECT cpf, email FROM usuarios
                    WHERE cpf = ? OR email = ?";

            try
            {
                $stm = $this->db->prepare($sql);

                $stm->bindValue(1, $cpf);
                $stm->bindValue(2, $email);

                $stm->execute();

                $resultado = $stm->fetchAll(PDO::FETCH_OBJ);

                // Fechar a conexao
                $this->db = null;

                return $resultado;
            }
            catch(PDOException $e)
            {
                $this->db = null;
                return null;
            }
        }

        public function verificarUsuario($usuario)
        {
            $sql = "SELECT
                        id_usuario,
                        nome_completo,
                        email,
                        senha,
                        tipo_usuario,
                        admin
                    FROM usuarios
                    WHERE email = ?
                    AND deletado_em IS NULL";

            try
            {
                $stm = $this->db->prepare($sql);

                $stm->bindValue(1, $usuario->getEmail());

                $stm->execute();

                $resultado = $stm->fetchAll(PDO::FETCH_OBJ);

                // Fechar a conexao
                $this->db = null;

                return $resultado;
            }
            catch(PDOException $e)
            {
                $this->db = null;
                return null;
            }
        }

        public function cadastrarUsuario($usuario)
        {
            $sql = "INSERT INTO usuarios (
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
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            try
            {
                // Preparar a frase SQL
                $stm = $this->db->prepare($sql);

                // Substituir os pontos de interrogacao pelos valores
                $stm->bindValue(1, $usuario->getNome_completo());
                $stm->bindValue(2, $usuario->getCpf());
                $stm->bindValue(3, $usuario->getEmail());
                $stm->bindValue(4, $usuario->getSenha());
                $stm->bindValue(5, $usuario->getEndereco());
                $stm->bindValue(6, $usuario->getBairro());
                $stm->bindValue(7, $usuario->getCep());
                $stm->bindValue(8, $usuario->getMunicipio());
                $stm->bindValue(9, $usuario->getUf());
                $stm->bindValue(10, $usuario->getTelefone());
                $stm->bindValue(11, $usuario->getData_nascimento());
                $stm->bindValue(12, $usuario->getTipo_usuario());
                $stm->bindValue(13, $usuario->getAdmin(), PDO::PARAM_BOOL);

                // Executar o comando
                $stm->execute();

                // Fechar a conexao
                $this->db = null;

                return "Usuário cadastrado com sucesso";
            }
            catch(PDOException $e)
            {
                // Fechar a conexao
                $this->db = null;

                return "Erro ao cadastrar usuário";
            }
        }
    }
?>
