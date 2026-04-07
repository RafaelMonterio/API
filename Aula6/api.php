<?php
header("Content-Type: application/json");


$usuarios = [
    ["id" => 1, "nome" => "Maria Souza", "email" => "maria@email.com"],
    ["id" => 2, "nome" => "João Silva", "email" => "joao@email.com"]
];

echo json_encode($usuarios);


?>