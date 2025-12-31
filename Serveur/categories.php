<?php

/**
 * @author Ubert Guertin
 * Categories Controller file
 */

require_once 'utils/PdoWrapper.php';
require_once 'utils/errors.php';
require_once 'utils/JsonResponse.php';
require_once 'utils/constants.php';
require_once 'utils/cors.php';

require_once 'repositories/CategoriesRepository.php';


try {
    $pdow = new PdoWrapper(DATABASE);
    $categoryRepository = new CategoriesRepository($pdow);
} catch (\Throwable) {
    JsonResponse::error(INTERNAL_SERVER_ERROR);
}

try {
    switch ($_SERVER["REQUEST_METHOD"]) {
        case "GET":
            $data = handleGet($categoryRepository);
            JsonResponse::send(Status::OK, $data);
            break;
        default:
            JsonResponse::error(METHOD_NOT_ALLOWED);
    }
} catch (\Throwable) {
    JsonResponse::error(INTERNAL_SERVER_ERROR);
}

function handleGet(CategoriesRepository $repository): array {
    return $repository->getAll();
}
