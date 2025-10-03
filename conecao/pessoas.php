<?php
//------------------------CONECÂO COM BANCO------------------------
    $dbname="CRUD";
    $host="127.0.0.1";
    $name="root";
    $senha="222";
   
  try {
    $pdo= new PDO("mysql:dbname=$dbname;host=$host","$name","$senha");
    echo "ok";
  } catch (PDOException $e) {
        echo "erro no banco".$e-> getMessage();
  }catch(Exception){
        echo "erro generico";
  };

//----------------------------INSERT--------------------------

    //primeira forma usando o parametros
    // "bindvalue= aceita tudo", "bindparam= aceita variaveis
    $cmd= $pdo->prepare("INSERT into p(nome,email) values (:a,:b)");
    $cmd->bindValue(":a","gabrieloo");
    $cmd->bindValue(":b","email.com");
    $cmd->execute();

    //segundo usando o query codigo direto
    $cmd= $pdo->prepare("INSERT into p(nome,email) values ('gab','email.com')");
   
//-----------------------------DELETE-----------------------------
    //DELETE
    //parametros
    $cmd= $pdo->prepare("DELETE from p where id=:a");
    $id = 20;
    $cmd->bindValue(":a","$id");
    $cmd->execute();

    //direto
    $cmd= $pdo->prepare("DELETE from p where id='1'");

//-----------------------------UPDATE-----------------------------
   //UPDATE
   //parametros
    $cmd= $pdo->prepare("UPDATE p set nome=:a where id=:b");
    $cmd->bindValue(":a","lucas");
    $cmd->bindValue(":b","15");

    $cmd->execute();
    //direto
    $cmd= $pdo->prepare("UPDATE p set nome='gab' where id='1'");

//-----------------------------SELECT------------------------------


    $cmd= $pdo->prepare("SELECT * from p");
    $cmd->execute();
    $resultado= $cmd->fetchAll(PDO::FETCH_ASSOC);

    echo"<pre>";
    print_r($resultado);
    echo"<pre>";
    

    
?>