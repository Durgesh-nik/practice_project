<template>
    <v-container class="pt-6 w-100">
        <!-- Search Filter Component -->
        <ProductSearchFilter @filter-change="handleFilterChange" class="mb-4" />

        <!-- Error Display -->
        <v-alert v-if="showError" type="error" dismissible class="mb-4" @click:close="showError = false">
            {{ errorMessage }}
        </v-alert>

        <v-card elevation="4">
            <v-card-title class="text-h6 font-weight-bold d-flex justify-space-between align-center">
                Product List
                <v-chip v-if="hasActiveFilters" color="primary" size="small" variant="tonal">
                    {{ filteredCount }} product(s) found
                </v-chip>
            </v-card-title>

            <v-card-text>
                <!-- Loading State -->
                <v-progress-linear v-if="loading" indeterminate color="primary" class="mb-4" />
                <v-data-table :headers="headers" :items="products" :loading="loading" :items-per-page="itemsPerPage"
                    :page="currentPage" :server-items-length="totalProducts" @update:page="handlePageChange"
                    @update:items-per-page="handleItemsPerPageChange" item-value="id">
                    <template #headers="{ columns }">
                        <tr>
                            <th v-for="column in columns" :key="column.key">
                                {{ column.text }}
                            </th>
                        </tr>
                    </template>

                    <template #item="{ item }">
                        <tr>
                            <td><v-avatar size="50"><v-img :src="`/storage/${item.product_image}`"
                                        :alt="item.product_name" cover></v-img></v-avatar></td>
                            <td>
                                <div>
                                    <div class="font-weight-medium">{{ item.product_name }}</div>
                                </div>
                            </td>
                            <td>
                                <div v-if="item.sub_category || item.subcategory || item.subCategory">
                                    <v-chip size="small" color="secondary" variant="tonal">
                                        {{ (item.sub_category || item.subcategory || item.subCategory)?.name }}
                                    </v-chip>
                                </div>
                                <span v-else class="text-grey">—</span>
                            </td>
                            <td>
                                <div class="d-flex">
                                    <v-btn icon size="small" class="me-2" @click="goToProductItems(item.slug)"
                                        color="info">
                                        <v-icon>mdi-arrow-right</v-icon>
                                    </v-btn>
                                    <v-btn icon size="small" class="me-2" @click="emit('edit', item)" color="primary">
                                        <v-icon>mdi-pencil</v-icon>
                                    </v-btn>
                                    <v-btn icon size="small" @click="deleteProduct(item.slug)" color="error">
                                        <v-icon>mdi-close-circle</v-icon>
                                    </v-btn>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <!-- No Data State -->
                    <template #no-data>
                        <div class="text-center py-8">
                            <v-icon size="64" color="grey">mdi-package-variant</v-icon>
                            <div class="text-h6 mt-2">No products found</div>
                            <div class="text-body-2 text-grey">
                                {{ hasActiveFilters ? 'Try adjusting your filters' : 'No products available' }}
                            </div>
                        </div>
                    </template>
                </v-data-table>

            </v-card-text>
        </v-card>
    </v-container>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import api from '@/services/api'
import { useRouter } from 'vue-router'
import ProductSearchFilter from '../components/ProductSearchFitler.vue'

const router = useRouter()

const emit = defineEmits(['edit'])

const loading = ref(false)
const products = ref([])
const currentFilters = ref({})
const currentPage = ref(1)
const itemsPerPage = ref(10)
const totalProducts = ref(0)

// Added error handling state
const showError = ref(false)
const errorMessage = ref('')

const headers = [
    { text: 'Image', value: 'product_image', sortable: false },
    { text: 'Product Name', value: 'product_name' },
    { text: 'Subcategory', value: 'subcategory', sortable: false },
    { text: 'Actions', value: 'actions', sortable: false },
]

// Computed Properties
const hasActiveFilters = computed(() => {
    return Object.values(currentFilters.value).some(value => value !== null && value !== '')
})

const filteredCount = computed(() => {
    return totalProducts.value
})

