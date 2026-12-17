<?php
function logWebhook($source, $rawPayload) {
    $line = '[' . date('Y-m-d H:i:s') . '] [' . strtoupper($source) . '] ' . $rawPayload . PHP_EOL;
    @file_put_contents(__DIR__ . '/webhook.log', $line, FILE_APPEND);
}
