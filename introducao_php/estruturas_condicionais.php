<?php
/* if e else */
$a = 10;
$b = 10;

if ($a >= $b) {
    echo "$a é maior ou igual a $b";
} else {
    echo "$a não é maior ou igual a $b";
}
echo '<hr>';

/* Operadores Lógicos && e || */
/* exemplo: */
$email = "evanvidel@gmail.com";
$senha = "123456";
if (!empty($email) && !empty($senha)) {
    echo 'Logou com sucesso';
} else {
    echo 'preencha o email e a senha';
}
echo '<hr>';
$email2 = "videl@gmail.com";
$senha2 = "123456";
if (empty($email2) || empty($senha2)) {
    echo 'Logou com sucesso';
} else {
    echo 'preencha o email e a senha';
}
echo '<hr>';

$logado = false;
$tipo_usuario = 'editor';

if ($logado && ($tipo_usuario == 'adm' || $tipo_usuario == 'editor')) {
    echo 'acessou a página Y';
} else {
    echo 'Não acesso a página Y';
}
