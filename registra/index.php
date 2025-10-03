<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RESGISTRAR</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <?php 
        $dbname="PROJETINHO";
        $host="127.0.0.1";
        $name="root";
        $senha="222";
    
        try {
            $pdo= new PDO("mysql:dbname=$dbname;host=$host","$name","$senha");
            
        } catch (PDOException $e) {
            echo "erro no banco".$e-> getMessage();

        }catch(Exception){
            echo "erro generico";
        };

    ?>
  
    <a href="#"id="p1" class="pp2" >CADASTRO</a>
    <a href="#"id="p2" class="pp2" >COMPRAS</a>


    
    <div id="entrada">
        
        <main id="cab">
            <h2 id="c1">RESGISTRE-SE:</h2>
        
        </main>

        <form action="" method="post">
            <ul>           

                <label for="nome">nome</label>
                <li class="l1"><p class="m0"><input type="text" name="nome" id=""> </p></li>

                <label for="email">email</label>
                <li class="l1"><p class="m0"><input type="text" name="email" id=""></p></li>

                <label for="nome">senha</label>
                <li class="l1"><p class="m0"><input type="password" name="senha" id=""></p></li>

                <label for="nome">confirmar senha</label>
                <li class="l1"><p class="m0"><input type="password" name="senhaC" id=""></p></li>
            </ul>
            
            <button id="e1" type="submit">ENTRAR</button>


        </form>
        
    </div>
    
    <?php   

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nome= $_POST['nome'];
            $email= $_POST['email'];
            $senha= $_POST['senha'];
            $senha2= $_POST['senhaC'];

            if ($senha == $senha2) {

                if (!empty($nome) && !empty($email) && !empty($senha)){
                    $rest= $pdo->prepare("INSERT INTO logi(nome, email,senha) values (:a, :b, :c)");
                    $rest->bindValue(":a",$nome);
                    $rest->bindValue(":b",$email);
                    $rest->bindValue(":c",$senha);
                    $rest->execute(); 

                    if ($rest->rowCount()>0) {
                        echo "Usuario salvo";
                    }
                }

            }

          

        }

   
    ?> 
   
</body>
</html>