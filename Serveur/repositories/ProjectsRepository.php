<?php

/*
 * @author Ubert Guertin
 */

require_once 'utils/PdoWrapper.php';
require_once 'transformers/ProjectsTransformer.php';


/**
 * Repository responsible for managing Project persistence and data retrieval.
 * Handles complex queries involving joins with collaborators and delegates
 * JSON decoding to the ProjectTransformer.
 */
class ProjectsRepository {
    public function __construct(private PdoWrapper $pdow) { }


    public function getAll(): array {
        $stmt = $this->pdow->safeExecute(
            $this->getBaseQuery()
        );

        $data = ProjectsTransformer::normalizeCollection(
            $stmt->fetchAll()
        );

        return $data;
    }


    public function getByName(string $name): array {
        $stmt = $this->pdow->safeExecute(
            $this->getBaseQuery("WHERE p.name LIKE ?"),
            [ "%$name%" ]
        );

        if ($stmt->rowCount() === 0) {
            return [];
        }

        $data = ProjectsTransformer::normalizeCollection(
            $stmt->fetchAll()
        );

        return $data;
    }


    public function getById(int $id): array {
        $stmt = $this->pdow->safeExecute(
            $this->getBaseQuery("WHERE p.id = ?"),
            [ $id ]
        );

        if ($stmt->rowCount() === 0) {
            throw new NotFoundException();
        }

        $data = ProjectsTransformer::normalize(
            $stmt->fetch()
        );

        return $data;
    }


    public function create(string $name, string $desc): int {
        $sql = <<<SQL
            INSERT INTO `projects` (`name`, `description`)
            VALUES (?, ?)
        SQL;

        $stmt = $this->pdow->safeExecute($sql, [$name, $desc]);

        return $this->pdow->getPdo()->lastInsertId();
    }


    public function update(int $id, string $name, string $description): int {
        $sql = <<<SQL
            UPDATE `projects`
            SET `name` = ?, `description` = ?
            WHERE `id` = ?
        SQL;

        $this->pdow->safeExecute($sql, [ $name, $description, $id ]);

        return $id;
    }


    private function getBaseQuery(string $whereClause = ""): string {
        return <<<SQL
            SELECT p.id, p.name, p.description,

                JSON_ARRAYAGG(
                    CONCAT(c.firstName, ' ', c.lastName)
                    ORDER BY c.firstName ASC
                ) AS collaborators

            FROM `projects` p

            LEFT JOIN `project_collaborators` pc ON pc.projectId = p.id
            LEFT JOIN `collaborators` c ON c.id = pc.collaboratorId

            $whereClause

            GROUP BY p.id, p.name, p.description
            ORDER BY p.name ASC;
        SQL;
    }
}
