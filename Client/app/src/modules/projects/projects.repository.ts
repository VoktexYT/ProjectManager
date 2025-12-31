import { ApiClient } from '@/core/api.client';
import type { Project, CreateProjectDTO, FetchData } from '@/core/types.ts';

type returnRepo = Promise<FetchData<Project>>;

export class ProjectsRepository {
    static async getAll(): returnRepo {
        return await ApiClient.get('projects.php');
    }

    static async getById(id: number): returnRepo {
        return await ApiClient.get(`projects.php?id=${id}`);
    }

    static async searchByName(name: string): returnRepo {
        return await ApiClient.get(`projects.php?name=${name}`);
    }

    static async create(payload: CreateProjectDTO): returnRepo {
        return await ApiClient.post('projects.php', payload);
    }

    static async addCollaborator(projectId: number, collaboratorId: number): returnRepo {
        const data = {
            id: projectId,
            collaboratorId: collaboratorId
        };
        return await ApiClient.patch('projects.php', data);
    }
}
