<?php
    class db{
        //atributo
        //host
        private $host = 'localhost';
        //usuario
        private $usuario = 'root';
        //senha
        private $senha = '';
        //database
        private $database = 'uber';
        //conecct
        public function connect_mysql(){
            $co = mysqli_connect($this->host,$this->usuario,$this->senha,$this->database);
            //charset
            mysqli_set_charset($co,'utf8');
            //validação
            if(mysqli_connect_errno()){
                echo 'Erro ao conectar a aplicação no MySQL:' . mysqli_connect_error();
            }
            return $co;
        }
           
    }
?>