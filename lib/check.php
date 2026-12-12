<?php
session_start();

if (!isset($_SESSION['userId'])) {

    if (
        isset($_SERVER['HTTP_ACCEPT']) &&
        str_contains($_SERVER['HTTP_ACCEPT'], 'application/json')
    ) {
        http_response_code(401);
        echo json_encode(["erro" => "Não autenticado"]);
        exit;
    }

    header("Location: ../index.html");
    exit;
}
