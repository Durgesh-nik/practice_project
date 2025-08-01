import { ref } from 'vue'
import api from '../services/api'

export function useCategories() {
  const categories = ref([])
  const loading = ref(false)
  const error = ref(null)

  const fetchCategories = async () => {
    loading.value = true
    error.value = null

    try {
      const response = await api.get('/categories')
      categories.value = response.data.data || response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch categories'
      console.error('Error fetching categories:', err)
    } finally {
      loading.value = false
    }
  }

  const getCategoryByid = (id) => {
    return categories.value.find(cat => cat.id === id)
  }

  return {
    categories,
    loading,
    error,
    fetchCategories,
    getCategoryByid
  }
}
