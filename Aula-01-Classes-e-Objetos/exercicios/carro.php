<?php 

    class Carro {

        var $modelo;
        var $cor;
        var $rodas;
        var $porta;
        var $acelerador;
        var $buzina;
        var $ligado;
    
        

        function Buzinar() {
            if($this -> buzina == true and $this -> ligado == true){
                echo "Buzinando";
            }
        }

        function Andar() {
            //Porta como true conta como se as portas tivessem fechada, não necessariamente a porta tem que tá fechada para o carro andar, mas foi só para eu treinar a lógica.
            if($this -> acelerador == true and $this -> porta == true and $this -> rodas == true and $this ->ligado == true){
                echo "Carro pode andar";
            }else{
                echo "O carro não pode andar";
            }
        }

        function Ligar() {
            if($this -> ligado == false){
                
                $this -> ligado = true;
            }  

        }

        function Desligar() {
           if($this -> ligado == true){

                $this -> ligado = false;
           }
        }

    }


?>