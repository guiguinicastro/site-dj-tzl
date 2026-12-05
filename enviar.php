<?php
// Recebe o formulário do site e grava no PostgreSQL
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Campo escondido anti-spam: robôs preenchem, pessoas não
if (!empty($_POST['site'])) {
    header('Location: index.php?status=ok#contato');
    exit;
}

function limpar(string $campo, int $max): string {
    return substr(trim($_POST[$campo] ?? ''), 0, $max);
}

$nome     = limpar('nome', 120);
$email    = limpar('email', 160);
$telefone = limpar('telefone', 30);
$tipo     = limpar('tipo_evento', 60);
$data     = limpar('data_evento', 10);
$local    = limpar('local_evento', 160);
$mensagem = limpar('mensagem', 2000);

if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?status=invalido#contato');
    exit;
}

$dataValida = DateTime::createFromFormat('Y-m-d', $data);
$data = ($dataValida && $dataValida->format('Y-m-d') === $data) ? $data : null;

try {
    $c = require __DIR__ . '/config.php';
    $pdo = new PDO(
        "pgsql:host={$c['host']};port={$c['port']};dbname={$c['dbname']}",
        $c['user'],
        $c['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->prepare(
        'INSERT INTO contatos (nome, email, telefone, tipo_evento, data_evento, local_evento, mensagem)
         VALUES (:nome, :email, :telefone, :tipo, :data, :local, :mensagem)'
    );
    $stmt->execute([
        ':nome' => $nome, ':email' => $email, ':telefone' => $telefone ?: null,
        ':tipo' => $tipo ?: null, ':data' => $data, ':local' => $local ?: null,
        ':mensagem' => $mensagem ?: null,
    ]);

    header('Location: index.php?status=ok#contato');
} catch (PDOException $e) {
    error_log('DJ TZL - erro no banco: ' . $e->getMessage());
    header('Location: index.php?status=erro#contato');
}
exit;
