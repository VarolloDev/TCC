<?php

/**
 * Auto-reparo da estrutura do banco `lumi_professor`.
 *
 * O banco local já foi criado/importado de forma parcial algumas vezes,
 * ficando sem a tabela `turmas` (e `provas`) e sem PRIMARY KEY /
 * AUTO_INCREMENT. Isso quebrava o painel com:
 *   Table 'lumi_professor.turmas' doesn't exist
 *
 * Este arquivo garante a estrutura mínima antes de qualquer consulta.
 * É idempotente: pode rodar em toda conexão sem apagar nem duplicar dados.
 */

/**
 * Estrutura mínima de cada tabela usada pelo sistema.
 *
 * @return array<string, string>
 */
function lumi_definicoes_tabelas(): array
{
    return [
        'professores' => "CREATE TABLE IF NOT EXISTS `professores` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `nome` varchar(150) NOT NULL,
            `email` varchar(150) NOT NULL,
            `senha` varchar(255) NOT NULL,
            `foto` varchar(255) DEFAULT 'padrao.png',
            `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`),
            UNIQUE KEY `email` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

        'alunos' => "CREATE TABLE IF NOT EXISTS `alunos` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `professor_id` int(11) NOT NULL,
            `nome` varchar(150) NOT NULL,
            `usuario` varchar(100) NOT NULL,
            `senha` varchar(255) NOT NULL,
            `foto` varchar(255) DEFAULT 'padrao.png',
            `data_nascimento` date DEFAULT NULL,
            `turma_id` int(11) DEFAULT NULL,
            `turma` varchar(100) DEFAULT NULL,
            `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
            `senha_visivel` varchar(255) DEFAULT NULL,
            `ultimo_acesso` datetime DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `usuario` (`usuario`),
            KEY `professor_id` (`professor_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

        'turmas' => "CREATE TABLE IF NOT EXISTS `turmas` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `professor_id` int(11) NOT NULL,
            `nome` varchar(100) NOT NULL,
            `descricao` text DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `professor_id` (`professor_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

        'progresso' => "CREATE TABLE IF NOT EXISTS `progresso` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `aluno_id` int(11) NOT NULL,
            `estrutura_id` int(11) NOT NULL DEFAULT 1,
            `nivel_atual` int(11) DEFAULT 1,
            `estrelas` int(11) DEFAULT 0,
            `moedas` int(11) DEFAULT 0,
            `licoes_concluidas` int(11) DEFAULT 0,
            `acertos` int(11) DEFAULT 0,
            `erros` int(11) DEFAULT 0,
            `tempo_estudo` int(11) DEFAULT 0,
            `ultimo_acesso` datetime DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `aluno_nivel_unico` (`aluno_id`, `estrutura_id`, `nivel_atual`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

        'aluno_turma' => "CREATE TABLE IF NOT EXISTS `aluno_turma` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `aluno_id` int(11) NOT NULL,
            `turma_id` int(11) NOT NULL,
            PRIMARY KEY (`id`),
            KEY `aluno_id` (`aluno_id`),
            KEY `turma_id` (`turma_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

        'desempenho' => "CREATE TABLE IF NOT EXISTS `desempenho` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `aluno_id` int(11) NOT NULL,
            `licao_id` int(11) NOT NULL,
            `resultado` varchar(50) DEFAULT NULL,
            `pontuacao` int(11) DEFAULT 0,
            `tempo_gasto` int(11) DEFAULT 0,
            `data_realizacao` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`),
            KEY `aluno_id` (`aluno_id`),
            KEY `licao_id` (`licao_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

        'licoes' => "CREATE TABLE IF NOT EXISTS `licoes` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

        'notificacoes' => "CREATE TABLE IF NOT EXISTS `notificacoes` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `professor_id` int(11) NOT NULL,
            `mensagem` text DEFAULT NULL,
            `visualizada` tinyint(1) DEFAULT 0,
            `data` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`),
            KEY `professor_id` (`professor_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

        'provas' => "CREATE TABLE IF NOT EXISTS `provas` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `aluno_id` int(11) NOT NULL,
            `nota` int(11) DEFAULT 0,
            `total` int(11) DEFAULT 0,
            `percentual` decimal(5,2) DEFAULT 0.00,
            `data_realizacao` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`),
            KEY `provas_aluno_id` (`aluno_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
    ];
}

