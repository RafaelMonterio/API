<?php
    //CABEÇALHO
    header("Content-Type: application/json; charset=UTF-8"); // Define o tipo de resposta

    $metodo = $_SERVER['REQUEST_METHOD'];

    //echo "Método da requisição: ".$metodo;


    $arquivo = 'usuarios.json';

    if(!file_exists ($arquivo)){

    file_put_contents($arquivo,json_encode([],JSON_PRETTY_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    $usuarios = json_decode(file_get_contents($arquivo),true);


    switch ($metodo) {
        case 'GET':
            echo json_encode($usuarios);
            
            break;
    
        case 'POST':

            $dados = json_decode(file_get_contents('php://input'), true);

            $novoUsuario = [
                'id' => $dados ["id"],
                "nome" => $dados ["nome"],
                "email" => $dados ["email"]
            ];


            array_push($usuarios, $novoUsuario);
            echo json_encode("Usuario inserido");
            print_r($usuarios);
            break;

        case 'PUT':
            echo "AQUI AÇÕES DO MÉTODO PUT";
            break;
    
        case 'DELETE':
            echo "AQUI AÇÕES DO MÉTODO DELETE";
            break;
    
        default:
            echo "MÉTODO NÃO ENCONTRADO!";
            break;
    }

    


    // Converte para JSON e retorna
    //echo json_encode($usuarios);
?>