<?php
// test_submit_progress.php
require_once dirname(__DIR__) . '/config.php';

$url = "http://14.139.187.229:8081/oct/spic_730/autism/api/submit_daily_progress.php";
$data = ['parent_email' => 'test@gmail.com', 'score' => 75, 'date' => date('Y-m-d')];

$options = [
    'http' => [
        'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
        'method'  => 'POST',
        'content' => http_build_query($data),
    ],
];
$context  = stream_context_create($options);
$result = file_get_contents($url, false, $context);

echo "Response from server:\n" . $result;
?>
