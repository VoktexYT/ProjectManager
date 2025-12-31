<?php

/*
 * @author Ubert Guertin
 */

require_once 'utils/PdoWrapper.php';


/**
 * Repository class responsible for accessing and retrieving Category data from the database.
 * acts as an abstraction layer between the application logic and the 'categories' table.
 */
class CategoriesRepository {
    public function __construct(private PdoWrapper $pdow) { }


    public function getAll(): array {
        $sql = <<<SQL
            SELECT `id`, `name`, `color`
            FROM `categories`
            ORDER BY `id` ASC
        SQL;

        $stmt = $this->pdow->safeExecute($sql);

        return $stmt->fetchAll();
    }


    public function getById(int $id): array {
        $sql = <<<SQL
            SELECT `id`, `name`, `color`
            FROM `categories`
            WHERE `id` = ?
            ORDER BY id ASC
        SQL;

        $stmt = $this->pdow->safeExecute($sql, [ $id ]);

        if ($stmt->rowCount() === 0) {
            throw new NotFoundException();
        }

        return $stmt->fetch();
    }
}
