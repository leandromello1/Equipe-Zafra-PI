
<?php

class Curso
{
    private $professor_id;
    private $nome;
    private $descricao;
    private $carga_horaria;
    private $data_inicio;
    private $data_fim;
    private $dias_semana;
    private $hora_inicio;
    private $hora_fim;
    private $vagas;
    private $status;

    public function setProfessorId($professor_id)
    {
        $this->professor_id = $professor_id;
    }

    public function getProfessorId()
    {
        return $this->professor_id;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
    }

    public function getDescricao()
    {
        return $this->descricao;
    }

    public function setCargaHoraria($carga_horaria)
    {
        $this->carga_horaria = $carga_horaria;
    }

    public function getCargaHoraria()
    {
        return $this->carga_horaria;
    }

    public function setDataInicio($data_inicio)
    {
        $this->data_inicio = $data_inicio;
    }

    public function getDataInicio()
    {
        return $this->data_inicio;
    }

    public function setDataFim($data_fim)
    {
        $this->data_fim = $data_fim;
    }

    public function getDataFim()
    {
        return $this->data_fim;
    }

    public function setDiasSemana($dias_semana)
    {
        $this->dias_semana = $dias_semana;
    }

    public function getDiasSemana()
    {
        return $this->dias_semana;
    }

    public function setHoraInicio($hora_inicio)
    {
        $this->hora_inicio = $hora_inicio;
    }

    public function getHoraInicio()
    {
        return $this->hora_inicio;
    }

    public function setHoraFim($hora_fim)
    {
        $this->hora_fim = $hora_fim;
    }

    public function getHoraFim()
    {
        return $this->hora_fim;
    }

    public function setVagas($vagas)
    {
        $this->vagas = $vagas;
    }

    public function getVagas()
    {
        return $this->vagas;
    }

    public function setStatus($status)
    {
        $this->status = $status;
    }

    public function getStatus()
    {
        return $this->status;
    }
}

?>
