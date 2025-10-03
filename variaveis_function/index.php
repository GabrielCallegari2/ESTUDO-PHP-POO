<?php
    
    class login{
        public $nome;
        public $idade;

        public function falar(){
            echo"<p> falou";
        }
    }

    $rest= new login();

    $rest->nome="gabriel";
    $rest->idade=10;
    echo "<P>$rest->nome";
    $rest->falar();
?>