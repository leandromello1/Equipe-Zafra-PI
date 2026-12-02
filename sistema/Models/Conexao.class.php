
<?php
    abstract class Conexao
    {
        public function __construct(protected $db = null)
        {
            $parametros = "mysql:host=localhost;dbname=plataforma_zafra;charset=utf8mb4";

            try
            {
                $this->db = new PDO($parametros, "root", "");
            }
            catch(PDOException $e)
            {
                echo $e->getMessage();
                die("Tente mais tarde!");
            }
        }
    }
?>
