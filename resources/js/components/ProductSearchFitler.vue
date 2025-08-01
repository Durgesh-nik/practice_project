<template>
    <v-card elevation="2" class="mb-4" role="search" aria-label="Product filters">
        <v-card-text>
            <v-row align="center">
                <!-- Search Input -->
                <v-col cols="12" md="4">
                    <v-text-field
                        v-model="searchQuery"
                        label="Search products..."
                        prepend-inner-icon="mdi-magnify"
                        variant="outlined"
                        density="compact"
                        clearable
                        hide-details
                        :maxlength="maxSearchLength"
                        aria-describedby="search-help"
                        @input="debounceSearch"
                    />
                    <div id="search-help" class="sr-only">
                        Search by product name, description, or SKU
                    </div>
                </v-col>

                <!-- Category Filter -->
                <v-col cols="12" md="3">
                    <v-skeleton-loader v-if="loadingCategories" type="text" />
                    <v-select
                        v-else-if="Array.isArray(categories)"
                        v-model="selectedCategory"
                        :items="categories"
                        item-title="name"
                        item-value="id"
                        label="Category"
                        prepend-inner-icon="mdi-shape"
                        variant="outlined"
                        density="compact"
                        clearable
                        hide-details
                        aria-label="Select product category"
                        @update:model-value="onCategoryChange"
                    />
                    <v-alert v-else type="warning" variant="tonal" density="compact">
                        Failed to load categories
                    </v-alert>
                </v-col>

                <!-- Subcategory Filter -->
                <v-col cols="12" md="3">
                    <v-skeleton-loader v-if="loadingSubcategories" type="text" />
                    <v-select
                        v-else-if="Array.isArray(subcategories)"
                        v-model="selectedSubcategory"
                        :items="subcategories"
                        item-title="name"
                        item-value="id"
                        label="Subcategory"
                        prepend-inner-icon="mdi-tag"
                        variant="outlined"
                        density="compact"
                        clearable
                        hide-details
                        :disabled="!selectedCategory"
                        :no-data-text="selectedCategory ? 'No subcategories available' : 'Select a category first'"
                        aria-label="Select product subcategory"
                        @update:model-value="onSubcategoryChange"
                    />
                </v-col>

                <!-- Actions -->
                <v-col cols="12" md="2" class="d-flex gap-2">
                    <v-btn
                        color="secondary"
                        variant="outlined"
                        size="small"
                        @click="resetFilters"
                        :disabled="!hasActiveFilters"
                        aria-label="Reset all filters"
                    >
                        <v-icon>mdi-refresh</v-icon>
                    </v-btn>

                    <v-chip
                        v-if="hasActiveFilters"
                        color="primary"
                        size="small"
                        variant="tonal"
                        aria-label="Active filters count"
                    >
                        {{ activeFiltersCount }} filter(s)
                    </v-chip>
                </v-col>
            </v-row>

            <!-- Active Filters Display -->
            <v-row v-if="hasActiveFilters" class="mt-2">
                <v-col cols="12">
                    <div class="d-flex flex-wrap gap-2" role="group" aria-label="Active filters">
                        <v-chip
                            v-if="searchQuery"
                            closable
                            color="primary"
                            variant="tonal"
                            size="small"
                            @click:close="clearSearch"
                            aria-label="Remove search filter"
                        >
                            Search: "{{ searchQuery }}"
                        </v-chip>

                        <v-chip
                            v-if="selectedCategoryName"
                            closable
                            color="success"
                            variant="tonal"
                            size="small"
                            @click:close="clearCategory"
                            aria-label="Remove category filter"
                        >
                            Category: {{ selectedCategoryName }}
                        </v-chip>

                        <v-chip
                            v-if="selectedSubcategoryName"
                            closable
                            color="info"
                            variant="tonal"
                            size="small"
                            @click:close="clearSubcategory"
                            aria-label="Remove subcategory filter"
                        >
                            Subcategory: {{ selectedSubcategoryName }}
                        </v-chip>
                    </div>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import debounce from 'debounce'
import api from '@/services/api'

// Props & Emits
const props = defineProps({
    initialFilters: {
        type: Object,
        default: () => ({})
    },
    maxSearchLength: {
        type: Number,
        default: 100
    }
})

const emit = defineEmits(['filter-change'])

// Router for URL persistence
const route = useRoute()
const router = useRouter()

// Reactive Data
const searchQuery = ref('')
const selectedCategory = ref(null)
const selectedSubcategory = ref(null)
const categories = ref([])
const subcategories = ref([])
const loadingCategories = ref(false)
const loadingSubcategories = ref(false)
const error = ref(null)

// Caching
const categoriesCache = ref(new Map())
const subcategoriesCache = ref(new Map())

// Computed Properties
const hasActiveFilters = computed(() => {
    return searchQuery.value || selectedCategory.value || selectedSubcategory.value
})

const activeFiltersCount = computed(() => {
    let count = 0
    if (searchQuery.value) count++
    if (selectedCategory.value) count++
    if (selectedSubcategory.value) count++
    return count
})

const selectedCategoryName = computed(() => {
    if (!selectedCategory.value) return null
    const category = categories.value.find(cat => cat.id === selectedCategory.value)
    return category?.name
})

const selectedSubcategoryName = computed(() => {
    if (!selectedSubcategory.value) return null
    const subcategory = subcategories.value.find(sub => sub.id === selectedSubcategory.value)
    return subcategory?.name
})

