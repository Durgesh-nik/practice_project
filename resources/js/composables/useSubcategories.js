import { ref } from "vue";
import api from "../services/api";

export function useSubcategories() {
    const subcategories = ref([]);
    const loading = ref(false);
    const error = ref(null);
    const categorySubcategories = ref(new Map()); // Cache subcategories by category ID

    const fetchSubcategories = async (categoryId) => {
        // Add validation
        if (!categoryId || categoryId === "undefined") {
            error.value = "Invalid category ID";
            console.error("Category ID is undefined or invalid:", categoryId);
            return [];
        }

        // Check if already cached
        if (categorySubcategories.value.has(categoryId)) {
            console.log("✅ Returning cached subcategories for:", categoryId);
            return categorySubcategories.value.get(categoryId);
        }

        loading.value = true;
        error.value = null;

        try {
            const response = await api.get(
                `/categories/${categoryId}/sub_categories`
            );
            const fetchedSubcategories = response.data.data || response.data;
            console.log(response.data);
            // Cache the result
            categorySubcategories.value.set(categoryId, fetchedSubcategories);
            subcategories.value = fetchedSubcategories;

            return fetchedSubcategories;
        } catch (err) {
            console.error("❌ API Error details:", {
                message: err.message,
                status: err.response?.status,
                statusText: err.response?.statusText,
                data: err.response?.data,
                url: err.config?.url,
            });
            error.value = err.response?.data?.message || "Failed to fetch subcategories";
            return [];
        } finally {
            loading.value = false;
        }
    };

    const getSubcategoriesByCategory = (categoryId) => {
        return categorySubcategories.value.get(categoryId) || [];
    };

    const clearCache = () => {
        categorySubcategories.value.clear();
    };

    return {
        subcategories,
        loading,
        error,
        categorySubcategories,
        fetchSubcategories,
        getSubcategoriesByCategory,
        clearCache,
    };
}
