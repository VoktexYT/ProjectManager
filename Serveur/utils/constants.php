<?php

/**
 * @author Ubert Guertin
 */

define("DATABASE", "proj_mgt");

enum Status: int {
    case OK = 200;
    case Created = 201;
    case BadRequest = 400;
    case NotFound = 404;
    case MethodNotAllowed = 405;
    case InternalServerError = 500;
}
