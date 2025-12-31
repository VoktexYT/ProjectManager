export interface FetchData<T> {
    data: T[],
    status: number
}

export interface Category {
    id: number;
    name: string;
    color?: string;
}

export interface State {
    id?: number;
    name: string;
}

export interface Collaborator {
    id?: number;
    firstName: string;
    lastName: string;
    email: string;
}

export interface Project {
    id?: number;
    name: string;
    description: string;
    collaborators: string[];
}

export interface Task {
    id?: number;
    projectId: number;
    title: string;
    description: string;
    categoryId: number;
    effort: number;
    collaboratorId: number;
    stateId?: number;
}

export interface CreateProjectDTO {
    name: string;
    description: string;
    collaboratorId: number;
}

export interface CreateTaskDTO {
    projectId: number;
    categoryId: number;
    collaboratorId: number;
    title: string;
    description: string;
    effort: number;
}
