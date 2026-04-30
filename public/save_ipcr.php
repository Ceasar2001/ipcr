<?php
require '../config/database.php';
require '../includes/session.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user_id = $_SESSION['user_id'];
    $period_id = $_SESSION['period_id'];

    $narratives = $_POST['narrative'] ?? [];
    $qs = $_POST['q'] ?? [];
    $es = $_POST['e'] ?? [];
    $ts = $_POST['t'] ?? [];

    // Save to ipcr_system
    $conn->select_db('ipcr_system');
    $stmt_ipcr = $conn->prepare("
        INSERT INTO task_accomplishments 
        (user_id, task_id, period_id, actual_accomplishment, q_rating, e_rating, t_rating) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
        actual_accomplishment = VALUES(actual_accomplishment),
        q_rating = VALUES(q_rating),
        e_rating = VALUES(e_rating),
        t_rating = VALUES(t_rating)
    ");

    foreach ($narratives as $task_id => $narrative) {
        $q = $qs[$task_id] ?? null;
        $e = $es[$task_id] ?? null;
        $t = $ts[$task_id] ?? null;

        if (empty($narrative) && $q === null && $e === null && $t === null) continue;

        $stmt_ipcr->bind_param("iiisiii", $user_id, $task_id, $period_id, $narrative, $q, $e, $t);
        $stmt_ipcr->execute();
    }
    $stmt_ipcr->close();

    // Save to ditso
    $conn->select_db('ditso');
    $stmt_ditso = $conn->prepare("
        INSERT INTO task_accomplishments 
        (user_id, task_id, period_id, actual_accomplishment, q_rating, e_rating, t_rating) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
        actual_accomplishment = VALUES(actual_accomplishment),
        q_rating = VALUES(q_rating),
        e_rating = VALUES(e_rating),
        t_rating = VALUES(t_rating)
    ");

    foreach ($narratives as $task_id => $narrative) {
        $q = $qs[$task_id] ?? null;
        $e = $es[$task_id] ?? null;
        $t = $ts[$task_id] ?? null;

        if (empty($narrative) && $q === null && $e === null && $t === null) continue;

        $stmt_ditso->bind_param("iiisiii", $user_id, $task_id, $period_id, $narrative, $q, $e, $t);
        $stmt_ditso->execute();
    }
    $stmt_ditso->close();

    header("Location: ipcr.php?saved=1");
    exit();
}
?>