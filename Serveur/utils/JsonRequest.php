<?php

/**
 * @author Ubert Guertin
 */

require_once 'errors.php';


class JsonRequest {
    public static function getBody(): array {
        $body = file_get_contents('php://input');

        if (empty($body)) {
            throw new \RuntimeException();
        }

        $data = json_decode($body, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException();
        }

        return $data;
    }
}
