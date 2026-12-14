<?php
/* Declaração de variáveis  */
$idade = 25;
$nome = "João";
$altura = 1.75;
echo "Nome: " . $nome . ", Idade: " . $idade . ", Altura: " . $altura;


/* array */
/* sintexe indexado */
$nomes = array("João", "Maria", "Pedro");
echo "<br>Nome 1: " . $nomes[0];
/* sintexe associativo */
$ufs = array("AC" => "Acre", "SP" => "São Paulo");
echo '<br>UF 1: ' . $ufs["AC"];
$nomes2 = ["AC" => "Acre", "SP" => "São Paulo"];
echo '<br>Nome 2: ' . $nomes2["SP"]; 


