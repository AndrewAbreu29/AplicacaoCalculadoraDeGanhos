<?php
    class Diaria{
        //atributos
        private $kmI;
        private $kmF;
        private $ganhou;
        private $kmR;
        private $reaisKm;

        //settar
        public function kilometroInicialSet($kmI){
            $this->kmI = $kmI;
        }
        public function kilometroFinalSet($kmF){
            $this->kmF = $kmF;
        }
        public function quantoGanhouSet($ganhou){
            $this->ganhou = $ganhou;
        }
        //métodos
        public function calcular(){
            $this->kmR = $this->kmF - $this->kmI;
            if($this->kmR != 0){
                $this->reaisKm = $this->ganhou / $this->kmR;
            }else{
                $this->kmR = 0;
            }
        }
        //gettar
        public function kilometroRodadoGet(){
            return $this->kmR;
        }
        public function reaisPorKilometroGet(){
            return $this->reaisKm;
        }
    }
?>