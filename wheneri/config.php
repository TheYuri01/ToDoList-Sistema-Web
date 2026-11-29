<?php
declare(strict_types=1);

define('DB_HOST', 'localhost');
define('DB_NAME', 'wheneri');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('Erro ao conectar ao banco de dados.');
}

const ACCENTS = [
    ['name' => 'Amarelo', 'v' => 'oklch(0.88 0.16 95)'],
    ['name' => 'Menta',   'v' => 'oklch(0.86 0.12 160)'],
    ['name' => 'Céu',     'v' => 'oklch(0.84 0.1 235)'],
    ['name' => 'Pêssego', 'v' => 'oklch(0.85 0.11 50)'],
    ['name' => 'Lilás',   'v' => 'oklch(0.84 0.09 300)'],
];

const PRIORITY_LEVELS = [
    ['label' => 'Alta',  'desc' => 'Tarefas com prazos próximos ou urgentes', 'v' => 5],
    ['label' => 'Média', 'desc' => 'Atividades importantes', 'v' => 3],
    ['label' => 'Baixa', 'desc' => 'Podem ser feitas depois, sem urgência', 'v' => 1],
];

const INITIAL_TASKS = [
    ['title' => 'Estudar PHP e PDO',          'emoji' => '📚', 'tag' => 'Estudos',   'priority' => 5, 'when' => 'Hoje', 'status' => 'doing'],
    ['title' => 'Entregar proposta do projeto', 'emoji' => '📝', 'tag' => 'Faculdade', 'priority' => 5, 'when' => '2d',   'status' => 'todo'],
    ['title' => 'Tomar 2L de água',           'emoji' => '💧', 'tag' => 'Saúde',     'priority' => 1, 'when' => 'Hoje', 'status' => 'done'],
    ['title' => 'Caminhar 30 min',            'emoji' => '🚶', 'tag' => 'Saúde',     'priority' => 1, 'when' => 'Hoje', 'status' => 'todo'],
    ['title' => 'Ligar para os pais',         'emoji' => '📞', 'tag' => 'Pessoal',   'priority' => 1, 'when' => '6d',   'status' => 'todo'],
    ['title' => 'Modelar banco MySQL',        'emoji' => '🗄️', 'tag' => 'Faculdade', 'priority' => 3, 'when' => '3d',   'status' => 'todo'],
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function priority_level_of(int $priority): array
{
    if ($priority >= 4) return PRIORITY_LEVELS[0];
    if ($priority >= 3) return PRIORITY_LEVELS[1];
    return PRIORITY_LEVELS[2];
}

function normalize_status(string $status): string
{
    return match ($status) {
        'iniciado', 'todo' => 'todo',
        'fazendo', 'doing' => 'doing',
        'concluido', 'done' => 'done',
        default => 'todo',
    };
}

function organize_prompt_tasks(string $prompt): array
{
    $rules = [
        ['/estud|prova|ler|aula/i',          '📚', 'Estudos',   4],
        ['/projeto|entreg|trabalho/i',       '📝', 'Faculdade', 5],
        ['/água|agua|beber/i',               '💧', 'Saúde',     2],
        ['/academia|treino|caminh|correr/i', '🏃', 'Saúde',     3],
        ['/compra|mercado/i',                '🛒', 'Casa',      2],
        ['/limp|lavar|casa/i',               '🧹', 'Casa',      2],
        ['/reuni|call|ligar/i',              '📞', 'Pessoal',   3],
    ];

    $parts = preg_split('/,|\.|\n|\s+e\s+(?=[a-zà-ú])/iu', $prompt) ?: [];
    $tasks = [];

    foreach ($parts as $part) {
        $clean = trim($part);
        if (mb_strlen($clean, 'UTF-8') <= 2) continue;

        $emoji = '✨';
        $tag = 'Pessoal';
        $priority = 2;

        foreach ($rules as [$pattern, $rEmoji, $rTag, $rPrio]) {
            if (preg_match($pattern, $clean)) {
                $emoji = $rEmoji;
                $tag = $rTag;
                $priority = $rPrio;
                break;
            }
        }

        $first = mb_strtoupper(mb_substr($clean, 0, 1, 'UTF-8'), 'UTF-8');
        $rest = mb_substr($clean, 1, null, 'UTF-8');

        $tasks[] = [
            'title' => $first . $rest,
            'emoji' => $emoji,
            'tag' => $tag,
            'priority' => $priority,
            'when' => 'Hoje',
            'status' => 'todo',
        ];
    }

    usort($tasks, fn($a, $b) => $b['priority'] <=> $a['priority']);
    return $tasks;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}