<?php

require_once __DIR__ . "/cors.php";
require_once __DIR__ . "/methods.php";

CORS();
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$url = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$method = $_SERVER["REQUEST_METHOD"];

switch ($method) {
    case "GET":
        $input = $_GET;
        switch ($url) {
            case "/team":
                Team::$method($input);
                break;

            case "/player":
                Player::$method($input);
                break;
        }

    case "POST":
        $input = json_decode(file_get_contents("php://input", true));

    default:
        Response::send(["error" => "Bad Request"], 400);
}