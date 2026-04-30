<?php
require '../config/database.php';
require '../includes/session.php';

$user_id = (int)($_SESSION['user_id'] ?? 0);

$conn->select_db('ipcr_system');
$u = $conn->prepare("SELECT full_name, position, division FROM users WHERE id=? LIMIT 1");
$u->bind_param("i", $user_id);
$u->execute();
$user = $u->get_result()->fetch_assoc();

if (!$user) {
    http_response_code(404);
    exit('User not found.');
}

$ditso_users = ['JAN MARK S. GUIBONE'];
$normalized_user_name = strtoupper(trim((string)$user['full_name']));
$task_db = in_array($normalized_user_name, $ditso_users, true) ? 'ditso' : 'ipcr_system';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = trim((string)($_POST['action'] ?? ''));
    $target_period_id = (int)($_POST['period_id'] ?? 0);

    if ($target_period_id > 0) {
        if ($action === 'update') {
            $_SESSION['period_id'] = $target_period_id;
            header('Location: ipcr.php?loaded_saved=1');
            exit;
        }

        if ($action === 'delete') {
            $conn->select_db($task_db);
            $del = $conn->prepare('DELETE FROM task_accomplishments WHERE user_id = ? AND period_id = ?');
            if ($del) {
                $del->bind_param('ii', $user_id, $target_period_id);
                $del->execute();
                $del->close();
            }

            header('Location: saved_ipcr.php?deleted=1');
            exit;
        }
    }

    header('Location: saved_ipcr.php');
    exit;
}

$conn->select_db($task_db);

$has_updated_at = false;
$col_stmt = $conn->prepare("SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'task_accomplishments' AND COLUMN_NAME = 'updated_at' LIMIT 1");
if ($col_stmt) {
    $col_stmt->bind_param('s', $task_db);
    $col_stmt->execute();
    $has_updated_at = (bool)$col_stmt->get_result()->fetch_row();
    $col_stmt->close();
}

$last_saved_expr = $has_updated_at ? 'COALESCE(ta.updated_at, ta.created_at)' : 'ta.created_at';
$updated_on_expr = $has_updated_at ? 'ta.updated_at' : 'ta.created_at';

$sql = "
    SELECT DISTINCT
        ta.period_id,
        lp.month,
        lp.year,
        {$last_saved_expr} AS saved_at,
        {$updated_on_expr} AS updated_on
    FROM task_accomplishments ta
    LEFT JOIN ipcr_system.login_periods lp
        ON lp.id = ta.period_id
    WHERE ta.user_id = ?
    ORDER BY saved_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$saved_list = $stmt->get_result();

$saved_rows = [];
while ($saved_row = $saved_list->fetch_assoc()) {
    $saved_rows[] = $saved_row;
}

$preview_data = [];
$preview_period_ids = [];
foreach ($saved_rows as $saved_row) {
    $pid = (int)($saved_row['period_id'] ?? 0);
    if ($pid > 0) {
        $preview_period_ids[$pid] = true;
    }
}

