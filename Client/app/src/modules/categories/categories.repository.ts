/**
 * @author Ubert Guertin
 */
import { ApiClient } from '@/core/api.client.ts';
import type { Category, FetchData } from '@/core/types';

/**
 * Manage Categories API
 */
export class CategoriesRepository {
    static async getAll(): Promise<FetchData<Category>> {
        return await ApiClient.get<Category>('categories.php');
    }
}

