<?php
header("Content-Type: application/json");
echo json_encode(["status" => "success", "message" => "Server is reachable and PHP is working"]);
?>
