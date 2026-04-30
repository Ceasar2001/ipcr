<?php
session_start();
header('Content-Type: application/json');

function respondJson(int $status, array $payload): void {
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

function applySingleReplacement(string $sentence, ?string $searchText, ?string $replaceText): string {
    $search = trim((string)$searchText);
    $replace = trim((string)$replaceText);

    if ($search === '' || $replace === '') {
        return $sentence;
    }

    if (strcasecmp($replace, 'N/A') === 0 || strcasecmp($search, $replace) === 0) {
        return $sentence;
    }

    $pattern = '/' . preg_quote($search, '/') . '/i';

    return (string)preg_replace_callback(
        $pattern,
        static function () use ($replace): string {
            return '<u>' . $replace . '</u>';
        },
        $sentence,
        1
    );
}

function generateDitsoNarrative(string $baseSentence, int $qRating, int $eRating, int $tRating, array $ratingMatrix): string {
    $hasRating = ($qRating > 0) || ($eRating > 0) || ($tRating > 0);

    if (!$hasRating) {
        return '';
    }

    $narrative = $baseSentence;

    $narrative = applySingleReplacement(
        $narrative,
        $ratingMatrix['T'][3] ?? null,
        $ratingMatrix['T'][$tRating] ?? null
    );

    $narrative = applySingleReplacement(
        $narrative,
        $ratingMatrix['E'][5] ?? null,
        $ratingMatrix['E'][$eRating] ?? null
    );

    $narrative = applySingleReplacement(
        $narrative,
        $ratingMatrix['Q'][3] ?? null,
        $ratingMatrix['Q'][$qRating] ?? null
    );

    return $narrative;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respondJson(405, [
        'success' => false,
        'message' => 'Method not allowed.'
    ]);
}

if (!isset($_SESSION['user_id'])) {
    respondJson(401, [
        'success' => false,
        'message' => 'Session expired. Please log in again.'
    ]);
}

$siId = isset($_POST['si_id']) ? (int)$_POST['si_id'] : 0;
$description = trim((string)($_POST['description'] ?? ''));

if ($siId <= 0) {
    respondJson(400, [
        'success' => false,
        'message' => 'Invalid Success Indicator ID.'
    ]);
}

if ($description === '') {
    respondJson(400, [
        'success' => false,
        'message' => 'Success Indicator cannot be empty.'
    ]);
}

if (strlen($description) > 65000) {
    respondJson(400, [
        'success' => false,
        'message' => 'Success Indicator is too long.'
    ]);
}

require '../config/database.php';

$userId = (int)$_SESSION['user_id'];

$conn->select_db('ipcr_system');
$userStmt = $conn->prepare('SELECT full_name FROM users WHERE id = ? LIMIT 1');
if (!$userStmt) {
    respondJson(500, [
        'success' => false,
        'message' => 'Unable to verify user permissions.'
    ]);
}

$userStmt->bind_param('i', $userId);
$userStmt->execute();
$userResult = $userStmt->get_result()->fetch_assoc();
$userStmt->close();

if (!$userResult) {
    respondJson(403, [
        'success' => false,
        'message' => 'Unauthorized access.'
    ]);
}

$ditsoAdmins = ['JAN MARK S. GUIBONE'];
$normalizedName = strtoupper(trim((string)$userResult['full_name']));
$isDitsoAdmin = in_array($normalizedName, $ditsoAdmins, true);

if (!$isDitsoAdmin) {
    respondJson(403, [
        'success' => false,
        'message' => 'Only DITSO admin can edit Success Indicators.'
    ]);
}

$conn->select_db('ditso');

$siLookupStmt = $conn->prepare('SELECT si_id FROM success_indicators WHERE si_id = ? LIMIT 1');
if (!$siLookupStmt) {
    respondJson(500, [
        'success' => false,
        'message' => 'Unable to validate Success Indicator.'
    ]);
}

$siLookupStmt->bind_param('i', $siId);
$siLookupStmt->execute();
$siFound = $siLookupStmt->get_result()->fetch_assoc();
$siLookupStmt->close();

if (!$siFound) {
    respondJson(404, [
        'success' => false,
        'message' => 'Success Indicator not found.'
    ]);
}

$transactionStarted = false;

try {
    $conn->begin_transaction();
    $transactionStarted = true;

    $updateSiStmt = $conn->prepare('UPDATE success_indicators SET description = ? WHERE si_id = ?');
    if (!$updateSiStmt) {
        throw new RuntimeException('Unable to update Success Indicator.');
    }

    $updateSiStmt->bind_param('si', $description, $siId);
    if (!$updateSiStmt->execute()) {
        $updateSiStmt->close();
        throw new RuntimeException('Unable to update Success Indicator.');
    }
    $updateSiStmt->close();

    $ratingStmt = $conn->prepare('SELECT rating, quality, efficiency, timeliness FROM performance_ratings WHERE si_id = ?');
    if (!$ratingStmt) {
        throw new RuntimeException('Unable to load rating matrix.');
    }

    $ratingStmt->bind_param('i', $siId);
    $ratingStmt->execute();
    $ratingResult = $ratingStmt->get_result();

    $ratingMatrix = [
        'Q' => [],
        'E' => [],
        'T' => []
    ];

    while ($ratingRow = $ratingResult->fetch_assoc()) {
        $rating = (int)$ratingRow['rating'];

        $quality = trim((string)$ratingRow['quality']);
        $efficiency = trim((string)$ratingRow['efficiency']);
        $timeliness = trim((string)$ratingRow['timeliness']);

        if ($quality !== '') {
            $ratingMatrix['Q'][$rating] = $quality;
        }
        if ($efficiency !== '') {
            $ratingMatrix['E'][$rating] = $efficiency;
        }
        if ($timeliness !== '') {
            $ratingMatrix['T'][$rating] = $timeliness;
        }
    }
    $ratingStmt->close();

    $accomplishmentStmt = $conn->prepare('SELECT id, q_rating, e_rating, t_rating FROM task_accomplishments WHERE task_id = ?');
    if (!$accomplishmentStmt) {
        throw new RuntimeException('Unable to load accomplishments to refresh.');
    }

    $accomplishmentStmt->bind_param('i', $siId);
    $accomplishmentStmt->execute();
    $accomplishmentResult = $accomplishmentStmt->get_result();

    $updateAccomplishmentStmt = $conn->prepare('UPDATE task_accomplishments SET actual_accomplishment = ? WHERE id = ?');
    if (!$updateAccomplishmentStmt) {
        $accomplishmentStmt->close();
        throw new RuntimeException('Unable to refresh accomplishments.');
    }

    $updatedAccomplishments = 0;

    while ($accomplishmentRow = $accomplishmentResult->fetch_assoc()) {
        $accomplishmentId = (int)$accomplishmentRow['id'];
        $qRating = (int)$accomplishmentRow['q_rating'];
        $eRating = (int)$accomplishmentRow['e_rating'];
        $tRating = (int)$accomplishmentRow['t_rating'];

        $newNarrative = generateDitsoNarrative($description, $qRating, $eRating, $tRating, $ratingMatrix);

        $updateAccomplishmentStmt->bind_param('si', $newNarrative, $accomplishmentId);
        if (!$updateAccomplishmentStmt->execute()) {
            $updateAccomplishmentStmt->close();
            $accomplishmentStmt->close();
            throw new RuntimeException('Unable to refresh accomplishments.');
        }

        $updatedAccomplishments++;
    }

    $updateAccomplishmentStmt->close();
    $accomplishmentStmt->close();

    $conn->commit();
    $transactionStarted = false;

    respondJson(200, [
        'success' => true,
        'success_indicator' => $description,
        'updated_accomplishments' => $updatedAccomplishments
    ]);
} catch (Throwable $error) {
    if ($transactionStarted) {
        $conn->rollback();
    }

    respondJson(500, [
        'success' => false,
        'message' => 'Failed to update Success Indicator. Please try again.'
    ]);
}
