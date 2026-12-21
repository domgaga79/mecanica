<?php

/**
 * Resolve empresa via subdomínio
 */
function resolverEmpresa($pdo){

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // ORCAMENTARIA_DEMO_V1
    if (!empty($_SESSION['orcamentaria_demo'])) {
        if ((int)($_SESSION['empresa_id'] ?? 0) !== 23) {
            http_response_code(403);
            exit('Sessao demonstrativa invalida.');
        }

        $stmt = $pdo->prepare(
            "SELECT * FROM empresas
             WHERE id=23
             AND slug='orcamentaria-demo'
             AND status='ativa'"
        );

        $stmt->execute();
        $empresa = $stmt->fetch();

        if (!$empresa) {
            http_response_code(403);
            exit('Demonstracao indisponivel.');
        }

        return $empresa;
    }

    $host = $_SERVER['HTTP_HOST'] ?? '';
    $host = str_replace('www.', '', $host);
    $host = explode(':', $host)[0];

    $partes = explode('.', $host);

    $dominio_base = 'mecanica.bacuridigital.com';

    if($host === $dominio_base){
        return null;
    }

    $slug = $partes[0];

    $stmt = $pdo->prepare("
        SELECT * FROM empresas 
        WHERE slug=? AND status='ativa'
        LIMIT 1
    ");
    $stmt->execute([$slug]);

    $empresa = $stmt->fetch();

    if(!$empresa){
        return null;
    }

    $_SESSION['empresa_id'] = $empresa['id'];

    return $empresa;
}