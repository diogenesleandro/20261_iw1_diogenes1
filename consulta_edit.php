<?php
// 1. Define o cabeçalho correto antes de qualquer output
header('Content-Type: application/json; charset=utf-8');

include 'conecta.php';



    $id = $_POST['id'];

    // Usando prepare para evitar SQL Injection e problemas com aspas
    $stmt = $pdo->prepare("SELECT * FROM city WHERE ID = :id");
    $stmt->execute(['id' => $id]);
    
    // Como ID é chave primária, basta um único fetch (sem while)
    $cidade = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cidade) {
        // Retorna o JSON limpo e encerra o script de imediato
        echo json_encode([
            'nome'      => $cidade['Name'],     
            'distrito'  => $cidade['District'],
            'populacao' => $cidade['Population']
        ]);
        exit;
    }


// Se algo der errado ou não encontrar a cidade, envia um JSON de erro amigável
echo json_encode([
    'nome'      => '',
    'distrito'  => '',
    'populacao' => ''
]);
exit;
?>