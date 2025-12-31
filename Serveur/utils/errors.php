<?php

/**
 * @author Ubert Guertin
 */

require_once 'constants.php';


/**
 * Custom wrapper for HTTP error responses.
 * Designed to encapsulate status codes and messages, improving readability
 * and ensuring consistent error formatting compared to using raw arrays.
 */
class CustomError {
    public function __construct(
        public Status $status,
        public string $message
    ) { }

     /**
    * @return array{status: Status, msg: string}
    */
    public function getFormat(): array {
        return [
            "status" => $this->status,
            "msg" => $this->message
        ];
    }
}

define(
    "BAD_REQUEST",
    new CustomError(Status::BadRequest, "bad request")
);

define(
    "INTERNAL_SERVER_ERROR",
    new CustomError(Status::InternalServerError, "internal server error")
);

define(
    "METHOD_NOT_ALLOWED",
    new CustomError(Status::MethodNotAllowed, "method not allowed")
);

define(
    "NOT_FOUND",
    new CustomError(Status::NotFound, "not found")
);


/**
 * Custom exception representing a "Resource Not Found" scenario.
 * introduced to bridge the gap in standard PHP SPL exceptions, which lack
 * a specific type for handling HTTP 404 "Not Found" cases explicitly.
 */
class NotFoundException extends \RuntimeException {
    public function __construct(string $message = "") {
        parent::__construct($message, 404, null);
    }
}
