<?php

/*
 * @author Ubert Guertin
 */

require_once 'utils/PdoWrapper.php';


/**
 * Repository class responsible for managing Task persistence and data retrieval.
 * Handles CRUD operations on the 'tasks' table, including filtering by project and state updates.
 */
class TasksRepository {
    public function __construct(private PdoWrapper $pdow) { }


    public function getAll(): array {
        $sql = <<<SQL
            SELECT `id`, `projectId`, `title`, `description`, `categoryId`, `effort`, `collaboratorId`, `stateId`
            FROM `tasks`
        SQL;

        $stmt = $this->pdow->safeExecute($sql);

        return $stmt->fetchAll();
    }


    public function getById(int $id): array {
        $sql = <<<SQL
            SELECT `id`, `projectId`, `title`, `description`, `categoryId`, `effort`, `collaboratorId`, `stateId`
            FROM `tasks`
            WHERE `id` = ?
        SQL;

        $stmt = $this->pdow->safeExecute($sql, [ $id ]);

        if ($stmt->rowCount() === 0) {
            throw new NotFoundException();
        }

        return $stmt->fetch();
    }


    public function getByProjectId(int $projectId): array {
        $sql = <<<SQL
            SELECT t.id, t.projectId, t.title, t.description, t.categoryId, t.effort, t.collaboratorId, t.stateId
            FROM `tasks` t
            INNER JOIN `projects` p ON p.id = t.projectId
            WHERE p.id = ?  
        SQL;

        $stmt = $this->pdow->safeExecute($sql, [ $projectId ]);

        return $stmt->fetchAll();
    }


    public function create(
        int $projectId,
        string $title,
        string $description,
        int $categoryId,
        int $effort,
        int $collaboratorId
    ): int {
        $sql = <<<SQL
            INSERT INTO `tasks` (`projectId`, `title`, `description`, `categoryId`, `effort`, `collaboratorId`) 
            VALUES (?, ?, ?, ?, ?, ?)
        SQL;

        $stmt = $this->pdow->safeExecute($sql, [
            $projectId,
            $title,
            $description,
            $categoryId,
            $effort,
            $collaboratorId
        ]);

        return $this->pdow->getPdo()->lastInsertId();
    }


    public function updateState(int $stateId, int $id): int {
        $sql = <<<SQL
            UPDATE `tasks`
            SET `stateId` = ?
            WHERE `id` = ?
        SQL;

        $stmt = $this->pdow->safeExecute($sql, [ $stateId, $id ]);

        return $id;
    }
}
