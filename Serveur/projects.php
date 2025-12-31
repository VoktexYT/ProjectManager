<?php

/**
 * @author Ubert Guertin
 * Projects controller file
 */

require_once 'utils/PdoWrapper.php';
require_once 'utils/errors.php';
require_once 'utils/JsonResponse.php';
require_once 'utils/JsonRequest.php';
require_once 'utils/constants.php';
require_once 'utils/cors.php';

require_once 'repositories/ProjectsRepository.php';
require_once 'repositories/ProjectsCollaboratorsRepository.php';
require_once 'repositories/CollaboratorsRepository.php';

require_once 'services/ProjectsService.php';
require_once './utils/Validator.php';


try {
    $pdow = new PdoWrapper(DATABASE);
    $projectsRepository = new ProjectsRepository($pdow);
    $collaboratorsRepository = new CollaboratorsRepository($pdow);
    $projectsCollaboratorsRepository = new ProjectsCollaboratorsRepository($pdow);

    $service = new ProjectsService(
        $projectsRepository,
        $collaboratorsRepository,
        $projectsCollaboratorsRepository
    );
} catch (\PDOException) {
    JsonResponse::error(INTERNAL_SERVER_ERROR);
}

try {
    switch ($_SERVER["REQUEST_METHOD"]) {
        case "GET":
            $data = handleGet($projectsRepository);
            JsonResponse::send(Status::OK, $data);
            break;
        case "POST":
            $data = handlePost($service);
            JsonResponse::send(Status::Created, $data);
            break;
        case "PATCH":
            $data = handlePatch($service);
            JsonResponse::send(Status::OK, $data);
            break;
        default:
            JsonResponse::error(METHOD_NOT_ALLOWED);
    }
} catch (NotFoundException) {
    JsonResponse::error(NOT_FOUND);
} catch (\InvalidArgumentException | \PDOException | \RuntimeException) {
    JsonResponse::error(BAD_REQUEST);
} catch (\Throwable) {
    JsonResponse::error(INTERNAL_SERVER_ERROR);
}

function handleGet(ProjectsRepository $repository): array {
    if (isset($_GET["id"])) {
        return $repository->getById((int)$_GET["id"]);
    }

    if (isset($_GET["name"])) {
        return $repository->getByName($_GET["name"]);
    }

    return  $repository->getAll();
}

function handlePost(ProjectsService $service): array {
    $data = JsonRequest::getBody();

    Validator::require($data, ['name', 'description', 'collaboratorId']);

    return $service->create(
        $data['name'],
        $data['description'],
        $data['collaboratorId']
    );
}

function handlePatch(ProjectsService $service): array {
    $data = JsonRequest::getBody();

    Validator::require($data, ['id', 'collaboratorId']);

    return $service->assignCollaborator(
        $data['id'],
        $data['collaboratorId']
    );
}
