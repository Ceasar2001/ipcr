<?php

function captureInputs($q, $e, $t, $current_db = 'ipcr') {
    $raw = [
        'Q' => is_null($q) ? null : trim($q),
        'E' => is_null($e) ? null : trim($e),
        'T' => is_null($t) ? null : trim($t),
        'captured_at' => date('c'),
        'system' => $current_db 
    ];

    return $raw;
}
?>