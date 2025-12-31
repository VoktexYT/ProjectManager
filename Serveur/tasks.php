<?php

/**
 * @author Ubert Guertin
 * Tasks Controller file
 */

require_once 'utils/PdoWrapper.php';
require_once 'utils/errors.php';
require_once 'utils/JsonResponse.php';
require_once 'utils/JsonRequest.php';
require_once 'utils/cors.php';

require_once 'repositories/TasksRepository.php';
require_once 'repositories/ProjectsRepository.php';
require_once 'repositories/CategoriesRepository.php';
require_once 'repositories/CollaboratorsRepository.php';
require_once 'repositories/ProjectsCollaboratorsRepository.php';
require_once 'repositories/StatesRepository.php';

require_once 'services/TasksService.php';

require_once 'utils/Validator.php';


try {
    $pdow = new PdoWrapper(DATABASE);

    $tasksRepository  = new TasksRepository($pdow);
    $projectsRepository  = new ProjectsRepository($pdow);
    $categoriesRepository = new CategoriesRepository($pdow);
    $collaboratorsRepository = new CollaboratorsRepository($pdow);
    $projectsCollaboratorsRepository = new ProjectsCollaboratorsRepository($pdow);
    $statesRepository = new StatesRepository($pdow);

    $taskService = new TasksService(
        $projectsRepository,
        $categoriesRepository,
        $collaboratorsRepository,
        $projectsCollaboratorsRepository,
        $statesRepository,
        $tasksRepository
    );
} catch (\Throwable) {
    JsonResponse::error(INTERNAL_SERVER_ERROR);
}

try {
    switch ($_SERVER["REQUEST_METHOD"]) {
        case "GET":
            $data = handleGet($tasksRepository);
            JsonResponse::send(Status::OK, $data);
            break;
        case "POST":
            $data = handlePost($taskService);
            JsonResponse::send(Status::Created, $data);
            break;
        case "PATCH":
            $data = handlePatch($taskService);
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

function handleGet(TasksRepository $repository): array {
    return isset($_GET['project'])
        ? $repository->getByProjectId((int)$_GET['project'])
        : $repository->getAll();
}

function handlePost(TasksService $service) {
    $data = JsonRequest::getBody();

    Validator::require($data, [
        'title',
        'description',
        'projectId',
        'categoryId',
        'effort',
        'collaboratorId',
    ]);

    return $service->create($data);
}

function handlePatch(TasksService $service) {
    $data = JsonRequest::getBody();

    Validator::require($data, ['id', 'stateId']);

    return $service->update($data);
}
