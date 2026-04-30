<?php
require '../config/database.php';
require '../includes/session.php';

$user_id   = $_SESSION['user_id'];
$period_id = $_SESSION['period_id'];

/*
|--------------------------------------------------------------------------
| 1. Get User From ipcr_system (Master DB)
|--------------------------------------------------------------------------
*/
$conn->select_db('ipcr_system');

$u = $conn->prepare("SELECT full_name, position, division FROM users WHERE id=?");
$u->bind_param("i", $user_id);
$u->execute();
$user = $u->get_result()->fetch_assoc();

/*
|--------------------------------------------------------------------------
| 2. Detect Database (DITSO or IPCR)
|--------------------------------------------------------------------------
*/
$ditso_users = ['JAN MARK S. GUIBONE'];

$task_db = in_array(strtoupper($user['full_name']), $ditso_users)
    ? 'ditso'
    : 'ipcr_system';

/*
|--------------------------------------------------------------------------
| 3. Load Tasks
|--------------------------------------------------------------------------
*/
$conn->select_db($task_db);

if ($task_db === 'ditso') {

    $sql = "
        SELECT 
            mfo.mfo_id AS task_id,
            mfo.title AS task_title,
            GROUP_CONCAT(
                CONCAT(
                    si.code, ': ', 
                    si.description, 
                    ' (Due: ', si.due_date_timeline, ')'
                ) SEPARATOR '<br>'
            ) AS success_indicator,
            mfo.related_docs
        FROM major_final_outputs mfo
        LEFT JOIN success_indicators si 
            ON si.mfo_id = mfo.mfo_id
        GROUP BY mfo.mfo_id
        ORDER BY mfo.mfo_id
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $tasks = $stmt->get_result();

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
    $stmt->execute();
    $tasks = $stmt->get_result();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tasks Dashboard</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
</style>
</head>

<body class="flex h-screen overflow-hidden">

<?php $current = basename($_SERVER['PHP_SELF']); ?>

<?php include '../includes/sidebar.php'; ?>

<!-- MAIN CONTENT -->
<div class="flex-1 flex flex-col h-screen overflow-hidden">

    <!-- HEADER -->
    <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6">
        <h1 class="text-xl font-bold text-slate-800">
            Task Overview
        </h1>

        <div class="text-right">
            <p class="text-sm font-semibold text-slate-700">
                <?= htmlspecialchars($user['full_name']) ?>
            </p>
            <p class="text-xs text-slate-500">
                <?= htmlspecialchars($user['position']) ?>
            </p>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="flex-1 overflow-y-auto bg-slate-50 p-6">
        <div class="max-w-6xl mx-auto space-y-6">

            <?php if ($tasks->num_rows === 0): ?>
                <div class="bg-white rounded-xl shadow-sm p-6 text-center text-slate-500">
                    No tasks assigned.
                </div>
            <?php endif; ?>

            <?php while ($t = $tasks->fetch_assoc()): ?>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-md transition">

                <div class="p-6">

                    <!-- TASK HEADER -->
                    <div class="flex items-center justify-between mb-4">

                        <div class="flex items-center space-x-3">

                            <?php if ($task_db !== 'ditso'): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-200 text-slate-700">
                                    <?= htmlspecialchars($t['task_code']) ?>
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-700">
                                    DITSO
                                </span>
                            <?php endif; ?>

                            <h2 class="text-lg font-semibold text-slate-800">
                                <?= htmlspecialchars($t['task_title']) ?>
                            </h2>
                        </div>

                    </div>

                    <!-- SUCCESS INDICATOR -->
                    <div class="text-sm text-slate-600 leading-relaxed border-t pt-4">
                        <span class="font-semibold text-slate-700 block mb-2">
                            Success Indicator:
                        </span>
                        <?= $t['success_indicator'] ?>
                    </div>

                    <!-- RELATED DOCS -->
                    <?php if (!empty($t['related_docs'])): ?>
                        <div class="mt-4 text-xs text-slate-500 italic border-t pt-3">
                            <span class="font-semibold text-slate-600 block mb-1">
                                Related Documents:
                            </span>
                            <?= htmlspecialchars($t['related_docs']) ?>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

            <?php endwhile; ?>

        </div>
    </main>

</div>

</body>
</html>