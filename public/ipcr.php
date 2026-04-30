<?php
require '../config/database.php';
require '../includes/session.php';

$user_id   = $_SESSION['user_id'];
$period_id = $_SESSION['period_id'];
$is_fresh_mode = isset($_GET['fresh']) && $_GET['fresh'] === '1';

$u = $conn->prepare("SELECT full_name, position, division FROM users WHERE id=?");
$u->bind_param("i", $user_id);
$u->execute();
$user = $u->get_result()->fetch_assoc();

$ditso_users = ['JAN MARK S. GUIBONE'];
$normalized_user_name = strtoupper(trim((string)$user['full_name']));
$task_db = in_array($normalized_user_name, $ditso_users, true) ? 'ditso' : 'ipcr_system';
$is_ditso_admin = ($task_db === 'ditso') && in_array($normalized_user_name, $ditso_users, true);

$conn->select_db($task_db);

if ($task_db === 'ditso') {
   $sql = "
    SELECT 
        mfo.mfo_id,
        mfo.title AS task_title,
        mfo.related_docs,
        si.si_id AS task_id,
        si.code AS task_code,
        si.description AS success_indicator,
        si.due_date_timeline
    FROM success_indicators si
    JOIN major_final_outputs mfo 
        ON si.mfo_id = mfo.mfo_id
    ORDER BY 
        mfo.mfo_id,
        CAST(SUBSTRING_INDEX(si.code,'.',1) AS UNSIGNED),
        CAST(SUBSTRING_INDEX(si.code,'.',-1) AS UNSIGNED)
";

$stmt = $conn->prepare($sql);
$stmt->execute();
$tasks = $stmt->get_result();

$saved_task_data = [];
if (!$is_fresh_mode) {
    $saved_stmt = $conn->prepare("SELECT task_id, actual_accomplishment, q_rating, e_rating, t_rating FROM task_accomplishments WHERE user_id = ? AND period_id = ?");
    if ($saved_stmt) {
        $saved_stmt->bind_param("ii", $user_id, $period_id);
        $saved_stmt->execute();
        $saved_result = $saved_stmt->get_result();
        while ($saved_row = $saved_result->fetch_assoc()) {
            $saved_task_id = (int)($saved_row['task_id'] ?? 0);
            if ($saved_task_id <= 0) {
                continue;
            }

            $saved_task_data[$saved_task_id] = [
                'actual_accomplishment' => (string)($saved_row['actual_accomplishment'] ?? ''),
                'q_rating' => (int)($saved_row['q_rating'] ?? 0),
                'e_rating' => (int)($saved_row['e_rating'] ?? 0),
                't_rating' => (int)($saved_row['t_rating'] ?? 0)
            ];
        }
        $saved_stmt->close();
    }
}
} else {
    $sql = "
        SELECT 
            t.id AS task_id,
            t.task_code, 
            t.task_title, 
            t.success_indicator
        FROM user_tasks ut
        JOIN tasks t ON t.id = ut.task_id
        WHERE ut.user_id = ?
        ORDER BY 
            CAST(SUBSTRING_INDEX(t.task_code,'.',1) AS UNSIGNED), 
            CAST(SUBSTRING_INDEX(t.task_code,'.',-1) AS UNSIGNED)
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$tasks = $stmt->get_result();

$conn->select_db('ipcr_system'); 
$p = $conn->prepare("SELECT month, year FROM login_periods WHERE id=?");
$p->bind_param("i", $period_id);
$p->execute();
$period = $p->get_result()->fetch_assoc();
$period_display = $period['month'] . ' ' . $period['year'];

$saved_periods = [];
$saved_entries_map = [];
$source_dbs = ['ipcr_system', 'ditso'];

foreach ($source_dbs as $source_db) {
    $has_updated_at = false;
    $col_stmt = $conn->prepare("SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'task_accomplishments' AND COLUMN_NAME = 'updated_at' LIMIT 1");
    if ($col_stmt) {
        $col_stmt->bind_param("s", $source_db);
        $col_stmt->execute();
        $has_updated_at = (bool)$col_stmt->get_result()->fetch_row();
        $col_stmt->close();
    }

    $conn->select_db($source_db);
    $saved_at_expr = $has_updated_at ? "COALESCE(updated_at, created_at)" : "created_at";
    $saved_periods_sql = "SELECT DISTINCT period_id, {$saved_at_expr} AS last_saved_at FROM task_accomplishments WHERE user_id = ?";
    $saved_periods_stmt = $conn->prepare($saved_periods_sql);
    if (!$saved_periods_stmt) {
        continue;
    }

    $saved_periods_stmt->bind_param("i", $user_id);
    $saved_periods_stmt->execute();
    $saved_periods_result = $saved_periods_stmt->get_result();

    while ($saved_period_row = $saved_periods_result->fetch_assoc()) {
        $saved_period_id = (int)($saved_period_row['period_id'] ?? 0);
        if ($saved_period_id <= 0) {
            continue;
        }

        $last_saved_at_raw = trim((string)($saved_period_row['last_saved_at'] ?? ''));
        $entry_key = $saved_period_id . '|' . $last_saved_at_raw;
        $saved_entries_map[$entry_key] = [
            'period_id' => $saved_period_id,
            'last_saved_at_raw' => $last_saved_at_raw
        ];
    }

    $saved_periods_stmt->close();
}

$conn->select_db('ipcr_system');
$period_lookup_stmt = $conn->prepare("SELECT month, year FROM ipcr_system.login_periods WHERE id = ? LIMIT 1");
if ($period_lookup_stmt) {
    foreach ($saved_entries_map as $entry) {
        $saved_period_id = (int)($entry['period_id'] ?? 0);
        $last_saved_at_raw = trim((string)($entry['last_saved_at_raw'] ?? ''));
        if ($saved_period_id <= 0) {
            continue;
        }

        $period_lookup_stmt->bind_param("i", $saved_period_id);
        $period_lookup_stmt->execute();
        $period_meta = $period_lookup_stmt->get_result()->fetch_assoc();
        if (!$period_meta) {
            continue;
        }

        $saved_period_label = strtoupper(trim((string)$period_meta['month']) . ' ' . trim((string)$period_meta['year']));
        $saved_date_display = 'Unknown date';
        $saved_time_display = 'Unknown time';
        if ($last_saved_at_raw !== '') {
            $last_saved_ts = strtotime($last_saved_at_raw);
            if ($last_saved_ts !== false) {
                $saved_date_display = date('M j, Y', $last_saved_ts);
                $saved_time_display = date('g:i A', $last_saved_ts);
            }
        }

        $entry_key = $saved_period_id . '::' . $last_saved_at_raw;

        $saved_periods[] = [
            'id' => $saved_period_id,
            'entry_key' => $entry_key,
            'label' => $saved_period_label,
            'saved_date' => $saved_date_display,
            'saved_time' => $saved_time_display,
            'saved_at_raw' => $last_saved_at_raw
        ];
    }
}

usort($saved_periods, function($a, $b) {
    $a_ts = strtotime((string)($a['saved_at_raw'] ?? '')) ?: 0;
    $b_ts = strtotime((string)($b['saved_at_raw'] ?? '')) ?: 0;
    return $b_ts <=> $a_ts;
});

$conn->select_db($task_db);

$current_mfo = null; 

$ratingMatrix = [];

if ($task_db === 'ditso') {

    $conn->select_db('ditso');

    $sql = "
        SELECT 
            si.code,
            pr.rating,
            pr.quality,
            pr.efficiency,
            pr.timeliness
        FROM performance_ratings pr
        JOIN success_indicators si 
            ON si.si_id = pr.si_id
    ";

    $res = $conn->query($sql);

    if ($res) {
        while ($row = $res->fetch_assoc()) {

            $code = trim($row['code']);
            $rating = (int)$row['rating'];

            if (!isset($ratingMatrix[$code])) {
                $ratingMatrix[$code] = [
                    'Q' => [],
                    'E' => [],
                    'T' => []
                ];
            }

            $quality = trim((string)$row['quality']);
            $efficiency = trim((string)$row['efficiency']);
            $timeliness = trim((string)$row['timeliness']);

            if ($quality !== '') {
                $ratingMatrix[$code]['Q'][$rating] = $quality;
            }
            if ($efficiency !== '') {
                $ratingMatrix[$code]['E'][$rating] = $efficiency;
            }
            if ($timeliness !== '') {
                $ratingMatrix[$code]['T'][$rating] = $timeliness;
            }
        }
    }

}   else {

    $conn->select_db('ipcr_system'); 

    $matrixRes = $conn->query("
        SELECT success_indicator, category, input_value, rating 
        FROM rating_matrix
    ");

    if ($matrixRes) {
        while ($row = $matrixRes->fetch_assoc()) {

            $si   = trim((string)$row['success_indicator']);
            $cat  = trim((string)$row['category']);
            $rate = (int)$row['rating'];
            $val  = trim((string)$row['input_value']);

            if ($si !== '' && $cat !== '' && $rate > 0) {
                $ratingMatrix[$si][$cat][$rate] = $val;
            }
        }
    }
}


$ratingMatrixJson = json_encode($ratingMatrix, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
$savedPeriodsJson = json_encode($saved_periods, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
$currentPeriodLabel = strtoupper(trim((string)($period['month'] ?? '')) . ' ' . trim((string)($period['year'] ?? '')));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IPCR Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        
        
        .smart-area {
            min-height: 100px;
            max-height: 200px;
            overflow-y: auto;
            white-space: pre-wrap;
            outline: none;
        }
        .smart-area u {
            text-decoration: none;
            border-bottom: 2px solid #3b82f6;
            background-color: #eff6ff;
            color: #1e3a8a;
            font-weight: 600;
            padding: 0 2px;
            border-radius: 2px;
        }
        
        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { 
            -webkit-appearance: none; 
            margin: 0; 
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <?php include '../includes/sidebar.php'; ?>

    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6 z-10">
            <h1 class="text-xl font-bold text-slate-800">Performance Review <span class="text-slate-400 text-sm font-normal ml-2">Period: <?= $period_display ?></span></h1>
            
            <div class="flex items-center space-x-6">
                <div class="text-right">
                    <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Final Rating</p>
                    <p class="text-2xl font-bold text-blue-600 leading-none" id="header-grand-avg">0.00</p>
                </div>
                <div class="h-10 w-px bg-slate-200"></div>
                <div class="text-right">
                    <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Adjectival</p>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800" id="header-adjectival">
                        ---
                    </span>
                </div>
                <button type="button"
                   class="ml-4 inline-flex items-center px-4 py-2 border border-slate-300 text-sm font-medium rounded-md text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition js-print-ipcr">
                    Print IPCR
                </button>
                <a href="ipcr.php?fresh=1"
                   class="ml-4 inline-flex items-center px-4 py-2 border border-slate-300 text-sm font-medium rounded-md text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                    New Clean IPCR
                </a>
                <button type="submit" form="ipcr-form" class="ml-4 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                    Save Changes
                </button>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto bg-slate-50 p-6">
            <div class="max-w-6xl mx-auto">
                <?php if ($is_fresh_mode): ?>
                    <div class="mb-4 rounded-md border border-blue-300 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                        Fresh mode is active. The form is loaded with no saved data.
                    </div>
                <?php endif; ?>
                
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6 border-l-4 border-blue-500">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Commitment Statement</h3>
                            <div class="mt-2 text-sm text-blue-700 leading-relaxed">
                                I, <span class="font-bold border-b border-blue-300"><?= htmlspecialchars($user['full_name']) ?></span>, 
                                <span class="font-bold border-b border-blue-300"><?= htmlspecialchars($user['position']) ?></span> of 
                                <span class="font-bold border-b border-blue-300"><?= htmlspecialchars($user['division']) ?></span>, 
                                commit to deliver and agree to be rated on the attainment of the following targets in accordance with the indicated measures.
                            </div>
                        </div>
                    </div>
                </div>

                <form id="ipcr-form" method="POST" action="save_ipcr.php">
                    <input type="hidden" name="system" value="<?= $task_db ?>">
                    <div class="space-y-6">

                        <?php $current_mfo = null; ?>

                        <?php while ($t = $tasks->fetch_assoc()): 
                            $siCode = trim($t['task_code']);
                            $dueDateValue = isset($t['due_date_timeline']) ? trim((string)$t['due_date_timeline']) : '';
                            $row_mfo_id = $t['mfo_id'] ?? '__default_mfo__';
                            $taskId = (int)($t['task_id'] ?? 0);
                            $savedData = $saved_task_data[$taskId] ?? null;
                            $savedNarrative = (string)($savedData['actual_accomplishment'] ?? '');
                            $savedQ = (int)($savedData['q_rating'] ?? 0);
                            $savedE = (int)($savedData['e_rating'] ?? 0);
                            $savedT = (int)($savedData['t_rating'] ?? 0);
                            $savedCount = 0;
                            $savedSum = 0;
                            if ($savedQ > 0) { $savedSum += $savedQ; $savedCount++; }
                            if ($savedE > 0) { $savedSum += $savedE; $savedCount++; }
                            if ($savedT > 0) { $savedSum += $savedT; $savedCount++; }
                            $savedAvg = $savedCount > 0 ? number_format($savedSum / $savedCount, 2) : '0.00';
                            $savedAvgClass = 'text-xl font-black text-slate-800 avg-cell';
                            if ((float)$savedAvg >= 4.5) {
                                $savedAvgClass = 'text-xl font-black text-green-600 avg-cell';
                            } elseif ((float)$savedAvg > 0 && (float)$savedAvg < 3) {
                                $savedAvgClass = 'text-xl font-black text-red-600 avg-cell';
                            }

                            if ($current_mfo !== $row_mfo_id):
                                if ($current_mfo !== null):
                                    echo "</div></div>";
                                endif;

                                $current_mfo = $row_mfo_id;

                                $related_docs_html = '';
                                if (!empty($t['related_docs'])) {
                                    $docs = explode(',', $t['related_docs']); 
                                    $letters = range('a', 'z');
                                    foreach ($docs as $i => $doc) {
                                        $related_docs_html .= $letters[$i] . '. ' . trim($doc) . "<br>";
                                    }
                                }
                        ?>

                        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                            
                            <div class="p-5 bg-slate-100 border-b border-slate-200">
                                <h3 class="text-sm font-bold text-slate-900 mb-2">
                                    <?= nl2br(htmlspecialchars($t['task_title'])) ?>
                                </h3>

                                <?php if (!empty($related_docs_html)): ?>
                                    <div class="text-xs text-slate-500 italic">
                                        <?= $related_docs_html ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="divide-y divide-slate-200">

                        <?php endif; ?>

                                <div class="grid grid-cols-12 divide-x divide-slate-100 task-row" id="row-<?= $t['task_id'] ?>">

                                    <div class="col-span-12 lg:col-span-4 p-5 bg-slate-50/50">
                                        <div class="flex items-center mb-3">
                                            <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-200 text-slate-700">
                                                <?= htmlspecialchars($t['task_code']) ?>
                                            </span>
                                        </div>

                                        <div class="text-xs text-slate-500 italic border-t border-slate-200 pt-3">
                                            <div class="flex items-center justify-between gap-2 mb-1">
                                                <span class="font-bold text-slate-600 block">
                                                    Success Indicator:
                                                </span>

                                                <?php if ($is_ditso_admin): ?>
                                                    <button type="button"
                                                            class="edit-si-btn inline-flex items-center px-2 py-1 text-[10px] font-semibold tracking-wide uppercase rounded border border-slate-300 text-slate-700 bg-white hover:bg-slate-100 transition"
                                                            data-si-id="<?= (int)$t['task_id'] ?>"
                                                            data-si-description="<?= htmlspecialchars($t['success_indicator'], ENT_QUOTES) ?>">
                                                        Edit
                                                    </button>
                                                <?php endif; ?>
                                            </div>

                                            <div id="si-display-<?= (int)$t['task_id'] ?>">
                                                <?= htmlspecialchars($t['task_code']) ?>:
                                                <span class="si-description"><?= htmlspecialchars($t['success_indicator']) ?></span>
                                                <?php if ($dueDateValue !== ''): ?>
                                                    (Due: <?= htmlspecialchars($dueDateValue) ?>)
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-span-12 lg:col-span-6 p-5 relative smart-cell"
                                        data-task-id="<?= $t['task_id'] ?>"
                                        data-si-code="<?= htmlspecialchars($siCode) ?>"
                                        data-success-indicator="<?= htmlspecialchars($t['success_indicator'], ENT_QUOTES) ?>">
                                        
                                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wide mb-2">
                                            Actual Accomplishment
                                        </label>
                                        
                                        <div class="smart-area w-full p-3 bg-white border border-slate-200 rounded-lg text-sm text-slate-700 shadow-inner"
                                            contenteditable="true"
                                            id="div-<?= $t['task_id'] ?>"><?= $savedNarrative ?></div>
                                            
                                        <input type="hidden" name="narrative[<?= $t['task_id'] ?>]" id="input-<?= $t['task_id'] ?>" value="<?= htmlspecialchars($savedNarrative, ENT_QUOTES) ?>">
                                        
                                        <p class="text-[10px] text-slate-400 mt-2 text-right">
                                            Auto-generated based on QET ratings
                                        </p>
                                    </div>

                                    <div class="col-span-12 lg:col-span-2 bg-slate-50 p-4 flex flex-col justify-center items-center space-y-3">
                                        <div class="w-full space-y-2">
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs font-bold text-slate-500 w-4">Q</span>
                                                <input type="number" name="q[<?= $t['task_id'] ?>]" min="1" max="5"
                                                    value="<?= $savedQ > 0 ? $savedQ : '' ?>"
                                                    class="rating-input w-12 h-8 text-center text-sm font-bold text-slate-700 bg-white border border-slate-300 rounded">
                                            </div>

                                            <div class="flex items-center justify-between">
                                                <span class="text-xs font-bold text-slate-500 w-4">E</span>
                                                <input type="number" name="e[<?= $t['task_id'] ?>]" min="1" max="5"
                                                    value="<?= $savedE > 0 ? $savedE : '' ?>"
                                                    class="rating-input w-12 h-8 text-center text-sm font-bold text-slate-700 bg-white border border-slate-300 rounded">
                                            </div>

                                            <div class="flex items-center justify-between">
                                                <span class="text-xs font-bold text-slate-500 w-4">T</span>
                                                <input type="number" name="t[<?= $t['task_id'] ?>]" min="1" max="5"
                                                    value="<?= $savedT > 0 ? $savedT : '' ?>"
                                                    class="rating-input w-12 h-8 text-center text-sm font-bold text-slate-700 bg-white border border-slate-300 rounded">
                                            </div>
                                        </div>

                                        <div class="w-full pt-3 border-t border-slate-200 mt-2 text-center">
                                            <span class="text-[10px] text-slate-400 uppercase font-bold block">AVG</span>
                                            <span class="<?= $savedAvgClass ?>" id="avg-<?= $t['task_id'] ?>"><?= $savedAvg ?></span>
                                        </div>
                                    </div>

                                </div>

                        <?php endwhile; ?>

                        <?php if ($current_mfo !== null): ?>
                            </div></div>
                        <?php endif; ?>

                    </div>

                    <div class="mt-8 flex justify-end space-x-4 mb-12">
                        <button type="button"
                        class="inline-flex items-center px-4 py-2 border border-slate-300 shadow-sm text-sm font-medium rounded-md text-slate-700 bg-white hover:bg-slate-50 js-print-ipcr">
                            Print IPCR Form
                        </button>

                        <button type="submit"
                                class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-slate-900 hover:bg-slate-800">
                            Save Final Review
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <div id="si-edit-modal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 px-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="si-edit-title">
        <div class="w-full max-w-2xl rounded-xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 id="si-edit-title" class="text-base font-semibold text-slate-900">Edit Success Indicator</h2>
                <button type="button"
                        id="si-edit-close"
                        class="rounded p-1 text-slate-500 hover:bg-slate-100 hover:text-slate-700"
                        aria-label="Close edit modal">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>

            <div class="px-5 py-4">
                <label for="si-edit-input" class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Success Indicator Text
                </label>
                <textarea id="si-edit-input"
                          rows="6"
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"></textarea>
                <p id="si-edit-feedback" class="mt-2 hidden text-xs font-medium"></p>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-slate-200 px-5 py-4">
                <button type="button"
                        id="si-edit-cancel"
                        class="inline-flex items-center rounded border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Cancel
                </button>
                <button type="button"
                        id="si-edit-save"
                        class="inline-flex items-center rounded bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Save Changes
                </button>
            </div>
        </div>
    </div>

    <div id="si-confirm-modal"
         class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/70 px-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="si-confirm-title">
        <div class="w-full max-w-3xl rounded-xl bg-white shadow-2xl">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 id="si-confirm-title" class="text-base font-semibold text-slate-900">Confirm Update</h2>
            </div>

            <div class="px-5 py-4">
                <p class="text-sm text-slate-700">
                    Are you sure you want to update this Success Indicator?
                </p>

                <div class="mt-4 grid grid-cols-1 gap-3 lg:grid-cols-2">
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3">
                        <p class="mb-2 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Before</p>
                        <p id="si-confirm-before"
                           class="max-h-48 overflow-y-auto whitespace-pre-wrap break-words text-xs text-slate-700"></p>
                    </div>

                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-3">
                        <p class="mb-2 text-[11px] font-semibold uppercase tracking-wide text-blue-600">After</p>
                        <p id="si-confirm-after"
                           class="max-h-48 overflow-y-auto whitespace-pre-wrap break-words text-xs text-slate-800"></p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-slate-200 px-5 py-4">
                <button type="button"
                        id="si-confirm-cancel"
                        class="inline-flex items-center rounded border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Go Back
                </button>
                <button type="button"
                        id="si-confirm-continue"
                        class="inline-flex items-center rounded bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Yes, Update
                </button>
            </div>
        </div>
    </div>

    <div id="print-options-modal"
         class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/70 px-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="print-options-title">
        <div class="w-full max-w-lg rounded-xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 id="print-options-title" class="text-base font-semibold text-slate-900">Print IPCR Options</h2>
                <button type="button"
                        id="print-options-close"
                        class="rounded p-1 text-slate-500 hover:bg-slate-100 hover:text-slate-700"
                        aria-label="Close print options">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>

            <div class="px-5 py-4 space-y-4">
                <p class="text-sm text-slate-700">Choose which IPCR version to print:</p>

                <label class="flex items-start gap-3 rounded-lg border border-slate-200 p-3 hover:bg-slate-50 cursor-pointer">
                    <input type="radio" name="print-source" id="print-source-current" value="current" class="mt-1" checked>
                    <span class="text-sm text-slate-700">
                        <span class="block font-semibold text-slate-900">Current IPCR (in-progress)</span>
                        <span class="block text-xs text-slate-500">Uses current form inputs for period <?= htmlspecialchars($currentPeriodLabel) ?>.</span>
                    </span>
                </label>

                <label class="flex items-start gap-3 rounded-lg border border-slate-200 p-3 hover:bg-slate-50 cursor-pointer">
                    <input type="radio" name="print-source" id="print-source-saved" value="saved" class="mt-1">
                    <span class="text-sm text-slate-700 w-full">
                        <span class="block font-semibold text-slate-900">All Saved IPCR</span>
                        <span class="block text-xs text-slate-500 mb-2">Lists every saved IPCR period with last saved timestamp.</span>
                        <select id="saved-period-select" class="w-full rounded border border-slate-300 px-3 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500" disabled>
                            <option value="">Select a saved IPCR with timestamp</option>
                        </select>
                    </span>
                </label>

                <p id="print-options-feedback" class="hidden text-xs font-medium text-red-600"></p>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-slate-200 px-5 py-4">
                <button type="button"
                        id="print-options-cancel"
                        class="inline-flex items-center rounded border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Cancel
                </button>
                <button type="button"
                        id="print-options-proceed"
                        class="inline-flex items-center rounded bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Continue to Print
                </button>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        
        
        // --- RegEx Helpers ---
        function escapeRegExp(string) {
            return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        function getVariations(text) {
            if (!text) return [];
            const variations = [text.trim()]; 
            const numMap = { '1':'one (1)', '2':'two (2)', '3':'three (3)', '4':'four (4)', '5':'five (5)', '6':'six (6)', '7':'seven (7)', '8':'eight (8)', '9':'nine (9)', '10':'ten (10)' };
            
            const match = text.match(/^(\d+)\s+(.*)/);
            if (match) {
                const number = match[1];
                const rest = match[2];
                if (numMap[number]) variations.push(`${numMap[number]} ${rest}`); 
            }
            return variations;
        }

        const ratingMatrix = <?= $ratingMatrixJson ?>;
        const systemType = "<?= $task_db ?>";
        const savedPeriods = <?= $savedPeriodsJson ?: '[]' ?>;

        const siEditModal = document.getElementById('si-edit-modal');
        const siEditInput = document.getElementById('si-edit-input');
        const siEditFeedback = document.getElementById('si-edit-feedback');
        const siEditSaveBtn = document.getElementById('si-edit-save');
        const siEditCancelBtn = document.getElementById('si-edit-cancel');
        const siEditCloseBtn = document.getElementById('si-edit-close');
        const siConfirmModal = document.getElementById('si-confirm-modal');
        const siConfirmBefore = document.getElementById('si-confirm-before');
        const siConfirmAfter = document.getElementById('si-confirm-after');
        const siConfirmCancelBtn = document.getElementById('si-confirm-cancel');
        const siConfirmContinueBtn = document.getElementById('si-confirm-continue');
        const printOptionsModal = document.getElementById('print-options-modal');
        const printOptionsCloseBtn = document.getElementById('print-options-close');
        const printOptionsCancelBtn = document.getElementById('print-options-cancel');
        const printOptionsProceedBtn = document.getElementById('print-options-proceed');
        const printOptionsFeedback = document.getElementById('print-options-feedback');
        const printSourceCurrent = document.getElementById('print-source-current');
        const printSourceSaved = document.getElementById('print-source-saved');
        const savedPeriodSelect = document.getElementById('saved-period-select');
        const ipcrForm = document.getElementById('ipcr-form');
        let hasUnsavedChanges = false;
        let isSubmittingForSave = false;
        let activeEditButton = null;
        let pendingEditPayload = null;

        function markUnsavedChanges() {
            hasUnsavedChanges = true;
        }

        window.addEventListener('beforeunload', function(event) {
            if (!hasUnsavedChanges || isSubmittingForSave) {
                return;
            }

            event.preventDefault();
            event.returnValue = '';
        });

        if (ipcrForm) {
            ipcrForm.addEventListener('submit', function() {
                syncNarrativesToHiddenInputs();
                isSubmittingForSave = true;
                hasUnsavedChanges = false;
            });
        }

        function clearEditFeedback() {
            if (!siEditFeedback) return;
            siEditFeedback.textContent = '';
            siEditFeedback.classList.add('hidden');
            siEditFeedback.classList.remove('text-red-600', 'text-green-600');
        }

        function setEditFeedback(message, type = 'error') {
            if (!siEditFeedback) return;

            siEditFeedback.textContent = message;
            siEditFeedback.classList.remove('hidden', 'text-red-600', 'text-green-600');
            siEditFeedback.classList.add(type === 'success' ? 'text-green-600' : 'text-red-600');
        }

        function setEditModalSavingState(isSaving) {
            if (siEditSaveBtn) {
                siEditSaveBtn.disabled = isSaving;
                siEditSaveBtn.textContent = isSaving ? 'Saving...' : 'Save Changes';
            }
            if (siEditCancelBtn) {
                siEditCancelBtn.disabled = isSaving;
            }
            if (siEditCloseBtn) {
                siEditCloseBtn.disabled = isSaving;
            }
        }

        function setConfirmModalSavingState(isSaving) {
            if (siConfirmContinueBtn) {
                siConfirmContinueBtn.disabled = isSaving;
                siConfirmContinueBtn.textContent = isSaving ? 'Saving...' : 'Yes, Update';
            }
            if (siConfirmCancelBtn) {
                siConfirmCancelBtn.disabled = isSaving;
            }
        }

        function closeConfirmModal() {
            if (!siConfirmModal) return;

            siConfirmModal.classList.add('hidden');
            siConfirmModal.classList.remove('flex');
            setConfirmModalSavingState(false);

            if (siConfirmBefore) {
                siConfirmBefore.textContent = '';
            }

            if (siConfirmAfter) {
                siConfirmAfter.textContent = '';
            }

            pendingEditPayload = null;
        }

        function openConfirmModal(payload) {
            if (!siConfirmModal) {
                return;
            }

            pendingEditPayload = payload;

            if (siConfirmBefore) {
                siConfirmBefore.textContent = payload.currentDescription || '(empty)';
            }

            if (siConfirmAfter) {
                siConfirmAfter.textContent = payload.trimmedDescription || '(empty)';
            }

            setConfirmModalSavingState(false);
            siConfirmModal.classList.remove('hidden');
            siConfirmModal.classList.add('flex');
        }

        function openEditModal(button) {
            if (!siEditModal || !siEditInput) return;

            activeEditButton = button;
            clearEditFeedback();
            siEditInput.value = (button.dataset.siDescription || '').trim();

            siEditModal.classList.remove('hidden');
            siEditModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');

            window.setTimeout(function() {
                siEditInput.focus();
                siEditInput.setSelectionRange(siEditInput.value.length, siEditInput.value.length);
            }, 0);
        }

        function closeEditModal() {
            if (!siEditModal) return;

            closeConfirmModal();
            siEditModal.classList.add('hidden');
            siEditModal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
            clearEditFeedback();
            activeEditButton = null;
        }

        function smartReplaceDitso(sentence, siCode, qVal, eVal, tVal) {

    if (!ratingMatrix[siCode]) return sentence;

    let newHtml = sentence;

    const applyCategory = (category, ratingValue, baselineRating) => {

        const r = Math.round(ratingValue);
        if (!r) return;

        const categoryRatings = ratingMatrix[siCode][category] || {};
        const searchText = categoryRatings[baselineRating];
        const replaceText = categoryRatings[r];

        if (!searchText || !replaceText) return;
        if (replaceText === 'N/A' || searchText === replaceText) return;

        const escaped = escapeRegExp(searchText);
        const regex = new RegExp(escaped, 'i');

        newHtml = newHtml.replace(regex, `<u>${replaceText}</u>`);
    };

    applyCategory('T', tVal, 3);
    applyCategory('E', eVal, 5);
    applyCategory('Q', qVal, 3);

    return newHtml;
}


        // --- Smart Replace ---
        function smartReplace(sentence, siCode, qVal, eVal, tVal) {
            if (!ratingMatrix[siCode]) return sentence;
            let newHtml = sentence;

            const replaceCategory = (category, userRating, standardRatingToFind) => {
                const r = Math.round(userRating);
                if (!r || !ratingMatrix[siCode][category]) return;

                const actualText = ratingMatrix[siCode][category][r];
                const standardText = ratingMatrix[siCode][category][standardRatingToFind];

                if (!actualText || !standardText) return;

                const searchPhrases = getVariations(standardText);
                let found = false;

                for (const phrase of searchPhrases) {
                    if (!phrase) continue;
                    const regex = new RegExp(escapeRegExp(phrase), 'i');
                    if (regex.test(newHtml)) {
                        const replacement = `<u>${actualText}</u>`;
                        newHtml = newHtml.replace(regex, replacement);
                        found = true;
                        break; 
                    }
                }
                if (!found && category === 'E' && standardText.includes('100%') && newHtml.includes('100%')) {
                     const replacement = `<u>${actualText}</u>`;
                     newHtml = newHtml.replace('100%', replacement);
                }
            };

            replaceCategory('T', tVal, 3);
            replaceCategory('E', eVal, 5);
            replaceCategory('Q', qVal, 3);
            return newHtml;
        }

        // --- Calculations ---
        function updateGrandTotal() {
            let totalSum = 0;
            let totalCount = 0;

            document.querySelectorAll('.avg-cell').forEach(cell => {
                const val = parseFloat(cell.textContent);
                if (val > 0) {
                    totalSum += val;
                    totalCount++;
                }
            });

            const grandAvg = totalCount > 0 ? (totalSum / totalCount).toFixed(2) : "0.00";
            
            // Update Header Score
            document.getElementById('header-grand-avg').textContent = grandAvg;

            // Determine Adjectival Rating
            const avgNum = parseFloat(grandAvg);
            let adjectival = "---";
            let badgeClass = "bg-gray-100 text-gray-800";
            
            if (avgNum >= 4.51) { adjectival = "Outstanding"; badgeClass = "bg-green-100 text-green-800"; }
            else if (avgNum >= 3.51) { adjectival = "Very Satisfactory"; badgeClass = "bg-blue-100 text-blue-800"; }
            else if (avgNum >= 2.51) { adjectival = "Satisfactory"; badgeClass = "bg-yellow-100 text-yellow-800"; }
            else if (avgNum >= 1.51) { adjectival = "Unsatisfactory"; badgeClass = "bg-orange-100 text-orange-800"; }
            else if (avgNum > 0) { adjectival = "Poor"; badgeClass = "bg-red-100 text-red-800"; }
            
            const badge = document.getElementById('header-adjectival');
            badge.textContent = adjectival;
            badge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${badgeClass}`;
        }

        
        document.querySelectorAll('.rating-input').forEach(input => {
        input.addEventListener('input', function() {
        markUnsavedChanges();
        
        let val = parseInt(this.value);
        if (isNaN(val)) val = '';
        else if (val < 1) val = 1;
        else if (val > 5) val = 5;
        this.value = val;

        const row = this.closest('.task-row'); 
        const taskId = row.querySelector('.smart-cell').dataset.taskId;
        const siCode = row.querySelector('.smart-cell').dataset.siCode;
        const successIndicator = row.querySelector('.smart-cell').dataset.successIndicator;
        
        const divArea = document.getElementById('div-' + taskId);
        const hiddenInput = document.getElementById('input-' + taskId);
        const avgCell = document.getElementById('avg-' + taskId);

        const qInput = row.querySelector(`input[name="q[${taskId}]"]`);
        const eInput = row.querySelector(`input[name="e[${taskId}]"]`);
        const tInput = row.querySelector(`input[name="t[${taskId}]"]`);

        const q = qInput.value ? parseFloat(qInput.value) : 0;
        const e = eInput.value ? parseFloat(eInput.value) : 0;
        const t = tInput.value ? parseFloat(tInput.value) : 0;

        
        let sum = 0, count = 0;
        if (q) { sum += q; count++; }
        if (e) { sum += e; count++; }
        if (t) { sum += t; count++; }
        const avg = count > 0 ? (sum / count).toFixed(2) : "0.00";
        avgCell.textContent = avg;

        
        if (avg >= 4.5) avgCell.className = "text-xl font-black text-green-600 avg-cell";
        else if (avg > 0 && avg < 3) avgCell.className = "text-xl font-black text-red-600 avg-cell";
        else avgCell.className = "text-xl font-black text-slate-800 avg-cell";

        
        if (q || e || t) {

    let generatedHtml;

    if (systemType === 'ditso') {
    generatedHtml = smartReplaceDitso(successIndicator, siCode, q, e, t);
} else {
    generatedHtml = smartReplace(successIndicator, siCode, q, e, t);
}

    divArea.innerHTML = generatedHtml;
    hiddenInput.value = generatedHtml;

} else {
    divArea.innerHTML = "";
    hiddenInput.value = "";
}

        updateGrandTotal();
    });
});

        function submitSuccessIndicatorEdit() {
            if (!activeEditButton || !siEditInput) {
                return;
            }

            clearEditFeedback();

            const button = activeEditButton;
            const siId = button.dataset.siId;
            const currentDescription = (button.dataset.siDescription || '').trim();
            const trimmedDescription = siEditInput.value.trim();

            if (trimmedDescription === '') {
                setEditFeedback('Success Indicator cannot be empty.');
                siEditInput.focus();
                return;
            }

            if (trimmedDescription === currentDescription) {
                closeEditModal();
                return;
            }

            openConfirmModal({
                button,
                siId,
                currentDescription,
                trimmedDescription
            });
        }

        async function performSuccessIndicatorEdit(payload) {
            if (!payload) {
                return;
            }

            const { button, siId, trimmedDescription } = payload;

            const originalLabel = button.textContent;
            button.disabled = true;
            button.textContent = 'Saving...';
            setEditModalSavingState(true);
            setConfirmModalSavingState(true);

            try {
                const requestPayload = new URLSearchParams();
                requestPayload.set('si_id', siId);
                requestPayload.set('description', trimmedDescription);

                const response = await fetch('update_success_indicator.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: requestPayload.toString()
                });

                let data = null;
                try {
                    data = await response.json();
                } catch (jsonError) {
                    throw new Error('Server returned an invalid response.');
                }

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Unable to update Success Indicator.');
                }

                button.dataset.siDescription = data.success_indicator;

                const row = button.closest('.task-row');
                if (row) {
                    const smartCell = row.querySelector('.smart-cell');
                    if (smartCell) {
                        smartCell.dataset.successIndicator = data.success_indicator;
                    }

                    const descriptionNode = row.querySelector('.si-description');
                    if (descriptionNode) {
                        descriptionNode.textContent = data.success_indicator;
                    }

                    const triggerInput = row.querySelector('.rating-input');
                    if (triggerInput) {
                        triggerInput.dispatchEvent(new Event('input'));
                    }
                }

                setEditFeedback('Success Indicator updated successfully.', 'success');
                window.setTimeout(closeEditModal, 350);
            } catch (error) {
                setEditFeedback(error.message || 'Failed to update Success Indicator.');
            } finally {
                closeConfirmModal();
                button.disabled = false;
                button.textContent = originalLabel;
                setEditModalSavingState(false);
            }
        }

        document.querySelectorAll('.edit-si-btn').forEach(button => {
            button.addEventListener('click', function() {
                openEditModal(this);
            });
        });

        if (siEditSaveBtn) {
            siEditSaveBtn.addEventListener('click', function() {
                submitSuccessIndicatorEdit();
            });
        }

        if (siConfirmContinueBtn) {
            siConfirmContinueBtn.addEventListener('click', function() {
                if (!pendingEditPayload) return;
                performSuccessIndicatorEdit(pendingEditPayload);
            });
        }

        if (siConfirmCancelBtn) {
            siConfirmCancelBtn.addEventListener('click', function() {
                if (siConfirmContinueBtn && siConfirmContinueBtn.disabled) return;
                closeConfirmModal();
            });
        }

        if (siConfirmModal) {
            siConfirmModal.addEventListener('click', function(event) {
                if (event.target !== siConfirmModal) return;
                if (siConfirmContinueBtn && siConfirmContinueBtn.disabled) return;
                closeConfirmModal();
            });
        }

        if (siEditCancelBtn) {
            siEditCancelBtn.addEventListener('click', function() {
                if (siEditSaveBtn && siEditSaveBtn.disabled) return;
                closeEditModal();
            });
        }

        if (siEditCloseBtn) {
            siEditCloseBtn.addEventListener('click', function() {
                if (siEditSaveBtn && siEditSaveBtn.disabled) return;
                closeEditModal();
            });
        }

        if (siEditModal) {
            siEditModal.addEventListener('click', function(event) {
                if (event.target !== siEditModal) return;
                if (siEditSaveBtn && siEditSaveBtn.disabled) return;
                closeEditModal();
            });
        }

        if (siEditInput) {
            siEditInput.addEventListener('keydown', function(event) {
                if ((event.ctrlKey || event.metaKey) && event.key === 'Enter') {
                    event.preventDefault();
                    submitSuccessIndicatorEdit();
                }
            });
        }

        document.addEventListener('keydown', function(event) {
            if (event.key !== 'Escape') return;

            if (printOptionsModal && !printOptionsModal.classList.contains('hidden')) {
                closePrintOptionsModal();
                return;
            }

            if (siConfirmModal && !siConfirmModal.classList.contains('hidden')) {
                if (siConfirmContinueBtn && siConfirmContinueBtn.disabled) return;
                closeConfirmModal();
                return;
            }

            if (!siEditModal || siEditModal.classList.contains('hidden')) return;
            if (siEditSaveBtn && siEditSaveBtn.disabled) return;
            closeEditModal();
        });
        
        
        document.querySelectorAll('.smart-area').forEach(div => {
            div.addEventListener('input', function() {
                markUnsavedChanges();
                const id = this.id.replace('div-', '');
                document.getElementById('input-' + id).value = this.innerHTML;
            });
        });

        function syncNarrativesToHiddenInputs() {
            document.querySelectorAll('.smart-area').forEach(div => {
                const id = div.id.replace('div-', '');
                const hidden = document.getElementById('input-' + id);
                if (hidden) {
                    hidden.value = div.innerHTML;
                }
            });
        }

        function setPrintOptionsFeedback(message) {
            if (!printOptionsFeedback) return;

            if (!message) {
                printOptionsFeedback.textContent = '';
                printOptionsFeedback.classList.add('hidden');
                return;
            }

            printOptionsFeedback.textContent = message;
            printOptionsFeedback.classList.remove('hidden');
        }

        function closePrintOptionsModal() {
            if (!printOptionsModal) return;

            printOptionsModal.classList.add('hidden');
            printOptionsModal.classList.remove('flex');
            setPrintOptionsFeedback('');
        }

        function toggleSavedPeriodState() {
            if (!savedPeriodSelect || !printSourceSaved) return;

            const useSaved = !!printSourceSaved.checked;
            savedPeriodSelect.disabled = !useSaved;
            if (!useSaved) {
                setPrintOptionsFeedback('');
            }
        }

        function populateSavedPeriodSelect() {
            if (!savedPeriodSelect) return;

            while (savedPeriodSelect.options.length > 1) {
                savedPeriodSelect.remove(1);
            }

            savedPeriods.forEach(period => {
                const opt = document.createElement('option');
                opt.value = String(period.entry_key || period.id);
                opt.textContent = `${period.label} - Date: ${period.saved_date} - Time: ${period.saved_time}`;
                savedPeriodSelect.appendChild(opt);
            });
        }

        function openPrintOptionsModal() {
            if (!printOptionsModal) {
                submitCurrentFormToPrint();
                return;
            }

            populateSavedPeriodSelect();
            setPrintOptionsFeedback('');

            if (printSourceCurrent) {
                printSourceCurrent.checked = true;
            }

            if (savedPeriodSelect) {
                savedPeriodSelect.value = '';
            }

            toggleSavedPeriodState();

            printOptionsModal.classList.remove('hidden');
            printOptionsModal.classList.add('flex');
        }

        function submitSavedPeriodToPrint(periodId) {
            const printForm = document.createElement('form');
            printForm.method = 'POST';
            printForm.action = 'print_ipcr.php';
            printForm.target = '_blank';

            const inputPeriod = document.createElement('input');
            inputPeriod.type = 'hidden';
            inputPeriod.name = 'print_period_id';
            inputPeriod.value = String(periodId);

            const inputMode = document.createElement('input');
            inputMode.type = 'hidden';
            inputMode.name = 'print_source';
            inputMode.value = 'saved';

            printForm.appendChild(inputPeriod);
            printForm.appendChild(inputMode);
            document.body.appendChild(printForm);
            printForm.submit();
            document.body.removeChild(printForm);
        }

        function submitCurrentFormToPrint() {
            const form = document.getElementById('ipcr-form');
            if (!form) return;

            syncNarrativesToHiddenInputs();

            const originalAction = form.getAttribute('action') || '';
            const originalMethod = form.getAttribute('method') || 'POST';
            const originalTarget = form.getAttribute('target') || '';

            form.setAttribute('action', 'print_ipcr.php');
            form.setAttribute('method', 'POST');
            form.setAttribute('target', '_blank');
            form.submit();

            form.setAttribute('action', originalAction);
            form.setAttribute('method', originalMethod);
            if (originalTarget !== '') {
                form.setAttribute('target', originalTarget);
            } else {
                form.removeAttribute('target');
            }
        }

        if (printSourceCurrent) {
            printSourceCurrent.addEventListener('change', toggleSavedPeriodState);
        }

        if (printSourceSaved) {
            printSourceSaved.addEventListener('change', toggleSavedPeriodState);
        }

        if (printOptionsCloseBtn) {
            printOptionsCloseBtn.addEventListener('click', closePrintOptionsModal);
        }

        if (printOptionsCancelBtn) {
            printOptionsCancelBtn.addEventListener('click', closePrintOptionsModal);
        }

        if (printOptionsModal) {
            printOptionsModal.addEventListener('click', function(event) {
                if (event.target !== printOptionsModal) return;
                closePrintOptionsModal();
            });
        }

        if (printOptionsProceedBtn) {
            printOptionsProceedBtn.addEventListener('click', function() {
                if (printSourceSaved && printSourceSaved.checked) {
                    if (!savedPeriods.length) {
                        setPrintOptionsFeedback('No saved IPCR period found for this account.');
                        return;
                    }

                    const rawSelection = savedPeriodSelect ? savedPeriodSelect.value : '';
                    const selectedPeriodId = parseInt(String(rawSelection).split('::')[0], 10);
                    if (!selectedPeriodId) {
                        setPrintOptionsFeedback('Please select a saved period to print.');
                        return;
                    }

                    closePrintOptionsModal();
                    submitSavedPeriodToPrint(selectedPeriodId);
                    return;
                }

                closePrintOptionsModal();
                submitCurrentFormToPrint();
            });
        }

        document.querySelectorAll('.js-print-ipcr').forEach(button => {
            button.addEventListener('click', openPrintOptionsModal);
        });

        updateGrandTotal();
    });
    </script>
</body>
</html>