<?php
// Lightweight SQLite helper to store templates, quotes, and slang.

function getDb(): PDO
{
    $dbDir = __DIR__ . '/data';
    if (!is_dir($dbDir)) {
        mkdir($dbDir, 0777, true);
    }

    $pdo = new PDO('sqlite:' . $dbDir . '/captions.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    initializeSchema($pdo);
    return $pdo;
}

function initializeSchema(PDO $pdo): void
{
    // Create tables if they do not exist.
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS templates (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            vibe TEXT NOT NULL,
            text TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS quotes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            text TEXT NOT NULL,
            author TEXT
        );
        CREATE TABLE IF NOT EXISTS slang (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            text TEXT NOT NULL
        );
    ');

    seedData($pdo);
}

function seedData(PDO $pdo): void
{
    ensureTemplates($pdo, [
        // Chill
        ['Chill', 'Vibe {EMOJI}: {QUOTE}. {CTA}'],
        ['Chill', 'Santai bareng {KEYWORD}, biar feed tetap adem {EMOJI}'],
        ['Chill', '{KEYWORD} + good mood = hari makin santai {EMOJI}'],
        // Energetic
        ['Energetic', 'Full charge mode! {KEYWORD} on fire {EMOJI}. {CTA}'],
        ['Energetic', 'Nyalain energi, {KEYWORD} jadi sorotan hari ini! {CTA}'],
        ['Energetic', 'Zero to 100 real quick. {KEYWORD} {EMOJI}'],
        // Aesthetic
        ['Aesthetic', 'Moodboard vibes: {KEYWORD} + {QUOTE}'],
        ['Aesthetic', 'Detail kecil, cerita besar. {KEYWORD} {EMOJI}'],
        ['Aesthetic', '{KEYWORD} in soft tones. {CTA}'],
        // Professional
        ['Professional', 'Level up {KEYWORD}. {QUOTE}'],
        ['Professional', '{KEYWORD} di jalur tepat. {CTA}'],
        ['Professional', 'Progress update: {KEYWORD}. {SLANG} {EMOJI}'],
        // Playful
        ['Playful', '{EMOJI} {KEYWORD}? No debat, {SLANG}! {CTA}'],
        ['Playful', 'Main bareng {KEYWORD}, siap ketawa bareng {EMOJI}'],
        // Moody
        ['Moody', 'Another day, another mood. {KEYWORD} {EMOJI}'],
        ['Moody', '{KEYWORD} jadi soundtrack hari ini. {QUOTE}'],
        // Travel
        ['Travel', 'Passport ready: {KEYWORD}. {QUOTE} {CTA}'],
        ['Travel', 'Langkah baru, cerita baru. {KEYWORD} {EMOJI}'],
        // Luxury
        ['Luxury', 'Simplicity meets luxury: {KEYWORD}. {EMOJI} {CTA}'],
        ['Luxury', 'Elevate the standard. {KEYWORD} {SLANG}'],
    ]);

    ensureQuotes($pdo, [
        ['Progress, not perfection.', 'Unknown'],
        ['Stay curious, stay kind.', 'Unknown'],
        ['Great things take time.', 'Unknown'],
        ['Do it with passion or not at all.', 'Rosa Nouchette'],
        ['Less perfection, more authenticity.', 'Unknown'],
        ['Small steps, big changes.', 'Unknown'],
        ['Adventure fills your soul.', 'Unknown'],
        ['Quality over noise.', 'Unknown'],
    ]);

    ensureSlang($pdo, [
        'auto jadi',
        'gaskeun',
        'mantul',
        'cuan vibes',
        'no debat',
        'santuy',
        'udah pasti keren',
        'cekrek upload',
        'bestie-approved',
        'on point',
    ]);
}

function ensureTemplates(PDO $pdo, array $rows): void
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM templates WHERE text = :text');
    $insert = $pdo->prepare('INSERT INTO templates (vibe, text) VALUES (:vibe, :text)');
    foreach ($rows as [$vibe, $text]) {
        $stmt->execute([':text' => $text]);
        if ((int)$stmt->fetchColumn() === 0) {
            $insert->execute([':vibe' => $vibe, ':text' => $text]);
        }
    }
}

function ensureQuotes(PDO $pdo, array $rows): void
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM quotes WHERE text = :text');
    $insert = $pdo->prepare('INSERT INTO quotes (text, author) VALUES (:text, :author)');
    foreach ($rows as [$text, $author]) {
        $stmt->execute([':text' => $text]);
        if ((int)$stmt->fetchColumn() === 0) {
            $insert->execute([':text' => $text, ':author' => $author]);
        }
    }
}

function ensureSlang(PDO $pdo, array $rows): void
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM slang WHERE text = :text');
    $insert = $pdo->prepare('INSERT INTO slang (text) VALUES (:text)');
    foreach ($rows as $text) {
        $stmt->execute([':text' => $text]);
        if ((int)$stmt->fetchColumn() === 0) {
            $insert->execute([':text' => $text]);
        }
    }
}

