<?php

/*
 * @author Ubert Guertin
 */

require_once 'utils/PdoWrapper.php';


/**
 * Repository class responsible for managing Collaborator persistence.
 * Handles CRUD operations and relationships for the 'collaborators' table.
 */
class CollaboratorsRepository {
    public function __construct(private PdoWrapper $pdow) { }


    public function getAll(): array {
        $sql = <<<SQL
            SELECT `id`, `firstName`, `lastName`, `email`
            FROM `collaborators`
            ORDER BY firstName ASC
        SQL;

        $stmt = $this->pdow->safeExecute($sql);

        return $stmt->fetchAll();
    }


    public function getByProjectId(int $id): array {
        // JOEL> -1: Manque id
        $sql = <<<SQL
            SELECT c.firstName, c.lastName, c.email
            FROM `collaborators` c
            INNER JOIN `project_collaborators` pc ON c.id = pc.collaboratorId
            WHERE pc.projectId = ?
            ORDER BY c.firstName ASC
        SQL;

        $stmt = $this->pdow->safeExecute($sql, [ $id ]);

        if ($stmt->rowCount() === 0) {
            throw new NotFoundException();
        }

        return $stmt->fetchAll();
    }


    public function getById(int $id): array {
        $sql = <<<SQL
            SELECT `id`, `firstName`, `lastName`, `email`
            FROM `collaborators`
            WHERE `id` = ?
            ORDER BY firstName ASC
        SQL;

        $stmt = $this->pdow->safeExecute($sql, [ $id ]);

        if ($stmt->rowCount() === 0) {
            throw new NotFoundException();
        }

        return $stmt->fetch();
    }

    public function create(string $firstName, string $lastName, string $email): int {
        $sql = <<<SQL
            INSERT INTO `collaborators` (`firstName`, `lastName`, `email`)
            VALUES (?, ?, ?)
        SQL;

        $stmt = $this->pdow->safeExecute($sql, [ $firstName, $lastName, $email ]);

        return $this->pdow->getPdo()->lastInsertId();
    }
}
