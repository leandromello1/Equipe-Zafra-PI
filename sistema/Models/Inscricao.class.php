<?php

class Inscricao
{
    private $usuario_id;
    private $curso_id;

    public function setUsuarioId($usuario_id)
    {
        $this->usuario_id = $usuario_id;
    }

    public function getUsuarioId()
    {
        return $this->usuario_id;
    }

    public function setCursoId($curso_id)
    {
        $this->curso_id = $curso_id;
    }

    public function getCursoId()
    {
        return $this->curso_id;
    }
}

?>
