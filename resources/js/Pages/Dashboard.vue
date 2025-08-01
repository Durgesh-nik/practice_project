<template>
    <v-container style="margin-top: 150px; margin-left: 300px; width: 1200px;">
        <v-row v-if="loading">
            <v-col cols="12" class="text-center">
                <v-progress-circular indeterminate color="primary" />
            </v-col>
        </v-row>

        <!-- ✅ Add error state -->
        <v-row v-else-if="error">
            <v-col cols="12">
                <v-alert type="error" variant="tonal">
                    {{ error }}
                </v-alert>
            </v-col>
        </v-row>

        <!-- ✅ Add empty state -->
        <v-row v-else-if="categories.length === 0">
            <v-col cols="12" class="text-center">
                <v-alert type="info" variant="tonal">
                    No categories found
                </v-alert>
            </v-col>
        </v-row>

        <v-row v-else>
            <v-col v-for="category in categories" :key="category.id" cols="12" md="4" lg="3">
                <CategoryCard :category="category" />
            </v-col>
        </v-row>

    </v-container>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import CategoryCard from '../components/CategoryCard.vue'
import { useCategories } from '../composables/useCategories'


const { categories, loading, error, fetchCategories } = useCategories()

onMounted(() => {
  fetchCategories()
})
</script>
