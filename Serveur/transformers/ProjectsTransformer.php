<?php

/**
 * @autor Ubert Guertin
 */

/**
 * Static utility class responsible for transforming Project data structures.
 * Handles the conversion of raw database formats (like JSON strings) into API-friendly arrays
 * and normalizes data presentation for the client.
 */
class ProjectsTransformer {


    public static function normalize(array $data): array {
        $data['collaborators'] = json_decode($data['collaborators'], true);

        return $data;
    }


    public static function normalizeCollection(array $data): array {
        foreach ($data as $idx => $project) {
            $data[$idx] = self::normalize($project);
        }

        return $data;
    }


    public static function attachCollaborator(array $project, array $collaborator) {
        unset($project['collaboratorId']);

        $project['collaborators'] = [
            $collaborator['firstName'] . " " . $collaborator['lastName']
        ];

        return $project;
    }
}
