<?php

/**
 * @author Ubert Guertin
 */

require_once 'repositories/ProjectsRepository.php';
require_once 'repositories/CollaboratorsRepository.php';
require_once 'repositories/ProjectsCollaboratorsRepository.php';

require_once 'transformers/ProjectsTransformer.php';


/**
 * Service responsible for managing Project lifecycle and collaborator associations.
 * Handles the creation of projects and the binding of collaborators, ensuring data integrity via repositories.
 */
class ProjectsService {
    public function __construct(
        private ProjectsRepository $projectsRepository,
        private CollaboratorsRepository $collaboratorsRepository,
        private ProjectsCollaboratorsRepository $projectsCollaboratorsRepository
    ) { }


    public function assignCollaborator(int $projectId, int $collaboratorId): array {
        // Convert NotFoundException by RuntimeException (404 -> 400);
        try {
            $this->projectsRepository->getById($projectId);
            $this->collaboratorsRepository->getById($collaboratorId);
        } catch (\NotFoundException) {
            throw new \RuntimeException();
        }

        $this->projectsCollaboratorsRepository->create($projectId, $collaboratorId);

        $updatedProject = $this->projectsRepository->getById($projectId);

        return $updatedProject;
    }


    public function create(string $name, string $description, int $collaboratorId): array {
        // Convert NotFoundException by RuntimeException (404 -> 400);
        try {
            $collaborator = $this->collaboratorsRepository->getById($collaboratorId);
        } catch (\NotFoundException) {
            throw new \RuntimeException();
        }

        $newProjectId = $this->projectsRepository->create($name, $description);

        $newProject = $this->projectsRepository->getById($newProjectId);

        $newProject = ProjectsTransformer::attachCollaborator($newProject, $collaborator);

        $this->projectsCollaboratorsRepository->create(
            $newProject['id'],
            $collaboratorId
        );

        return $newProject;
    }
}