// API Methods with Enhanced Error Handling
const fetchCategories = async () => {
    // Check cache first
    if (categoriesCache.value.has('categories')) {
        categories.value = categoriesCache.value.get('categories')
        return
    }

    loadingCategories.value = true
    error.value = null

    try {
        const response = await api.get('/filter/categories')

        let categoryData = []
        if (response.data && Array.isArray(response.data)) {
            categoryData = response.data
        } else if (response.data?.data && Array.isArray(response.data.data)) {
            categoryData = response.data.data
        } else {
            throw new Error('Invalid categories response format')
        }

        categories.value = categoryData
        categoriesCache.value.set('categories', categoryData) // Cache the result

        console.log('Categories loaded successfully:', categories.value)

    } catch (err) {
        console.error('Error fetching categories:', err)
        categories.value = []
    } finally {
        loadingCategories.value = false
    }
}

const fetchSubcategories = async (categoryId) => {
    if (!categoryId) {
        subcategories.value = []
        return
    }

    // Check cache first
    if (subcategoriesCache.value.has(categoryId)) {
        subcategories.value = subcategoriesCache.value.get(categoryId)
        return
    }

    loadingSubcategories.value = true
    error.value = null

    try {
        const response = await api.get(`/filter/categories/${categoryId}/subcategories`, {
            params: { category_id: categoryId }
        })

        let subcategoryData = []
        if (response.data && Array.isArray(response.data)) {
            subcategoryData = response.data
        } else if (response.data?.data && Array.isArray(response.data.data)) {
            subcategoryData = response.data.data
        } else {
            console.warn('Subcategories response is not an array:', response.data)
            subcategoryData = []
        }

        subcategories.value = subcategoryData
        subcategoriesCache.value.set(categoryId, subcategoryData) // Cache the result

        console.log('Subcategories loaded successfully:', subcategories.value)

    } catch (err) {
        console.error('Error fetching subcategories:', err)
        subcategories.value = []
    } finally {
        loadingSubcategories.value = false
    }
}

// Event Handlers
const onCategoryChange = (categoryId) => {
    selectedSubcategory.value = null // Reset subcategory when category changes

    if (categoryId) {
        // Validate category exists before API call
        const categoryExists = categories.value.find(cat => cat.id === categoryId)

        if (categoryExists) {
            console.log('Loading subcategories for valid category:', categoryId)
            fetchSubcategories(categoryId)
        } else {
            console.warn('Category not found in categories list:', categoryId)
            subcategories.value = []
            // Reset invalid selection
            selectedCategory.value = null
        }
    } else {
        subcategories.value = []
    }
    emitFilterChange()
}

const onSubcategoryChange = () => {
    emitFilterChange()
}

const clearSearch = () => {
    searchQuery.value = ''
    emitFilterChange()
}

const clearCategory = () => {
    selectedCategory.value = null
    selectedSubcategory.value = null
    subcategories.value = []
    emitFilterChange()
}

const clearSubcategory = () => {
    selectedSubcategory.value = null
    emitFilterChange()
}

const resetFilters = () => {
    searchQuery.value = ''
    selectedCategory.value = null
    selectedSubcategory.value = null
    subcategories.value = []
    emitFilterChange()
}

// Debounced search function
const debounceSearch = debounce(() => {
    emitFilterChange()
}, 500)

// Emit filter changes to parent with URL persistence
const emitFilterChange = () => {
    const filters = {
        search: searchQuery.value || null,
        category_id: selectedCategory.value || null,
        subcategory_id: selectedSubcategory.value || null
    }

    // Update URL params for persistence
    const queryParams = {
        ...route.query,
        ...Object.fromEntries(
            Object.entries(filters).filter(([_, value]) => value !== null)
        )
    }

    // Remove null values from URL
    Object.keys(queryParams).forEach(key => {
        if (queryParams[key] === null || queryParams[key] === undefined) {
            delete queryParams[key]
        }
    })

    router.push({ query: queryParams })
    emit('filter-change', filters)
}

// Initialize filters from URL params or props
const initializeFilters = () => {
    // Priority: URL params > props > default
    searchQuery.value = route.query.search || props.initialFilters.search || ''
    selectedCategory.value = route.query.category_id ?
        parseInt(route.query.category_id) :
        props.initialFilters.category_id || null
    selectedSubcategory.value = route.query.subcategory_id ?
        parseInt(route.query.subcategory_id) :
        props.initialFilters.subcategory_id || null
}

// Watchers
watch(searchQuery, (newVal, oldVal) => {
    if (newVal !== oldVal) {
        debounceSearch()
    }
})

// Watch for categories loading and validate current selection
watch(categories, (newCategories) => {
    if (selectedCategory.value && newCategories.length > 0) {
        const isValidSelection = newCategories.some(cat => cat.id === selectedCategory.value)
        if (!isValidSelection) {
            console.warn('Current category selection is invalid, clearing...')
            selectedCategory.value = null
            selectedSubcategory.value = null
            subcategories.value = []
            emitFilterChange()
        }
    }
})

// Lifecycle
onMounted(() => {
    initializeFilters()
    fetchCategories()

    // Load subcategories if category is pre-selected
    if (selectedCategory.value) {
        fetchSubcategories(selectedCategory.value)
    }
})
</script>

<style scoped>
.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}
</style>
