<?php

/**
 * @author Ubert Guertin
 */

require_once 'repositories/ProjectsRepository.php';
require_once 'repositories/CategoriesRepository.php';
require_once 'repositories/CollaboratorsRepository.php';
require_once 'repositories/ProjectsCollaboratorsRepository.php';
require_once 'repositories/TasksRepository.php';
require_once 'repositories/StatesRepository.php';


/**
 * Service responsible for managing Task Logic.
 * * Handles data validation, creation, and state updates for tasks,
 * acting as the bridge between the controller layer and data repositories.
 */
class TasksService {
    public function __construct(
        private ProjectsRepository $pRepository,
        private CategoriesRepository $catRepository,
        private CollaboratorsRepository $colRepository,
        private ProjectsCollaboratorsRepository $pcRepository,
        private StatesRepository $sRepository,
        private TasksRepository $tRepository,
    ) { }


    public function update(array $data): array { 

        // Convert NotFoundException by RuntimeException (404 -> 400)
        try {
            $this->tRepository->getById($data['id']);
            $this->sRepository->getById($data['stateId']);
        } catch (\NotFoundException) {
            throw new \RuntimeException();
        }

        $id = $this->tRepository->updateState($data['stateId'], $data['id']);

        $updatedTask = $this->tRepository->getById($id);

        return $updatedTask;
    }


    public function create(array $data): array {

        // Convert NotFoundException by RuntimeException (404 -> 400)
        try {
            $this->pRepository->getById($data['projectId']);
            $this->catRepository->getById($data['categoryId']);
            $this->colRepository->getById($data['collaboratorId']);

            if (!$this->pcRepository->isExist($data['projectId'], $data['collaboratorId'])) {
                throw new NotFoundException();
            }
        } catch (\Throwable) {
            throw new \RuntimeException();
        }

        $id = $this->tRepository->create(
            $data['projectId'],
            $data['title'],
            $data['description'],
            $data['categoryId'],
            $data['effort'],
            $data['collaboratorId']
        );

        $newTask = $this->tRepository->getById($id);

        return $newTask;
    }
}
