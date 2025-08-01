<template>
  <v-container style="margin-top: 150px; margin-left: 300px; width: 1200px;">
    <h1>Product List</h1>
    <!-- Loading State -->
    <v-row v-if="loading">
      <v-col cols="12" class="text-center">
        <v-progress-circular indeterminate color="primary" size="64" />
        <p class="mt-4 text-h6">Loading products...</p>
      </v-col>
    </v-row>

    <!-- Error State -->
    <v-row v-else-if="error">
      <v-col cols="12">
        <v-alert type="error" variant="tonal" class="mb-4">
          <v-alert-title>Error Loading Products</v-alert-title>
          {{ error }}
        </v-alert>
        <v-btn @click="fetchProducts" variant="outlined" color="error">
          Try Again
        </v-btn>
      </v-col>
    </v-row>

    <!-- Products Table -->
    <v-row v-else>
      <v-col cols="12">
        <ProductsViewCard
          :products="products"
          :loading="loading"
        />
      </v-col>
    </v-row>

    <!-- Pagination -->
    <v-row v-if="pagination.last_page > 1" class="mt-4">
      <v-col cols="12" class="d-flex justify-center">
        <v-pagination
          v-model="currentPage"
          :length="pagination.last_page"
          :total-visible="7"
          @update:model-value="onPageChange"
        />
      </v-col>
    </v-row>
  </v-container>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useProducts } from '../composables/useProducts'
import ProductsViewCard from '../components/ProductsViewCard.vue'

const route = useRoute()


const {
    products,
    loading,
    error,
    pagination,
    fetchProductsBySubcategory,
    clearProducts
} = useProducts()

const currentPage = ref(1)

// Get subcategory info from route
const subcategorySlug = computed(() => route.params.subcategorySlug)
const subcategoryId = computed(() => route.query.subcategoryId)


// Methods
const fetchProducts = async (page = 1) => {
    if (subcategoryId.value) {
        await fetchProductsBySubcategory(subcategoryId.value, page)
    }
}

const onPageChange = (page) => {
    currentPage.value = page
    fetchProducts(page)
}


// Watchers
watch(subcategoryId, (newId) => {
    if (newId) {
        clearProducts()
        currentPage.value = 1
        fetchProducts()
    }
}, { immediate: true })

// Lifecycle
onMounted(() => {
    console.log('=== PRODUCTS PAGE DEBUG ===')
    console.log('Subcategory Slug:', subcategorySlug.value)
    console.log('Subcategory ID:', subcategoryId.value)
    console.log('Route params:', route.params)
    console.log('Route query:', route.query)
    console.log('==========================')
})
</script>

<style scoped>
.cursor-pointer {
    cursor: pointer;
}
</style>
