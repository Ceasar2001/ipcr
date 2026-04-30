<?php
require '../includes/session.php';
require '../config/database.php';

$user_id = (int)($_SESSION['user_id'] ?? 0);
$session_period_id = (int)($_SESSION['period_id'] ?? 0);
$requested_period_id = (int)($_POST['print_period_id'] ?? 0);
$period_id = $requested_period_id > 0 ? $requested_period_id : $session_period_id;
$print_source = (string)($_POST['print_source'] ?? 'current');
$allow_post_overrides = $print_source !== 'saved';

$conn->select_db('ipcr_system');

$u = $conn->prepare("SELECT full_name, position, division FROM users WHERE id = ? LIMIT 1");
$u->bind_param("i", $user_id);
$u->execute();
$user = $u->get_result()->fetch_assoc();

if (!$user) {
    http_response_code(404);
    exit('User record not found.');
}

$ditso_users = ['JAN MARK S. GUIBONE'];
$normalized_user_name = strtoupper(trim((string)$user['full_name']));
$task_db = in_array($normalized_user_name, $ditso_users, true) ? 'ditso' : 'ipcr_system';

$p = $conn->prepare("SELECT month, year FROM login_periods WHERE id = ? LIMIT 1");
$p->bind_param("i", $period_id);
$p->execute();
$period = $p->get_result()->fetch_assoc();
$period_display = $period
    ? strtoupper(trim((string)$period['month']) . ' ' . trim((string)$period['year']))
    : 'N/A';

$posted_narratives = $allow_post_overrides ? ($_POST['narrative'] ?? []) : [];
$posted_q = $allow_post_overrides ? ($_POST['q'] ?? []) : [];
$posted_e = $allow_post_overrides ? ($_POST['e'] ?? []) : [];
$posted_t = $allow_post_overrides ? ($_POST['t'] ?? []) : [];

function ratingToAdjectival(float $rating): string {
    if ($rating >= 4.51) {
        return 'Outstanding';
    }
    if ($rating >= 3.51) {
        return 'Very Satisfactory';
    }
    if ($rating >= 2.51) {
        return 'Satisfactory';
    }
    if ($rating >= 1.51) {
        return 'Unsatisfactory';
    }
    if ($rating > 0) {
        return 'Poor';
    }
    return '';
}

$print_overrides = [];
if (is_array($posted_narratives) || is_array($posted_q) || is_array($posted_e) || is_array($posted_t)) {
    $task_keys = array_unique(array_merge(
        is_array($posted_narratives) ? array_keys($posted_narratives) : [],
        is_array($posted_q) ? array_keys($posted_q) : [],
        is_array($posted_e) ? array_keys($posted_e) : [],
        is_array($posted_t) ? array_keys($posted_t) : []
    ));

    foreach ($task_keys as $task_key) {
        $task_id = (int)$task_key;
        if ($task_id <= 0) {
            continue;
        }

        $narrative = is_array($posted_narratives) ? (string)($posted_narratives[$task_key] ?? '') : '';
        $q_value = is_array($posted_q) ? (int)($posted_q[$task_key] ?? 0) : 0;
        $e_value = is_array($posted_e) ? (int)($posted_e[$task_key] ?? 0) : 0;
        $t_value = is_array($posted_t) ? (int)($posted_t[$task_key] ?? 0) : 0;

        $print_overrides[$task_id] = [
            'actual_accomplishment' => trim($narrative),
            'q_rating' => ($q_value >= 1 && $q_value <= 5) ? $q_value : 0,
            'e_rating' => ($e_value >= 1 && $e_value <= 5) ? $e_value : 0,
            't_rating' => ($t_value >= 1 && $t_value <= 5) ? $t_value : 0
        ];
    }
}

if ($task_db === 'ditso') {
    $conn->select_db('ditso');

    $sql = "
        SELECT
            si.si_id AS task_id,
            si.code AS task_code,
            mfo.title AS task_title,
            si.description AS success_indicator,
            si.due_date_timeline,
            ta.actual_accomplishment,
            ta.q_rating,
            ta.e_rating,
            ta.t_rating
        FROM success_indicators si
        JOIN major_final_outputs mfo
            ON mfo.mfo_id = si.mfo_id
        LEFT JOIN task_accomplishments ta
            ON ta.task_id = si.si_id AND ta.user_id = ? AND ta.period_id = ?
        ORDER BY
            mfo.mfo_id,
            CAST(SUBSTRING_INDEX(si.code, '.', 1) AS UNSIGNED),
            CAST(SUBSTRING_INDEX(si.code, '.', -1) AS UNSIGNED)
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $period_id);
} else {
    $conn->select_db('ipcr_system');

    $sql = "
        SELECT
            t.id AS task_id,
            t.task_code,
            t.task_title,
            t.success_indicator,
            ta.actual_accomplishment,
            ta.q_rating,
            ta.e_rating,
            ta.t_rating
        FROM user_tasks ut
        JOIN tasks t
            ON t.id = ut.task_id
        LEFT JOIN task_accomplishments ta
            ON ta.task_id = t.id AND ta.user_id = ? AND ta.period_id = ?
        WHERE ut.user_id = ?
        ORDER BY
            CAST(SUBSTRING_INDEX(t.task_code, '.', 1) AS UNSIGNED),
            CAST(SUBSTRING_INDEX(t.task_code, '.', -1) AS UNSIGNED)
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $user_id, $period_id, $user_id);
}

