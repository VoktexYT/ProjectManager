<?php

/**
 * @author Ubert Guertin
 */

require_once 'utils/PdoWrapper.php';


/**
 * Repository class responsible for retrieving State (status) data from the database.
 * Provides read-only access to the 'states' table used for defining task progress.
 */
class StatesRepository {
    public function __construct(private PdoWrapper $pdow) { }


    public function getAll(): array {
        $sql = <<<SQL
            SELECT `id`, `name`
            FROM `states`
        SQL;

        $stmt = $this->pdow->safeExecute($sql);

        return $stmt->fetchAll();
    }


    public function getById(int $id): array {
        $sql = <<<SQL
            SELECT `id`, `name`
            FROM `states`
            WHERE `id` = ?
        SQL;

        $stmt = $this->pdow->safeExecute($sql, [ $id ]);

        if ($stmt->rowCount() === 0) {
            throw new NotFoundException();
        }

        return $stmt->fetch();
    }
}
