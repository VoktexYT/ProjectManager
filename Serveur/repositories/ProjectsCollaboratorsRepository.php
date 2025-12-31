<?php

/**
 * @author Ubert Guertin
 */

require_once 'utils/PdoWrapper.php';


/**
 * Repository responsible for managing the many-to-many relationship between Projects and Collaborators.
 * Handles operations on the 'project_collaborators' pivot table, such as binding and validation.
 */
class ProjectsCollaboratorsRepository {
    public function __construct(private PdoWrapper $pdow) { }


    public function create(int $projectId, int $collaboratorId): void {
        $sql = <<<SQL
            INSERT INTO `project_collaborators` (`projectId`, `collaboratorId`)
            VALUES (?, ?)
        SQL;

        $stmt = $this->pdow->safeExecute($sql, [$projectId, $collaboratorId]);
    }


    public function isExist(int $projectId, int $collaboratorId): bool {
        $sql = <<<SQL
            SELECT 1
            FROM `project_collaborators`
            WHERE `projectId` = ? AND `collaboratorId` = ?
            LIMIT 1
        SQL;

        $stmt = $this->pdow->safeExecute($sql, [$projectId, $collaboratorId]);

        return $stmt->rowCount() !== 0;
    }
}