$stmt->execute();
$result = $stmt->get_result();

$tasks_data = [];
$grand_total = 0.0;
$count = 0;

while ($row = $result->fetch_assoc()) {
    $task_id = (int)($row['task_id'] ?? 0);

    if ($task_id > 0 && isset($print_overrides[$task_id])) {
        $override = $print_overrides[$task_id];
        $row['actual_accomplishment'] = $override['actual_accomplishment'];
        $row['q_rating'] = $override['q_rating'];
        $row['e_rating'] = $override['e_rating'];
        $row['t_rating'] = $override['t_rating'];
    }

    $q = (int)($row['q_rating'] ?? 0);
    $e = (int)($row['e_rating'] ?? 0);
    $t = (int)($row['t_rating'] ?? 0);

    $sum = 0;
    $divisor = 0;
    if ($q > 0) { $sum += $q; $divisor++; }
    if ($e > 0) { $sum += $e; $divisor++; }
    if ($t > 0) { $sum += $t; $divisor++; }

    $avg = $divisor > 0 ? ($sum / $divisor) : 0;
    if ($avg > 0) {
        $grand_total += $avg;
        $count++;
    }

    $row['q_rating'] = $q > 0 ? $q : '';
    $row['e_rating'] = $e > 0 ? $e : '';
    $row['t_rating'] = $t > 0 ? $t : '';
    $row['avg'] = $avg > 0 ? number_format($avg, 2) : '';
    $row['remarks'] = $avg > 0 ? ratingToAdjectival($avg) : '';

    $success_indicator = trim((string)($row['success_indicator'] ?? ''));
    if ($task_db === 'ditso') {
        $due = trim((string)($row['due_date_timeline'] ?? ''));
        if ($due !== '') {
            $success_indicator .= ' (Due: ' . $due . ')';
        }
    }
    $row['success_indicator_display'] = $success_indicator;

    $actual = trim((string)($row['actual_accomplishment'] ?? ''));
    $row['actual_accomplishment'] = $actual;

    $tasks_data[] = $row;
}