/**
 * Chaves que bancos criados de forma parcial costumam perder.
 *
 * @return array<string, array<int, array{indice: string, unico: bool, sql: string}>>
 */
function lumi_chaves_obrigatorias(): array
{
    return [
        'professores' => [
            ['indice' => 'PRIMARY', 'unico' => true, 'sql' => 'ADD PRIMARY KEY (`id`)'],
            ['indice' => 'email', 'unico' => true, 'sql' => 'ADD UNIQUE KEY `email` (`email`)'],
        ],
        'alunos' => [
            ['indice' => 'PRIMARY', 'unico' => true, 'sql' => 'ADD PRIMARY KEY (`id`)'],
            ['indice' => 'usuario', 'unico' => true, 'sql' => 'ADD UNIQUE KEY `usuario` (`usuario`)'],
        ],
        'turmas' => [
            ['indice' => 'PRIMARY', 'unico' => true, 'sql' => 'ADD PRIMARY KEY (`id`)'],
        ],
        'progresso' => [
            ['indice' => 'PRIMARY', 'unico' => true, 'sql' => 'ADD PRIMARY KEY (`id`)'],
            [
                'indice' => 'aluno_nivel_unico',
                'unico' => true,
                'sql' => 'ADD UNIQUE KEY `aluno_nivel_unico` (`aluno_id`, `estrutura_id`, `nivel_atual`)',
            ],
        ],
        'aluno_turma' => [
            ['indice' => 'PRIMARY', 'unico' => true, 'sql' => 'ADD PRIMARY KEY (`id`)'],
        ],
        'desempenho' => [
            ['indice' => 'PRIMARY', 'unico' => true, 'sql' => 'ADD PRIMARY KEY (`id`)'],
        ],
        'licoes' => [
            ['indice' => 'PRIMARY', 'unico' => true, 'sql' => 'ADD PRIMARY KEY (`id`)'],
        ],
        'notificacoes' => [
            ['indice' => 'PRIMARY', 'unico' => true, 'sql' => 'ADD PRIMARY KEY (`id`)'],
        ],
        'provas' => [
            ['indice' => 'PRIMARY', 'unico' => true, 'sql' => 'ADD PRIMARY KEY (`id`)'],
        ],
    ];
}

function lumi_registrar_erro_esquema(Throwable $erro): void
{
    error_log('[Lumi/esquema] ' . $erro->getMessage());
}

/**
 * @return array<string, true>
 */
function lumi_tabelas_existentes_mysqli(mysqli $conexao): array
{
    $existentes = [];

    try {
        $resultado = $conexao->query(
            'SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()'
        );

        if ($resultado) {
            while ($linha = $resultado->fetch_row()) {
                $existentes[strtolower($linha[0])] = true;
            }
            $resultado->free();
        }
    } catch (Throwable $erro) {
        lumi_registrar_erro_esquema($erro);
    }

    return $existentes;
}

/**
 * @return array<string, true>
 */
function lumi_tabelas_existentes_pdo(PDO $pdo): array
{
    $existentes = [];

    try {
        $resultado = $pdo->query(
            'SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()'
        );

        foreach ($resultado->fetchAll(PDO::FETCH_COLUMN) as $tabela) {
            $existentes[strtolower($tabela)] = true;
        }
    } catch (Throwable $erro) {
        lumi_registrar_erro_esquema($erro);
    }

    return $existentes;
}

function lumi_executar_mysqli(mysqli $conexao, string $sql): void
{
    try {
        $conexao->query($sql);
    } catch (Throwable $erro) {
        lumi_registrar_erro_esquema($erro);
    }
}

function lumi_executar_pdo(PDO $pdo, string $sql): void
{
    try {
        $pdo->exec($sql);
    } catch (Throwable $erro) {
        lumi_registrar_erro_esquema($erro);
    }
}

/**
 * Lê de uma vez os índices existentes.
 *
 * @return array<string, array<string, bool>> [tabela => [indice => eh_unico]]
 */
