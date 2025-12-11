<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';

function getJsonInput(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function fetchData(PDO $pdo, string $vibe, bool $mixVibes): array
{
    if ($mixVibes) {
        $templates = $pdo->query('SELECT text FROM templates')->fetchAll(PDO::FETCH_COLUMN);
    } else {
        $stmt = $pdo->prepare('SELECT text FROM templates WHERE vibe = :vibe');
        $stmt->execute([':vibe' => $vibe]);
        $templates = $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    if (count($templates) < 3) {
        // Fallback to all templates to ensure variety.
        $templates = $pdo->query('SELECT text FROM templates')->fetchAll(PDO::FETCH_COLUMN);
    }

    $quotes = $pdo->query('SELECT text || COALESCE(" — " || author, "") FROM quotes')->fetchAll(PDO::FETCH_COLUMN);
    $slangs = $pdo->query('SELECT text FROM slang')->fetchAll(PDO::FETCH_COLUMN);

    return [$templates, $quotes, $slangs];
}

function uniquePick(array $items, int $count): array
{
    if (empty($items)) {
        return [];
    }

    shuffle($items);
    if ($count <= count($items)) {
        return array_slice($items, 0, $count);
    }

    // If not enough unique items, repeat randomly.
    $result = $items;
    while (count($result) < $count) {
        $result[] = $items[array_rand($items)];
    }
    return $result;
}

function buildCaption(
    string $template,
    string $vibe,
    string $keyword,
    string $platform,
    string $quote,
    string $slang,
    bool $includeCta
): string {
    $emojiMap = [
        'Chill' => ['😌', '🌊', '🍃'],
        'Energetic' => ['⚡️', '🔥', '🚀'],
        'Aesthetic' => ['✨', '🌸', '🎞️'],
        'Professional' => ['📈', '💼', '🧠'],
        'Playful' => ['🎉', '😆', '🤸'],
        'Moody' => ['🌙', '🖤', '🌧️'],
        'Travel' => ['✈️', '🗺️', '📸'],
        'Luxury' => ['💎', '🕶️', '🥂'],
    ];

    $ctas = [
        'instagram' => [
            'Double tap kalau relate!',
            'Tag partner in time kamu.',
            'Save buat inspo nanti!',
        ],
        'tiktok' => [
            'Drop comment versi kamu!',
            'Follow biar nggak ketinggalan vibe.',
            'Share ke bestie kamu.',
        ],
        'twitter' => [
            'RT biar makin rame!',
            'Reply dong versi kamu.',
            'Like kalau setuju.',
        ],
        'linkedin' => [
            'Let’s connect dan diskusi.',
            'Share pengalamanmu di kolom komentar.',
            'Simpan kalau bermanfaat.',
        ],
    ];

    $ctaPool = $ctas[$platform] ?? ['Let\'s go!'];
    $emoji = $emojiMap[$vibe][array_rand($emojiMap[$vibe])] ?? '✨';
    $ctaText = $includeCta ? $ctaPool[array_rand($ctaPool)] : '';

    $filled = str_replace(
        ['{KEYWORD}', '{VIBE}', '{QUOTE}', '{SLANG}', '{CTA}', '{EMOJI}'],
        [
            $keyword,
            $vibe,
            $quote,
            $slang,
            $ctaText,
            $emoji,
        ],
        $template
    );

    // Ensure spacing is tidy.
    $filled = preg_replace('/\s+/', ' ', trim($filled));
    return $filled;
}

function generateHashtags(string $keyword, string $vibe, int $count = 6): array
{
    $base = array_filter(preg_split('/\s+/', strtolower($keyword)));
    $base = array_map(fn($w) => preg_replace('/[^a-z0-9]/', '', $w), $base);
    $base = array_filter($base);
    if (empty($base)) {
        $base = ['vibes'];
    }

    $preset = [
        'chill' => ['chillvibes', 'slowday', 'cozytime'],
        'energetic' => ['fullenergy', 'letsgo', 'onfire'],
        'aesthetic' => ['aesthetic', 'visualdiary', 'softtones'],
        'professional' => ['growth', 'productivity', 'career'],
        'playful' => ['playtime', 'funmode', 'besties'],
        'moody' => ['mood', 'vibes', 'latepost'],
        'travel' => ['travel', 'wander', 'passportready'],
        'luxury' => ['luxury', 'premium', 'fineliving'],
    ];

    $vibeKey = strtolower($vibe);
    $tags = array_merge($base, $preset[$vibeKey] ?? []);
    $tags[] = $vibeKey . 'vibes';
    $tags = array_values(array_unique(array_filter($tags)));

    $result = [];
    shuffle($tags);
    foreach ($tags as $tag) {
        if (count($result) >= $count) {
            break;
        }
        $result[] = '#' . $tag;
    }

    // If not enough, pad with keyword chunks.
    while (count($result) < $count) {
        $result[] = '#' . ($base[array_rand($base)] ?? 'mood');
    }

    return $result;
}

function respond(array $data, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($data);
    exit;
}

// Main handler.
$input = getJsonInput();
$vibe = $input['vibe'] ?? '';
$keyword = trim($input['keyword'] ?? '');
$platform = $input['platform'] ?? 'instagram';
$includeCta = (bool)($input['includeCta'] ?? false);
$optionCount = (int)($input['optionCount'] ?? 5);
$optionCount = max(3, min(6, $optionCount));
$mixVibes = (bool)($input['mixVibes'] ?? false);

if ($vibe === '' || $keyword === '') {
    respond(['error' => 'Mohon lengkapi vibe dan tema/keyword.'], 422);
}

try {
    $pdo = getDb();
    [$templates, $quotes, $slangs] = fetchData($pdo, $vibe, $mixVibes);

    if (empty($templates) || empty($quotes) || empty($slangs)) {
        respond(['error' => 'Basis data template belum siap.'], 500);
    }

    $pickedTemplates = uniquePick($templates, $optionCount);
    $pickedQuotes = uniquePick($quotes, $optionCount);
    $pickedSlangs = uniquePick($slangs, $optionCount);

    $captions = [];
    $seen = [];
    for ($i = 0; $i < $optionCount; $i++) {
        $candidate = buildCaption(
            $pickedTemplates[$i],
            $vibe,
            $keyword,
            $platform,
            $pickedQuotes[$i],
            $pickedSlangs[$i],
            $includeCta
        );

        // Ensure uniqueness; if duplicate, tweak with extra slang/emoji.
        $original = $candidate;
        $tries = 0;
        while (isset($seen[$candidate]) && $tries < 3) {
            $extra = $pickedSlangs[array_rand($pickedSlangs)] . ' ' . mb_substr($pickedTemplates[$i], 0, 1);
            $candidate = $original . ' ' . $extra;
            $tries++;
        }
        $seen[$candidate] = true;
        $captions[] = $candidate;
    }

    $hashtags = generateHashtags($keyword, $vibe, 8);

    respond([
        'captions' => $captions,
        'hashtags' => $hashtags,
    ]);
} catch (Throwable $e) {
    respond(['error' => 'Terjadi kesalahan server: ' . $e->getMessage()], 500);
}