foreach (array_keys($preview_period_ids) as $pid) {
    if ($task_db === 'ditso') {
        $preview_sql = "
            SELECT
                ta.task_id,
                si.code AS task_code,
                mfo.title AS task_title,
                ta.actual_accomplishment,
                ta.q_rating,
                ta.e_rating,
                ta.t_rating
            FROM task_accomplishments ta
            JOIN success_indicators si
                ON si.si_id = ta.task_id
            LEFT JOIN major_final_outputs mfo
                ON mfo.mfo_id = si.mfo_id
            WHERE ta.user_id = ? AND ta.period_id = ?
            ORDER BY
                mfo.mfo_id,
                CAST(SUBSTRING_INDEX(si.code, '.', 1) AS UNSIGNED),
                CAST(SUBSTRING_INDEX(si.code, '.', -1) AS UNSIGNED)
        ";
    } else {
        $preview_sql = "
            SELECT
                ta.task_id,
                t.task_code,
                t.task_title,
                ta.actual_accomplishment,
                ta.q_rating,
                ta.e_rating,
                ta.t_rating
            FROM task_accomplishments ta
            JOIN tasks t
                ON t.id = ta.task_id
            WHERE ta.user_id = ? AND ta.period_id = ?
            ORDER BY
                CAST(SUBSTRING_INDEX(t.task_code, '.', 1) AS UNSIGNED),
                CAST(SUBSTRING_INDEX(t.task_code, '.', -1) AS UNSIGNED)
        ";
    }

    $preview_stmt = $conn->prepare($preview_sql);
    if (!$preview_stmt) {
        continue;
    }

    $preview_stmt->bind_param('ii', $user_id, $pid);
    $preview_stmt->execute();
    $preview_result = $preview_stmt->get_result();

    $preview_data[$pid] = [];
    while ($item = $preview_result->fetch_assoc()) {
        $preview_data[$pid][] = [
            'task_code' => (string)($item['task_code'] ?? ''),
            'task_title' => (string)($item['task_title'] ?? ''),
            'actual_accomplishment' => (string)($item['actual_accomplishment'] ?? ''),
            'q_rating' => (int)($item['q_rating'] ?? 0),
            'e_rating' => (int)($item['e_rating'] ?? 0),
            't_rating' => (int)($item['t_rating'] ?? 0)
        ];
    }

    $preview_stmt->close();
}

