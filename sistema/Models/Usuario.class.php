
<?php
    class Usuario
    {
        public function __construct(
            private int $id_usuario = 0,
            private string $nome_completo = "",
            private string $cpf = "",
            private string $email = "",
            private string $senha = "",
            private string $endereco = "",
            private string $bairro = "",
            private string $cep = "",
            private string $municipio = "",
            private string $uf = "",
            private string $telefone = "",
            private string $data_nascimento = "",
            private string $tipo_usuario = "ALUNO",
            private bool $admin = false
        ){}

        public function getId_usuario(){
            return $this->id_usuario;
        }

        public function setId_usuario($id_usuario){
            $this->id_usuario = $id_usuario;
        }

        public function getNome_completo(){
            return $this->nome_completo;
        }

        public function setNome_completo($nome_completo){
            $this->nome_completo = $nome_completo;
        }

        public function getCpf(){
            return $this->cpf;
        }

        public function setCpf($cpf){
            $this->cpf = $cpf;
        }

        public function getEmail(){
            return $this->email;
        }

        public function setEmail($email){
            $this->email = $email;
        }

        public function getSenha(){
            return $this->senha;
        }

        public function setSenha($senha){
            $this->senha = $senha;
        }

        public function getEndereco(){
            return $this->endereco;
        }

        public function setEndereco($endereco){
            $this->endereco = $endereco;
        }

        public function getBairro(){
            return $this->bairro;
        }

        public function setBairro($bairro){
            $this->bairro = $bairro;
        }

        public function getCep(){
            return $this->cep;
        }

        public function setCep($cep){
            $this->cep = $cep;
        }

        public function getMunicipio(){
            return $this->municipio;
        }

        public function setMunicipio($municipio){
            $this->municipio = $municipio;
        }

        public function getUf(){
            return $this->uf;
        }

        public function setUf($uf){
            $this->uf = $uf;
        }

        public function getTelefone(){
            return $this->telefone;
        }

        public function setTelefone($telefone){
            $this->telefone = $telefone;
        }

        public function getData_nascimento(){
            return $this->data_nascimento;
        }

        public function setData_nascimento($data_nascimento){
            $this->data_nascimento = $data_nascimento;
        }

        public function getTipo_usuario(){
            return $this->tipo_usuario;
        }

        public function setTipo_usuario($tipo_usuario){
            $this->tipo_usuario = $tipo_usuario;
        }

        public function getAdmin(){
            return $this->admin;
        }

        public function setAdmin($admin){
            $this->admin = $admin;
        }
    }
?>