function lumi_indices_existentes_mysqli(mysqli $conexao): array
{
    $indices = [];

    try {
        $resultado = $conexao->query(
            'SELECT TABLE_NAME, INDEX_NAME, NON_UNIQUE FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE()'
        );

        if ($resultado) {
            while ($linha = $resultado->fetch_assoc()) {
                $indices[strtolower($linha['TABLE_NAME'])][$linha['INDEX_NAME']]
                    = ((int) $linha['NON_UNIQUE']) === 0;
            }
            $resultado->free();
        }
    } catch (Throwable $erro) {
        lumi_registrar_erro_esquema($erro);
    }

    return $indices;
}

/**
 * @return array<string, array<string, bool>>
 */
function lumi_indices_existentes_pdo(PDO $pdo): array
{
    $indices = [];

    try {
        $resultado = $pdo->query(
            'SELECT TABLE_NAME, INDEX_NAME, NON_UNIQUE FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE()'
        );

        foreach ($resultado->fetchAll(PDO::FETCH_ASSOC) as $linha) {
            $indices[strtolower($linha['TABLE_NAME'])][$linha['INDEX_NAME']]
                = ((int) $linha['NON_UNIQUE']) === 0;
        }
    } catch (Throwable $erro) {
        lumi_registrar_erro_esquema($erro);
    }

    return $indices;
}

/**
 * @return array<string, bool> [tabela => possui AUTO_INCREMENT]
 */
function lumi_auto_increment_mysqli(mysqli $conexao): array
{
    $estado = [];

    try {
        $resultado = $conexao->query(
            "SELECT TABLE_NAME, EXTRA FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND COLUMN_NAME = 'id'"
        );

        if ($resultado) {
            while ($linha = $resultado->fetch_assoc()) {
                $estado[strtolower($linha['TABLE_NAME'])]
                    = stripos((string) $linha['EXTRA'], 'auto_increment') !== false;
            }
            $resultado->free();
        }
    } catch (Throwable $erro) {
        lumi_registrar_erro_esquema($erro);
    }

    return $estado;
}

/**
 * @return array<string, bool>
 */
function lumi_auto_increment_pdo(PDO $pdo): array
{
    $estado = [];

    try {
        $resultado = $pdo->query(
            "SELECT TABLE_NAME, EXTRA FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND COLUMN_NAME = 'id'"
        );

        foreach ($resultado->fetchAll(PDO::FETCH_ASSOC) as $linha) {
            $estado[strtolower($linha['TABLE_NAME'])]
                = stripos((string) $linha['EXTRA'], 'auto_increment') !== false;
        }
    } catch (Throwable $erro) {
        lumi_registrar_erro_esquema($erro);
    }

    return $estado;
}

function lumi_existe_id_zero_mysqli(mysqli $conexao): bool
{
    $consultas = [];

    foreach (array_keys(lumi_definicoes_tabelas()) as $tabela) {
        $consultas[] = "SELECT 1 FROM `{$tabela}` WHERE `id` = 0";
    }

    try {
        $resultado = $conexao->query(implode(' UNION ALL ', $consultas) . ' LIMIT 1');

        return $resultado && $resultado->num_rows > 0;
    } catch (Throwable $erro) {
        lumi_registrar_erro_esquema($erro);
        return false;
    }
}

function lumi_existe_id_zero_pdo(PDO $pdo): bool
{
    $consultas = [];

    foreach (array_keys(lumi_definicoes_tabelas()) as $tabela) {
        $consultas[] = "SELECT 1 FROM `{$tabela}` WHERE `id` = 0";
    }

    try {
        $stmt = $pdo->query(implode(' UNION ALL ', $consultas) . ' LIMIT 1');

        return $stmt !== false && $stmt->fetchColumn() !== false;
    } catch (Throwable $erro) {
        lumi_registrar_erro_esquema($erro);
        return false;
    }
}

/**
 * Bancos parciais podem ter registros com id = 0. Ao ligar o AUTO_INCREMENT
 * o MariaDB renumera esses ids e gera "duplicate entry '1' for key PRIMARY".
 * Movemos o id 0 para o próximo id livre antes de aplicar as chaves.
 *
 * @return array<int, string>
 */
