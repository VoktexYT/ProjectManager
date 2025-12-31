/*
 * @author Ubert Guertin
 */
import { ApiClient } from '@/core/api.client.ts';
import type { Collaborator, FetchData } from '@/core/types.ts';


type dataType = Promise<FetchData<Collaborator>>

/**
 * Manage Collaborator API 
 */
export class CollaboratorsRepository {
    static async getAll(): dataType {
        return await ApiClient.get('collaborators.php');
    }

    static async getByProject(projectId: number): dataType {
        return await ApiClient.get(`collaborators.php?project=${projectId}`);
    }

    static async create(collaborator: Collaborator): dataType {
        return await ApiClient.post('collaborators.php', {
            firstName: collaborator.firstName,
            lastName: collaborator.lastName,
            email: collaborator.email
        });
    }
}