$previewDataJson = json_encode($preview_data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

$deleted_ok = isset($_GET['deleted']) && $_GET['deleted'] === '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved IPCR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

<?php include '../includes/sidebar.php'; ?>

<div class="flex-1 flex flex-col h-screen overflow-hidden">
    <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6">
        <h1 class="text-xl font-bold text-slate-800">Saved IPCR</h1>
        <div class="text-right">
            <p class="text-sm font-semibold text-slate-700"><?= htmlspecialchars((string)$user['full_name']) ?></p>
            <p class="text-xs text-slate-500"><?= strtoupper($task_db) ?> records</p>
        </div>
    </header>

    <main class="flex-1 overflow-y-auto bg-slate-50 p-6">
        <div class="max-w-6xl mx-auto">
            <?php if ($deleted_ok): ?>
                <div class="mb-4 rounded-md border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    Saved IPCR entry deleted successfully.
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 bg-slate-50">
                    <h2 class="text-sm font-semibold text-slate-700">All Saved IPCR</h2>
                </div>

                <?php if (count($saved_rows) === 0): ?>
                    <div class="p-6 text-sm text-slate-500">No saved IPCR found.</div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-slate-100 text-slate-700">
                                <tr>
                                    <th class="text-left px-4 py-3 border-b border-slate-200">Period</th>
                                    <th class="text-left px-4 py-3 border-b border-slate-200">Saved Date</th>
                                    <th class="text-left px-4 py-3 border-b border-slate-200">Saved Time</th>
                                    <th class="text-left px-4 py-3 border-b border-slate-200">Updated On Date</th>
                                    <th class="text-left px-4 py-3 border-b border-slate-200">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($saved_rows as $row): ?>
                                    <?php
                                        $period_id = (int)($row['period_id'] ?? 0);
                                        $month = trim((string)($row['month'] ?? ''));
                                        $year = trim((string)($row['year'] ?? ''));
                                        $period_label = ($month !== '' && $year !== '') ? strtoupper($month . ' ' . $year) : ('PERIOD ID ' . $period_id);
                                        $saved_at_raw = trim((string)($row['saved_at'] ?? ''));
                                        $saved_date_display = 'Unknown date';
                                        $saved_time_display = 'Unknown time';
                                        if ($saved_at_raw !== '') {
                                            $ts = strtotime($saved_at_raw);
                                            if ($ts !== false) {
                                                $saved_date_display = date('M j, Y', $ts);
                                                $saved_time_display = date('g:i A', $ts);
                                            }
                                        }

                                        $updated_on_raw = trim((string)($row['updated_on'] ?? ''));
                                        $updated_on_date_display = 'Unknown date';
                                        if ($updated_on_raw !== '') {
                                            $updated_ts = strtotime($updated_on_raw);
                                            if ($updated_ts !== false) {
                                                $updated_on_date_display = date('M j, Y', $updated_ts);
                                            }
                                        }
                                    ?>
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-4 py-3 border-b border-slate-100 font-medium text-slate-800"><?= htmlspecialchars($period_label) ?></td>
                                        <td class="px-4 py-3 border-b border-slate-100 text-slate-600"><?= htmlspecialchars($saved_date_display) ?></td>
                                        <td class="px-4 py-3 border-b border-slate-100 text-slate-600"><?= htmlspecialchars($saved_time_display) ?></td>
                                        <td class="px-4 py-3 border-b border-slate-100 text-slate-600\"><?= htmlspecialchars($updated_on_date_display) ?></td>
                                        <td class="px-4 py-3 border-b border-slate-100">
                                            <div class="flex items-center gap-2">
                                                <button type="button"
                                                        class="js-preview-saved inline-flex items-center rounded border border-indigo-300 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"
                                                        data-period-id="<?= $period_id ?>"
                                                        data-period-label="<?= htmlspecialchars($period_label, ENT_QUOTES) ?>"
                                                        data-saved-date="<?= htmlspecialchars($saved_date_display, ENT_QUOTES) ?>"
                                                        data-saved-time="<?= htmlspecialchars($saved_time_display, ENT_QUOTES) ?>">
                                                    Preview
                                                </button>

                                                <form method="POST" action="saved_ipcr.php" class="inline">
                                                    <input type="hidden" name="action" value="update">
                                                    <input type="hidden" name="period_id" value="<?= $period_id ?>">
                                                    <button type="submit" class="inline-flex items-center rounded bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">Update</button>
                                                </form>

                                                <button type="button"
                                                        class="js-delete-saved inline-flex items-center rounded bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700"
                                                        data-period-id="<?= $period_id ?>"
                                                        data-period-label="<?= htmlspecialchars($period_label, ENT_QUOTES) ?>"
                                                        data-saved-date="<?= htmlspecialchars($saved_date_display, ENT_QUOTES) ?>"
                                                        data-saved-time="<?= htmlspecialchars($saved_time_display, ENT_QUOTES) ?>">
                                                    Delete
                                                </button>

                                                <form method="POST" action="print_ipcr.php" target="_blank" class="inline">
                                                    <input type="hidden" name="print_source" value="saved">
                                                    <input type="hidden" name="print_period_id" value="<?= $period_id ?>">
                                                    <button type="submit" class="inline-flex items-center rounded border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Print</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <div id="preview-saved-modal"
                 class="fixed inset-0 z-[75] hidden items-center justify-center bg-slate-900/70 px-4"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="preview-saved-title">
                <div class="w-full max-w-6xl rounded-xl bg-white shadow-2xl">
                    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                        <div>
                            <h2 id="preview-saved-title" class="text-base font-semibold text-slate-900">Saved IPCR Preview</h2>
                            <p class="mt-1 text-xs text-slate-500">
                                <span id="preview-period-label">-</span>
                                <span class="mx-1">|</span>
                                <span id="preview-saved-date">-</span>
                                <span class="mx-1">|</span>
                                <span id="preview-saved-time">-</span>
                            </p>
                        </div>
                        <button type="button"
                                id="preview-saved-close"
                                class="rounded p-1 text-slate-500 hover:bg-slate-100 hover:text-slate-700"
                                aria-label="Close preview modal">
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>

                    <div class="max-h-[70vh] overflow-y-auto p-5">
                        <div class="overflow-x-auto border border-slate-200 rounded-lg">
                            <table class="min-w-full text-sm">
                                <thead class="bg-slate-100 text-slate-700">
                                    <tr>
                                        <th class="px-3 py-2 text-left border-b border-slate-200">Code</th>
                                        <th class="px-3 py-2 text-left border-b border-slate-200">Task</th>
                                        <th class="px-3 py-2 text-left border-b border-slate-200">Actual Accomplishment</th>
                                        <th class="px-3 py-2 text-center border-b border-slate-200">Q</th>
                                        <th class="px-3 py-2 text-center border-b border-slate-200">E</th>
                                        <th class="px-3 py-2 text-center border-b border-slate-200">T</th>
                                    </tr>
                                </thead>
                                <tbody id="preview-saved-body"></tbody>
                            </table>
                        </div>
                    </div>

                    <div class="flex items-center justify-end border-t border-slate-200 px-5 py-4">
                        <button type="button"
                                id="preview-saved-done"
                                class="inline-flex items-center rounded bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                            Close
                        </button>
                    </div>
                </div>
            </div>

            <form id="saved-delete-form" method="POST" action="saved_ipcr.php" class="hidden">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="period_id" id="saved-delete-period-id" value="">
            </form>

            <div id="delete-saved-modal"
                 class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-900/70 px-4"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="delete-saved-title">
                <div class="w-full max-w-md rounded-xl bg-white shadow-2xl">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <h2 id="delete-saved-title" class="text-base font-semibold text-slate-900">Delete Saved IPCR</h2>
                    </div>

                    <div class="px-5 py-4">
                        <p class="text-sm text-slate-700">Are you sure you want to delete this saved IPCR entry?</p>
                        <div class="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-3 text-xs text-slate-600">
                            <p><span class="font-semibold text-slate-700">Period:</span> <span id="delete-saved-period-label">-</span></p>
                            <p class="mt-1"><span class="font-semibold text-slate-700">Date:</span> <span id="delete-saved-date">-</span></p>
                            <p class="mt-1"><span class="font-semibold text-slate-700">Time:</span> <span id="delete-saved-time">-</span></p>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-slate-200 px-5 py-4">
                        <button type="button"
                                id="delete-saved-cancel"
                                class="inline-flex items-center rounded border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                            Cancel
                        </button>
                        <button type="button"
                                id="delete-saved-confirm"
                                class="inline-flex items-center rounded bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const previewData = <?= $previewDataJson ?: '{}' ?>;
    const previewModal = document.getElementById('preview-saved-modal');
    const previewBody = document.getElementById('preview-saved-body');
    const previewCloseBtn = document.getElementById('preview-saved-close');
    const previewDoneBtn = document.getElementById('preview-saved-done');
    const previewPeriodLabel = document.getElementById('preview-period-label');
    const previewSavedDate = document.getElementById('preview-saved-date');
    const previewSavedTime = document.getElementById('preview-saved-time');

    const deleteModal = document.getElementById('delete-saved-modal');
    const deleteForm = document.getElementById('saved-delete-form');
    const deletePeriodIdInput = document.getElementById('saved-delete-period-id');
    const deletePeriodLabel = document.getElementById('delete-saved-period-label');
    const deleteSavedDate = document.getElementById('delete-saved-date');
    const deleteSavedTime = document.getElementById('delete-saved-time');
    const deleteCancelBtn = document.getElementById('delete-saved-cancel');
    const deleteConfirmBtn = document.getElementById('delete-saved-confirm');
    let activeDeletePeriodId = '';

    function escapeHtml(value) {
        return String(value || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function closePreviewModal() {
        if (!previewModal) return;
        previewModal.classList.add('hidden');
        previewModal.classList.remove('flex');
        if (previewBody) {
            previewBody.innerHTML = '';
        }
    }

    function openPreviewModal(periodId, periodLabelText, savedDateText, savedTimeText) {
        if (!previewModal || !previewBody) return;

        if (previewPeriodLabel) previewPeriodLabel.textContent = periodLabelText || '-';
        if (previewSavedDate) previewSavedDate.textContent = savedDateText || '-';
        if (previewSavedTime) previewSavedTime.textContent = savedTimeText || '-';

        const rows = previewData[String(periodId)] || [];
        if (!rows.length) {
            previewBody.innerHTML = '<tr><td colspan="6" class="px-3 py-4 text-center text-slate-500">No saved task details found.</td></tr>';
        } else {
            previewBody.innerHTML = rows.map(function(item) {
                const accomplishment = item.actual_accomplishment && item.actual_accomplishment.trim() !== ''
                    ? item.actual_accomplishment
                    : '<span class="text-slate-400 italic">No accomplishment</span>';

                return '<tr>' +
                    '<td class="px-3 py-2 border-b border-slate-100 text-slate-700 font-medium">' + escapeHtml(item.task_code) + '</td>' +
                    '<td class="px-3 py-2 border-b border-slate-100 text-slate-700">' + escapeHtml(item.task_title) + '</td>' +
                    '<td class="px-3 py-2 border-b border-slate-100 text-slate-700">' + accomplishment + '</td>' +
                    '<td class="px-3 py-2 border-b border-slate-100 text-center text-slate-700">' + (item.q_rating || '') + '</td>' +
                    '<td class="px-3 py-2 border-b border-slate-100 text-center text-slate-700">' + (item.e_rating || '') + '</td>' +
                    '<td class="px-3 py-2 border-b border-slate-100 text-center text-slate-700">' + (item.t_rating || '') + '</td>' +
                '</tr>';
            }).join('');
        }

        previewModal.classList.remove('hidden');
        previewModal.classList.add('flex');
    }

    document.querySelectorAll('.js-preview-saved').forEach(function(button) {
        button.addEventListener('click', function() {
            const periodId = this.dataset.periodId || '';
            const periodLabelText = this.dataset.periodLabel || '';
            const savedDateText = this.dataset.savedDate || '';
            const savedTimeText = this.dataset.savedTime || '';
            if (!periodId) return;
            openPreviewModal(periodId, periodLabelText, savedDateText, savedTimeText);
        });
    });

    if (previewCloseBtn) {
        previewCloseBtn.addEventListener('click', closePreviewModal);
    }

    if (previewDoneBtn) {
        previewDoneBtn.addEventListener('click', closePreviewModal);
    }

    if (previewModal) {
        previewModal.addEventListener('click', function(event) {
            if (event.target !== previewModal) return;
            closePreviewModal();
        });
    }

    function closeDeleteModal() {
        if (!deleteModal) return;
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
        activeDeletePeriodId = '';
    }

    function openDeleteModal(periodId, periodLabelText, savedDateText, savedTimeText) {
        if (!deleteModal) return;
        activeDeletePeriodId = periodId;

        if (deletePeriodLabel) deletePeriodLabel.textContent = periodLabelText || '-';
        if (deleteSavedDate) deleteSavedDate.textContent = savedDateText || '-';
        if (deleteSavedTime) deleteSavedTime.textContent = savedTimeText || '-';

        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
    }

    document.querySelectorAll('.js-delete-saved').forEach(function(button) {
        button.addEventListener('click', function() {
            const periodId = this.dataset.periodId || '';
            const periodLabelText = this.dataset.periodLabel || '';
            const savedDateText = this.dataset.savedDate || '';
            const savedTimeText = this.dataset.savedTime || '';
            if (!periodId) return;
            openDeleteModal(periodId, periodLabelText, savedDateText, savedTimeText);
        });
    });

    if (deleteCancelBtn) {
        deleteCancelBtn.addEventListener('click', closeDeleteModal);
    }

    if (deleteModal) {
        deleteModal.addEventListener('click', function(event) {
            if (event.target !== deleteModal) return;
            closeDeleteModal();
        });
    }

    document.addEventListener('keydown', function(event) {
        if (event.key !== 'Escape') return;

        if (previewModal && !previewModal.classList.contains('hidden')) {
            closePreviewModal();
            return;
        }

        if (!deleteModal || deleteModal.classList.contains('hidden')) return;
        closeDeleteModal();
    });

    if (deleteConfirmBtn) {
        deleteConfirmBtn.addEventListener('click', function() {
            if (!deleteForm || !deletePeriodIdInput || !activeDeletePeriodId) return;
            deletePeriodIdInput.value = activeDeletePeriodId;
            deleteForm.submit();
        });
    }
});
</script>

</body>
</html>