function lumi_reparos_ids_zero(): array
{
    return [
        // Professores (e referências)
        "SET @lumi_novo_id := (SELECT COALESCE(MAX(`id`), 0) + 1 FROM `professores` WHERE `id` <> 0)",
        "UPDATE `alunos` SET `professor_id` = @lumi_novo_id WHERE `professor_id` = 0",
        "UPDATE `turmas` SET `professor_id` = @lumi_novo_id WHERE `professor_id` = 0",
        "UPDATE `notificacoes` SET `professor_id` = @lumi_novo_id WHERE `professor_id` = 0",
        "UPDATE `professores` SET `id` = @lumi_novo_id WHERE `id` = 0",

        // Alunos (e referências)
        "SET @lumi_novo_id := (SELECT COALESCE(MAX(`id`), 0) + 1 FROM `alunos` WHERE `id` <> 0)",
        "UPDATE `progresso` SET `aluno_id` = @lumi_novo_id WHERE `aluno_id` = 0",
        "UPDATE `aluno_turma` SET `aluno_id` = @lumi_novo_id WHERE `aluno_id` = 0",
        "UPDATE `desempenho` SET `aluno_id` = @lumi_novo_id WHERE `aluno_id` = 0",
        "UPDATE `provas` SET `aluno_id` = @lumi_novo_id WHERE `aluno_id` = 0",
        "UPDATE `alunos` SET `id` = @lumi_novo_id WHERE `id` = 0",

        // Turmas (e referências)
        "SET @lumi_novo_id := (SELECT COALESCE(MAX(`id`), 0) + 1 FROM `turmas` WHERE `id` <> 0)",
        "UPDATE `alunos` SET `turma_id` = @lumi_novo_id WHERE `turma_id` = 0",
        "UPDATE `aluno_turma` SET `turma_id` = @lumi_novo_id WHERE `turma_id` = 0",
        "UPDATE `turmas` SET `id` = @lumi_novo_id WHERE `id` = 0",

        // Demais tabelas
        "SET @lumi_novo_id := (SELECT COALESCE(MAX(`id`), 0) + 1 FROM `progresso` WHERE `id` <> 0)",
        "UPDATE `progresso` SET `id` = @lumi_novo_id WHERE `id` = 0",
        "SET @lumi_novo_id := (SELECT COALESCE(MAX(`id`), 0) + 1 FROM `aluno_turma` WHERE `id` <> 0)",
        "UPDATE `aluno_turma` SET `id` = @lumi_novo_id WHERE `id` = 0",
        "SET @lumi_novo_id := (SELECT COALESCE(MAX(`id`), 0) + 1 FROM `desempenho` WHERE `id` <> 0)",
        "UPDATE `desempenho` SET `id` = @lumi_novo_id WHERE `id` = 0",
        "SET @lumi_novo_id := (SELECT COALESCE(MAX(`id`), 0) + 1 FROM `licoes` WHERE `id` <> 0)",
        "UPDATE `licoes` SET `id` = @lumi_novo_id WHERE `id` = 0",
        "SET @lumi_novo_id := (SELECT COALESCE(MAX(`id`), 0) + 1 FROM `notificacoes` WHERE `id` <> 0)",
        "UPDATE `notificacoes` SET `id` = @lumi_novo_id WHERE `id` = 0",
        "SET @lumi_novo_id := (SELECT COALESCE(MAX(`id`), 0) + 1 FROM `provas` WHERE `id` <> 0)",
        "UPDATE `provas` SET `id` = @lumi_novo_id WHERE `id` = 0",
    ];
}

/**
 * Recria turmas que sumiram mas continuam referenciadas por alunos.
 * Mantém o mesmo id para não quebrar o vínculo aluno -> turma.
 */
function lumi_reparar_turmas_orfas_mysqli(mysqli $conexao): void
{
    lumi_executar_mysqli(
        $conexao,
        "INSERT INTO `turmas` (`id`, `professor_id`, `nome`)
         SELECT a.`turma_id`,
                MIN(a.`professor_id`),
                MIN(COALESCE(NULLIF(a.`turma`, ''), CONCAT('Turma ', a.`turma_id`)))
         FROM `alunos` a
         LEFT JOIN `turmas` t ON t.`id` = a.`turma_id`
         WHERE a.`turma_id` IS NOT NULL AND t.`id` IS NULL
         GROUP BY a.`turma_id`"
    );
}

