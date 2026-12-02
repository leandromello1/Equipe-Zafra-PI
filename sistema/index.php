
<?php
    if(isset($_GET["controle"]) && isset($_GET["metodo"]))
    {
        // Receber os parametros da requisicao
        $controle = $_GET["controle"];
        $metodo = $_GET["metodo"];

        // Definir os controles e metodos permitidos
        $rotasPermitidas = [
            "UsuarioController" => ["inserir", "login", "logout"],
            "CursoController" => [
                "listar",
                "cadastrar",
                "editar",
                "excluir",
                "disponiveis"
            ],
            "ProfessorController" => ["listar", "cadastrar"],
            "AlunoController" => ["listar"],
            "InscricaoController" => [
                "solicitar",
                "minhasInscricoes",
                "listarCursos",
                "gerenciar",
                "alterarStatus"
            ]
        ];

        // Verificar se a rota existe
        if(
            is_string($controle) &&
            is_string($metodo) &&
            isset($rotasPermitidas[$controle]) &&
            in_array($metodo, $rotasPermitidas[$controle], true)
        )
        {
            require_once "Controllers/$controle.class.php";

            $obj = new $controle();

            $obj->$metodo();
        }
        else
        {
            http_response_code(404);
            echo "Pagina nao encontrada.";
        }
    }
    else
    {
        // Sem parametros, retornar ao portal principal
        header("Location: ../index.html");
        die();
    }
?>
