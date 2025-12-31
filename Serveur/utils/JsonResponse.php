<?php

/**
 * @author Ubert Guertin
 */

require_once 'errors.php';


class JsonResponse {
    public static function send(Status $status, mixed $data): void {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($status->value);
        echo json_encode($data);
        die();
    }

    public static function error(CustomError $err) {
        self::send($err->status, $err->getFormat());
    }
}
