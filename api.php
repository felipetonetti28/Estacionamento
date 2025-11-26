<?php
header('Content-Type: application/json');

// Caminho do banco
$dbFile = __DIR__ . '/tickets.db';
$db = new SQLite3($dbFile);

// Criar tabela se não existir
$db->exec("CREATE TABLE IF NOT EXISTS tickets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    placa TEXT NOT NULL,
    data TEXT NOT NULL
)");

// Listar tickets
if(isset($_GET['action']) && $_GET['action'] == 'list'){
    $result = $db->query("SELECT * FROM tickets ORDER BY id DESC LIMIT 10");
    $tickets = [];
    while($row = $result->fetchArray(SQLITE3_ASSOC)){
        $tickets[] = $row;
    }
    echo json_encode($tickets);
    exit;
}

// Receber POST
$placa = isset($_POST['placa']) ? strtoupper(trim($_POST['placa'])) : '';
if(!$placa){
    echo json_encode(['error'=>'Placa não informada']);
    exit;
}

// Inserir ticket no banco
$stmt = $db->prepare("INSERT INTO tickets (placa, data) VALUES (:placa, :data)");
$stmt->bindValue(':placa', $placa, SQLITE3_TEXT);
$stmt->bindValue(':data', date('Y-m-d H:i:s'), SQLITE3_TEXT);
$stmt->execute();

// Gerar URL do QR Code
$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($placa);

// Retornar JSON válido
echo json_encode([
    'ticket_id' => $db->lastInsertRowID(),
    'placa' => $placa,
    'url' => $qr_url
]);