function lumi_reparar_turmas_orfas_pdo(PDO $pdo): void
{
    lumi_executar_pdo(
        $pdo,
        "INSERT INTO `turmas` (`id`, `professor_id`, `nome`)
         SELECT a.`turma_id`,
                MIN(a.`professor_id`),
                MIN(COALESCE(NULLIF(a.`turma`, ''), CONCAT('Turma ', a.`turma_id`)))
         FROM `alunos` a
         LEFT JOIN `turmas` t ON t.`id` = a.`turma_id`
         WHERE a.`turma_id` IS NOT NULL AND t.`id` IS NULL
         GROUP BY a.`turma_id`"
    );
}

function lumi_garantir_esquema(mysqli $conexao): void
{
    static $executado = false;
    if ($executado) {
        return;
    }
    $executado = true;

    $existentes = lumi_tabelas_existentes_mysqli($conexao);

    foreach (lumi_definicoes_tabelas() as $tabela => $sql) {
        if (!isset($existentes[strtolower($tabela)])) {
            lumi_executar_mysqli($conexao, $sql);
        }
    }

    if (lumi_existe_id_zero_mysqli($conexao)) {
        foreach (lumi_reparos_ids_zero() as $sql) {
            lumi_executar_mysqli($conexao, $sql);
        }
    }

    $indices = lumi_indices_existentes_mysqli($conexao);
    $autoIncrement = lumi_auto_increment_mysqli($conexao);

    foreach (lumi_chaves_obrigatorias() as $tabela => $chaves) {
        $tabelaNormalizada = strtolower($tabela);

        foreach ($chaves as $chave) {
            $indiceExistente = $indices[$tabelaNormalizada][$chave['indice']] ?? null;
            $precisaCriar = $indiceExistente === null
                || ($chave['unico'] && $indiceExistente !== true);

            if ($precisaCriar) {
                lumi_executar_mysqli($conexao, "ALTER TABLE `{$tabela}` {$chave['sql']}");
            }
        }

        if (empty($autoIncrement[$tabelaNormalizada])) {
            lumi_executar_mysqli(
                $conexao,
                "ALTER TABLE `{$tabela}` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT"
            );
        }
    }

    lumi_reparar_turmas_orfas_mysqli($conexao);
}

function lumi_garantir_esquema_pdo(PDO $pdo): void
{
    static $executado = false;
    if ($executado) {
        return;
    }
    $executado = true;

    $existentes = lumi_tabelas_existentes_pdo($pdo);

    foreach (lumi_definicoes_tabelas() as $tabela => $sql) {
        if (!isset($existentes[strtolower($tabela)])) {
            lumi_executar_pdo($pdo, $sql);
        }
    }

    if (lumi_existe_id_zero_pdo($pdo)) {
        foreach (lumi_reparos_ids_zero() as $sql) {
            lumi_executar_pdo($pdo, $sql);
        }
    }

    $indices = lumi_indices_existentes_pdo($pdo);
    $autoIncrement = lumi_auto_increment_pdo($pdo);

    foreach (lumi_chaves_obrigatorias() as $tabela => $chaves) {
        $tabelaNormalizada = strtolower($tabela);

        foreach ($chaves as $chave) {
            $indiceExistente = $indices[$tabelaNormalizada][$chave['indice']] ?? null;
            $precisaCriar = $indiceExistente === null
                || ($chave['unico'] && $indiceExistente !== true);

            if ($precisaCriar) {
                lumi_executar_pdo($pdo, "ALTER TABLE `{$tabela}` {$chave['sql']}");
            }
        }

        if (empty($autoIncrement[$tabelaNormalizada])) {
            lumi_executar_pdo(
                $pdo,
                "ALTER TABLE `{$tabela}` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT"
            );
        }
    }

    lumi_reparar_turmas_orfas_pdo($pdo);
}
