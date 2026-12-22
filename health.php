<?php
// Health check load balancer: tanpa login, tanpa session, tanpa database.
http_response_code(200);
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');
echo 'OK';
