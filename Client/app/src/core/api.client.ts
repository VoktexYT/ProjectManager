import type { FetchData } from "./types";

const BASE_URL = 'http://localhost/TPSynthese';

const fetchSettings = (method: string, data: any) => {
    return {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    };
}

export class ApiClient {
    public static async get<T>(file: string): Promise<FetchData<T>> {
        const response = await fetch(`${BASE_URL}/${file}`);
        if (!response.ok) throw Error();
        return ApiClient.formatResponse<T>(response);
    }

    public static async post<T>(file: string, data: any): Promise<FetchData<T>> {
        const response = await fetch(`${BASE_URL}/${file}`, fetchSettings('POST', data));
        if (!response.ok) throw Error();
        return await ApiClient.formatResponse(response);
    }

    public static async patch<T>(file: string, data: any): Promise<FetchData<T>> {
        const response = await fetch(`${BASE_URL}/${file}`, fetchSettings('PATCH', data));
        if (!response.ok) throw Error();
        return await ApiClient.formatResponse(response);
    }

    private static async formatResponse<T>(response: Response): Promise<FetchData<T>> {
        const json = await response.json();

        return {
            data: json,
            status: response.status
        };
    }
}
