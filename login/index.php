
<form action="" method="post">nome <input type="text" name="nome">email<input type="text" name="email">
senha <input type="password" name="senha"> <input type="submit" value="manda"></form>

<?php

    $dbname="PROJETINHO";
    $host="127.0.0.1";
    $nome="root";
    $senha="222";

    try {
        $pdo= new PDO("mysql:dbname=$dbname;host=$host","$nome","$senha");
        echo "ok";
    } catch (PDOException $e) {
        echo "erro no banco";
    }        
    
    class LOGIN{
        public $nome;
        public $nomeB;
        public $email;
        public $emailB;
        public $senha;
        public $senhaB;

        public function getnomeB(){return $this->nomeB;}
        public function setnomeB($e){$this->nomeB =$e;}
        public function getEmailB(){return $this->emailB;}
        public function setEmailB($e){$this->emailB =$e;}
        public function getsenhaB(){return $this->senhaB;}
        public function setsenhaB($e){$this->senhaB =$e;}

        public function getnome(){return $this->nome;}
        public function setnome($e){$this->nome =$e;}
        public function getEmail(){return $this->email;}
        public function setEmail($e){$this->email =$e;}
        public function getsenha(){return $this->senha;}
        public function setsenha($e){$this->senha =$e;}

        public function logar(){

            if ($_SERVER["REQUEST_METHOD"]== "POST") {
                 if (!empty($this->nome) == !empty($this->nomeB) && !empty($this->email) == !empty($this->emailB) && !empty($this->senha) ==!empty($this->senhaB) ) {
                    echo "foi";

                }   else{
                    echo "incorreto";
                }
            }
        }
         
    }

    $cmd= $pdo->prepare("SELECT * from logi where nome = :nome");
    $cmd->bindParam(":nome",$_POST["nome"]);
    $cmd->execute();
    $resultado= $cmd->fetchAll(PDO::FETCH_ASSOC);

    echo"<pre>";
    print_r($resultado);
    echo"</pre>";

    $rest= new LOGIN();
    $rest->setnome($_POST["nome"])?? 0;
    $rest->setnomeB($resultado[0]["nome"]);

    $rest->setemail($_POST["email"])?? 0;
    $rest->setemailB($resultado[0]["email"]);

    $rest->setSenha($_POST["senha"])?? 0;
    $rest->setSenhaB($resultado[0]["senha"]);


    echo $rest->logar();
?>
