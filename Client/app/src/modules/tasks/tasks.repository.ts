import { ApiClient } from '@/core/api.client.ts';
import type { Task, CreateTaskDTO, FetchData } from '@/core/types.ts';

export class TasksRepository {

    static async getAll(): Promise<FetchData<Task>> {
        return await ApiClient.get('tasks.php');
    }

    static async getByProject(projectId: number): Promise<FetchData<Task>> {
        return await ApiClient.get(`tasks.php?project=${projectId}`);
    }

    static async create(payload: CreateTaskDTO): Promise<FetchData<Task>> {
        return await ApiClient.post('tasks.php', payload);
    }

    static async updateState(taskId: number, newStateId: number): Promise<FetchData<Task>> {
        const data = {
            id: taskId,
            stateId: newStateId
        };
        return await ApiClient.patch('tasks.php', data);
    }
}
