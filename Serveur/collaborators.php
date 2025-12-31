<?php

/**
 * @author Ubert Guertin
 * Collaborators controller file
 */

require_once 'utils/PdoWrapper.php';
require_once 'utils/errors.php';

require_once 'utils/JsonResponse.php';
require_once 'utils/JsonRequest.php';

require_once 'utils/constants.php';
require_once 'utils/cors.php';

require_once 'repositories/CollaboratorsRepository.php';
require_once 'utils/Validator.php';


try {
    $pdow = new PdoWrapper(DATABASE);
    $collaboratorsRepository = new CollaboratorsRepository($pdow);
} catch (PDOException) {
    JsonResponse::error(INTERNAL_SERVER_ERROR);
}

try {
    switch ($_SERVER["REQUEST_METHOD"]) {
        case "GET":
            $data = handleGet($collaboratorsRepository);
            JsonResponse::send(Status::OK, $data);
            break;
        case "POST":
            $data = handlePost($collaboratorsRepository);
            JsonResponse::send(Status::Created, $data);
            break;
        default:
            JsonResponse::error(METHOD_NOT_ALLOWED);
    }
} catch (NotFoundException) {
    JsonResponse::error(NOT_FOUND);
} catch (\InvalidArgumentException | \RuntimeException) {
    JsonResponse::error(BAD_REQUEST);
} catch (\Throwable) {
    JsonResponse::error(INTERNAL_SERVER_ERROR);
}

function handleGet(CollaboratorsRepository $repository): array {
    return isset($_GET["project"])
        ? $repository->getByProjectId((int)$_GET["project"])
        : $repository->getAll();
}

function handlePost(CollaboratorsRepository $repository): array {
    $data = JsonRequest::getBody();

    Validator::require($data, ['firstName', "lastName"]);
    Validator::emailFormat($data['email']);

    $collaboratorId = $repository->create(
        $data['firstName'],
        $data['lastName'],
        $data['email']
    );

    return $repository->getById($collaboratorId);
}
