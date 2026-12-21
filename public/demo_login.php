<?php

require_once __DIR__.'/../core/auth.php';

header('Cache-Control: no-store');

if (!is_file(dirname(__DIR__).'/.demo-enabled')) {
    http_response_code(404);
    exit('Demonstracao indisponivel.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$token = $_POST['demo_csrf'] ?? '';
$expected = $_SESSION['demo_csrf'] ?? '';

if (!is_string($token) ||
    !is_string($expected) ||
    $expected === '' ||
    !hash_equals($expected,$token)) {

    http_response_code(403);
    exit('Solicitacao invalida.');
}

if (!empty($_SESSION['user_id'])) {
    header('Location: '.auth_home_url());
    exit;
}

try {
    require_once __DIR__.'/../config/db.php';

    $stmt = $pdo->prepare(
        "SELECT u.id,u.empresa_id,u.nome,u.email,u.nivel
         FROM usuarios u
         JOIN empresas e ON e.id=u.empresa_id
         WHERE u.id=18
         AND e.id=23
         AND e.slug='orcamentaria-demo'
         AND e.status='ativa'
         AND u.nivel='vendedor'
         LIMIT 1"
    );

    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        throw new RuntimeException('Demo indisponivel');
    }

    session_regenerate_id(true);

    $_SESSION = [
        'orcamentaria_demo'=>true,
        'user_id'=>18,
        'empresa_id'=>23,
        'empresa_status'=>'ativa',
        'user'=>$user,
        'login_at'=>time()
    ];

    header('Location: /pages/orcamentos.php');
    exit;

} catch (Throwable $e) {

    error_log('[ORCAMENTARIA DEMO] Falha de acesso');

    http_response_code(503);
    exit('Demonstracao temporariamente indisponivel.');
}
