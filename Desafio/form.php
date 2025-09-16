<?php
if ($_SERVER["REQUEST_METHOD"] ==  "POST"){
    $nome = $_POST ["nome"];
     $idade = $_POST ["idade"];
      $interesse = $_POST ["interesse"];

      echo "<h2>Olá, $nome! </h2>";

      if ($interesse === "sim"){
        echo "<p>Parabéns! Sua inscrição no evento foi confirmada.</p>";

      }elseif ($interesse === "nao"){
        echo "<p>SORRY! Tente outra vez</p>";
      }else{
        echo "<p>INVÁLIDO</p>";
      }

      echo "<p>Idade informada:  $idade  anos </p>";

    } else { 
        echo "<p>Por Favor envie corretamente.</p>";

    }     

    ?>