import { ref } from 'vue'
import api from '../services/api'

export function useProducts() {
  const products = ref([])
  const loading = ref(false)
  const error = ref(null)
  const pagination = ref({
    current_page: 1,
    last_page: 1,
    per_page: 10,
    total: 0
  })

  const fetchProductsBySubcategory = async (subcategoryId, page = 1, perPage = 10) => {
    if (!subcategoryId) {
      error.value = "Subcategory ID is required"
      console.error("❌ Subcategory ID is missing")
      return []
    }

    loading.value = true
    error.value = null

    try {
      console.log('🚀 Fetching products for subcategory:', subcategoryId)

      const response = await api.get(`/subcategories/${subcategoryId}/products`, {
        params: {
          page,
          per_page: perPage
        }
      })

      const data = response.data.data || response.data
      products.value = data.data || data

      // Handle pagination if present
      if (data.meta || data.pagination) {
        pagination.value = data.meta || data.pagination
      }

      console.log('✅ Products fetched successfully:', products.value.length)
      return products.value

    } catch (err) {
      console.error("❌ Error fetching products:", {
        message: err.message,
        status: err.response?.status,
        data: err.response?.data,
        subcategoryId
      })

      error.value = err.response?.data?.message || 'Failed to fetch products'
      return []
    } finally {
      loading.value = false
    }
  }

  const clearProducts = () => {
    products.value = []
    pagination.value = {
      current_page: 1,
      last_page: 1,
      per_page: 10,
      total: 0
    }
  }

  return {
    products,
    loading,
    error,
    pagination,
    fetchProductsBySubcategory,
    clearProducts
  }
}