$final_value = $count > 0 ? ($grand_total / $count) : 0;
$final_rating = number_format($final_value, 2);
$adjectival = ratingToAdjectival($final_value);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IPCR Print Format</title>
    <style>
        @page { size: landscape; margin: 8mm; }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Tahoma, Arial, sans-serif;
            font-size: 10.5px;
            color: #111;
            line-height: 1.25;
            background: #fff;
        }

        .sheet {
            width: 100%;
            max-width: 100%;
            padding: 8px 10px 12px;
        }

        .toolbar {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 10px;
            border-bottom: 1px solid #d1d5db;
            background: #f8fafc;
        }

        .toolbar a,
        .toolbar button {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #111;
            font-size: 12px;
            padding: 6px 10px;
            text-decoration: none;
            cursor: pointer;
        }

        .header-right {
            text-align: right;
            font-size: 9px;
            margin: 0 0 2px;
        }

        .title {
            text-align: center;
            font-weight: 700;
            font-size: 14px;
            border: 1px solid #000;
            padding: 6px;
            margin-bottom: 12px;
        }

        .commitment {
            margin: 0 0 10px;
            text-align: justify;
        }

        table {
            width: 100%;
            max-width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 3px;
            vertical-align: top;
            word-break: break-word;
            overflow-wrap: anywhere;
        }

        .main-table thead {
            display: table-header-group;
        }

        .main-table tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .main-table th {
            text-align: center;
            font-size: 10px;
            font-weight: 700;
            background: #f1f5f9;
        }

        .rating-col {
            width: 36px;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: 700;
        }

        .text-underline {
            text-decoration: underline;
        }

        .output-code {
            font-weight: 700;
            margin-bottom: 2px;
        }

        .actual-empty {
            color: #64748b;
            font-style: italic;
        }

        .actual-content {
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .actual-content * {
            max-width: 100% !important;
        }

        .signature-table {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .sig-label {
            font-size: 9px;
            margin-bottom: 18px;
        }

        .sig-name {
            text-align: center;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: underline;
        }

        u {
            text-decoration: underline;
            font-weight: 700;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                overflow: visible;
                font-size: 10px;
            }

            .sheet {
                padding: 0;
            }

            .title {
                margin-bottom: 8px;
                padding: 4px;
                font-size: 13px;
            }

            .commitment {
                margin-bottom: 8px;
            }

            th,
            td {
                padding: 2px;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a href="ipcr.php">Back</a>
        <button type="button" onclick="window.print()">Print</button>
    </div>

    <div class="sheet">
        <div class="header-right">DPWH SPMS Form No. 1</div>
        <div class="title">INDIVIDUAL PERFORMANCE COMMITMENT AND REVIEW (IPCR) FORM</div>

        <p class="commitment">
            I, <span class="text-bold text-underline"><?= htmlspecialchars($user['full_name']) ?></span>,
            <span class="text-bold text-underline"><?= htmlspecialchars($user['position']) ?></span> of
            <span class="text-bold text-underline"><?= htmlspecialchars($user['division']) ?></span>,
            DPWH - Butuan City DEO, commit to deliver and agree to be rated on the attainment of the following
            targets in accordance with the indicated measures for the period
            <span class="text-bold text-underline"><?= htmlspecialchars($period_display) ?></span>.
        </p>

        <table class="main-table">
            <thead>
                <tr>
                    <th rowspan="2" style="width:16%;">Output</th>
                    <th rowspan="2" style="width:26%;">Success Indicators (Targets + Measures)</th>
                    <th rowspan="2" style="width:36%;">Actual Accomplishments</th>
                    <th colspan="4" style="width:12%;">Rating</th>
                    <th rowspan="2" style="width:10%;">Remarks</th>
                </tr>
                <tr>
                    <th class="rating-col">Q</th>
                    <th class="rating-col">E</th>
                    <th class="rating-col">T</th>
                    <th class="rating-col">Avg</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks_data as $row): ?>
                    <tr>
                        <td>
                            <div class="output-code"><?= htmlspecialchars((string)$row['task_code']) ?></div>
                            <?= nl2br(htmlspecialchars((string)$row['task_title'])) ?>
                        </td>
                        <td><?= nl2br(htmlspecialchars((string)$row['success_indicator_display'])) ?></td>
                        <td>
                            <?php if ($row['actual_accomplishment'] !== ''): ?>
                                <div class="actual-content"><?= $row['actual_accomplishment'] ?></div>
                            <?php else: ?>
                                <span class="actual-empty">No accomplishment saved.</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center"><?= $row['q_rating'] ?></td>
                        <td class="text-center"><?= $row['e_rating'] ?></td>
                        <td class="text-center"><?= $row['t_rating'] ?></td>
                        <td class="text-center text-bold"><?= $row['avg'] ?></td>
                        <td class="text-center\"><?= htmlspecialchars((string)$row['remarks']) ?></td>
                    </tr>
                <?php endforeach; ?>

                <tr>
                    <td colspan="6" class="text-bold" style="text-align: right;">Final Average Rating:</td>
                    <td class="text-center text-bold" style="background: #f1f5f9;"><?= $final_rating ?></td>
                    <td class="text-center text-bold"><?= htmlspecialchars($adjectival) ?></td>
                </tr>
            </tbody>
        </table>

        <table class="signature-table">
            <tr>
                <td style="width:30%;">
                    <div class="sig-label">Name and Signature of Ratee:</div>
                    <div class="sig-name"><?= htmlspecialchars($user['full_name']) ?></div>
                    <div class="text-center"><?= htmlspecialchars($user['position']) ?></div>
                    <div style="margin-top: 8px; font-size: 9px;">Date: ______________</div>
                </td>
                <td style="width:30%;">
                    <div class="sig-label">Name and Signature of Initial Rater:</div>
                    <div class="sig-name">JAN MARK S. GUIBONE</div>
                    <div class="text-center">Computer Maintenance Technologist II</div>
                    <div style="margin-top: 8px; font-size: 9px;">Date: ______________</div>
                </td>
                <td style="width:30%;">
                    <div class="sig-label">Name and Signature of Final Rater:</div>
                    <div class="sig-name">JOSE CAESAR A. RADAZA</div>
                    <div class="text-center">District Engineer</div>
                    <div style="margin-top: 8px; font-size: 9px;">Date: ______________</div>
                </td>
                <td style="width:10%; text-align: center; vertical-align: middle;">
                    <div class="text-bold" style="font-size: 10px;">Final Rating</div>
                    <div class="text-bold" style="font-size: 24px; margin: 8px 0;"><?= $final_rating ?></div>
                    <div style="font-size: 10px;"><?= htmlspecialchars($adjectival) ?></div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>