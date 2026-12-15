<?php
// Arquivo: conexao.php

/**
 * 1. OBTENÇÃO DOS DADOS
 * Lê exclusivamente das variáveis de ambiente configuradas no Render/Docker.
 */
$host     = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? '');
$port     = getenv('DB_PORT') ?: ($_ENV['DB_PORT'] ?? '5432');
$dbname   = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? '');
$user     = getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? '');
$password = getenv('DB_PASSWORD') ?: ($_ENV['DB_PASSWORD'] ?? '');

$pdo = null;
$status_conexao = "Não conectado";

if ($host === '' || $port === '' || $dbname === '' || $user === '' || $password === '') {
    error_log("Erro na configuração PostgreSQL: variáveis de ambiente obrigatórias ausentes.");
    $status_conexao = "❌ Erro de configuração do banco de dados.";
} else {
    try {
        /**
         * 2. MONTAGEM DO DSN
         */
        $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";

        // 3. CRIAÇÃO DA INSTÂNCIA PDO
        $pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $status_conexao = "✅ DB CONNECTED!";
    } catch (PDOException $e) {
        $pdo = null;
        // Registra o erro detalhado nos logs do Render/Docker para você depurar
        error_log("Erro na conexão PostgreSQL: " . $e->getMessage());

        // Mensagem simplificada para o usuário final
        $status_conexao = "❌ Erro técnico ao conectar ao banco de dados.";
    }
}



