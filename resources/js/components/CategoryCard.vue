<template>
    <v-card elevation="2" class="mb-4">
        <v-card-title class="bg-primary">
            <v-icon left>mdi-folder</v-icon>
            {{ category.name }}
        </v-card-title>

        <v-card-text class="pa-0">
            <v-expansion-panels variant="accordion">
                <v-expansion-panel>
                    <v-expansion-panel-title @click="handleExpansionToggle">
                        <v-icon left>mdi-folder-outline</v-icon>
                        Subcategories ({{ currentSubcategories.length }})
                        <v-progress-circular v-if="subcategoriesLoading" indeterminate size="20" width="2"
                            class="ml-2" />
                    </v-expansion-panel-title>

                    <v-expansion-panel-text>
                        <div v-if="subcategoriesLoading" class="text-center py-4">
                            <v-progress-circular indeterminate color="primary" />
                            <p class="mt-2">Loading subcategories...</p>
                        </div>
                        <v-list v-else-if="currentSubcategories.length">
                            <v-list-item v-for="subcategory in currentSubcategories" :key="subcategory.id"
                                @click="navigateToProducts(subcategory)" class="cursor-pointer">
                                <!-- -->
                                <template #prepend>
                                    <v-icon>mdi-chevron-right</v-icon>
                                </template>

                                <v-list-item-title>{{ subcategory.name }}</v-list-item-title>

                                <template #append>
                                    <v-icon>mdi-arrow-right</v-icon>
                                </template>
                            </v-list-item>
                        </v-list>

                        <v-alert v-else-if="subcategoriesError" type="error" variant="tonal"
                            :text="subcategoriesError" />

                        <v-alert v-else type="info" variant="tonal" text="No subcategories found" />
                    </v-expansion-panel-text>
                </v-expansion-panel>
            </v-expansion-panels>
        </v-card-text>
    </v-card>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useSubcategories } from '../composables/useSubcategories'


const props = defineProps({
    category: {
        type: Object,
        required: true
    }
})

console.log('=== CATEGORY DEBUG ===')
console.log('Full category object:', props.category)
console.log('Category ID:', props.category.id)
console.log('Category keys:', Object.keys(props.category || {}))
console.log('========================')

const router = useRouter()

const {
    loading: subcategoriesLoading,
    error: subcategoriesError,
    fetchSubcategories,
    getSubcategoriesByCategory
} = useSubcategories()

const isExpanded = ref(false)

// Computed property to get current subcategories for this category
const currentSubcategories = computed(() => {
    if (!props.category?.id) {
        console.warn('⚠️ No category ID available for subcategories')
        return []
    }
    return getSubcategoriesByCategory(props.category.id) // Fixed: use props.category.id
})

const handleExpansionToggle = async () => {
    isExpanded.value = !isExpanded.value

    // Validate ID before making API call
    if (!props.category?.id) {
        console.error('Category ID is missing:', props.category)
        return
    }

    console.log('🔄 Expansion toggled. Expanded:', isExpanded.value)
    console.log('📊 Current subcategories count:', currentSubcategories.value.length)

    // Only fetch if expanding and no subcategories cached
    if (isExpanded.value && currentSubcategories.value.length === 0) {
        console.log('🚀 About to fetch subcategories for:', {
            id: props.category.id,
            name: props.category.name
        })

        try {
            await fetchSubcategories(props.category.id)
        } catch (error) {
            console.error('❌ Failed to fetch subcategories:', error)
        }
    }
}


// onMounted(() => {
//    fetchSubcategories(props.category.id)
// })



const navigateToProducts = (subcategory) => {
  router.push({
    name: 'productsview',
    params: { id: subcategory.id },
    query: {
      subcategoryId: subcategory.id,
      subcategoryName: subcategory.name // Pass the name for display
    }
  })
}
</script>

<style scoped>
.cursor-pointer {
    cursor: pointer;
}
</style>
