<?php
header('Content-Type: application/json');
echo json_encode([
    'service' => 'ROYSTHEA77 Callbacks',
    'status'  => 'ready',
    'time'    => date('c')
]);
