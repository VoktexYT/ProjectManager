import { ApiClient } from '@/core/api.client.ts';
import type { FetchData, State } from '@/core/types.ts';

export class StatesRepository {
    static async getAll(): Promise<FetchData<State>> {
        return await ApiClient.get('states.php');
    }
}