// Enhanced fetchProducts method with better error handling
const fetchProducts = async (page = 1, filters = {}) => {
    loading.value = true
    showError.value = false // Reset error state

    try {
        const hasFilters = Object.values(filters).some(value => value !== null && value !== '')

        let response
        if (hasFilters) {
            const params = {
                page,
                per_page: itemsPerPage.value,
                ...filters
            }

            // Remove null/empty values
            Object.keys(params).forEach(key => {
                if (params[key] === null || params[key] === '') {
                    delete params[key]
                }
            })

            response = await api.get('/filter/products', { params })

            // Enhanced response handling with validation
            if (response.data) {
                if (response.data.data && Array.isArray(response.data.data)) {
                    products.value = response.data.data
                    totalProducts.value = response.data.total || response.data.data.length
                } else if (Array.isArray(response.data)) {
                    products.value = response.data
                    totalProducts.value = response.data.length
                } else {
                    throw new Error('Invalid response format from filter endpoint')
                }
            } else {
                throw new Error('No data received from filter endpoint')
            }
        } else {
            // Use regular endpoint when no filters
            const params = {
                page,
                per_page: itemsPerPage.value
            }

            response = await api.get('/products', { params })

            // Enhanced response handling with validation
            if (response.data) {
                if (Array.isArray(response.data)) {
                    products.value = response.data
                    totalProducts.value = response.data.length
                } else if (response.data.data && Array.isArray(response.data.data)) {
                    products.value = response.data.data
                    totalProducts.value = response.data.total || response.data.data.length
                } else {
                    throw new Error('Invalid response format from products endpoint')
                }
            } else {
                throw new Error('No data received from products endpoint')
            }
        }

        console.log('Products fetched successfully:', products.value)
        console.log('Total products:', totalProducts.value)

    } catch (error) {
        console.error('Error fetching products:', error)

        // Enhanced error handling with user-friendly messages
        if (error.response) {
            // Server responded with error status
            const status = error.response.status
            if (status === 404) {
                errorMessage.value = 'Products not found'
            } else if (status === 500) {
                errorMessage.value = 'Server error occurred while fetching products'
            } else {
                errorMessage.value = `Error fetching products: ${error.response.statusText}`
            }
        } else if (error.request) {
            // Network error
            errorMessage.value = 'Network error: Unable to connect to server'
        } else {
            // Other errors
            errorMessage.value = error.message || 'An unexpected error occurred while fetching products'
        }

        showError.value = true
        products.value = []
        totalProducts.value = 0
    } finally {
        loading.value = false
    }
}



const handleFilterChange = (filters) => {
    console.log('Filter change:', filters)
    currentFilters.value = filters
    currentPage.value = 1
    fetchProducts(1, filters)
}


const handlePageChange = (page) => {
    currentPage.value = page
    fetchProducts(page, currentFilters.value)
}

const handleItemsPerPageChange = (newItemsPerPage) => {
    itemsPerPage.value = newItemsPerPage
    currentPage.value = 1
    fetchProducts(1, currentFilters.value)
}

// Enhanced deleteProduct method with better error handling
const deleteProduct = async (slug) => {
    if (!confirm('Are you sure you want to delete this product?')) return

    // Reset error state
    showError.value = false

    try {
        await api.delete(`/products/${slug}`)

        // Refresh the current view with filters intact
        await fetchProducts(currentPage.value, currentFilters.value)

        console.log(`Product with slug '${slug}' deleted successfully`)

    } catch (error) {
        console.error('Error deleting product:', error)

        // Enhanced error handling for delete operation
        if (error.response) {
            const status = error.response.status
            if (status === 404) {
                errorMessage.value = 'Product not found or already deleted'
            } else if (status === 403) {
                errorMessage.value = 'You do not have permission to delete this product'
            } else if (status === 500) {
                errorMessage.value = 'Server error occurred while deleting product'
            } else {
                errorMessage.value = `Error deleting product: ${error.response.statusText}`
            }
        } else if (error.request) {
            errorMessage.value = 'Network error: Unable to connect to server'
        } else {
            errorMessage.value = error.message || 'An unexpected error occurred while deleting product'
        }

        showError.value = true
    }
}

const goToProductItems = (slug) => {
    router.push({ name: 'ProductItems', params: { slug } })
}

// Expose methods for parent component
defineExpose({
    fetchProducts: () => fetchProducts(currentPage.value, currentFilters.value)
})

// Lifecycle
onMounted(() => {
    fetchProducts()
})
</script>
