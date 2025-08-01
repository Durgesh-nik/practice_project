<template>
    <v-container class="py-6 mt-8">
        <v-row justify="center">
            <v-col cols="3">
                <h1 class="text-h5 font-weight-bold mt-12">Category Browser</h1>
                <v-btn @click="showDialog = true">Add Category</v-btn>
                <AddCategoryForm v-model="showDialog" @added="refreshCategories" />
            </v-col>

            <v-col cols="3" md="3" class="mt-16">
                <CategoryList ref="categoryListRef" @select="onCategorySelect" @category-deleted="onCategoryDeleted" />
            </v-col>

            <v-col cols="3" md="3" class="mt-16">
                <SubCategoryList :categorySlug="selectedCategory" :key="selectedCategory" ref="subCategoryListRef" />
            </v-col>
        </v-row>
    </v-container>
</template>

<script setup>
import { ref } from 'vue';
import CategoryList from '../components/CategoryList.vue';
import SubCategoryList from '../components/SubCategoryList.vue';
import AddCategoryForm from '../components/AddCategoryForm.vue';


const selectedCategory = ref(null);
const showDialog = ref(false);
const categoryListRef = ref(null);
const subCategoryListRef = ref(null);

const onCategorySelect = async (slug) => {
    if (subCategoryListRef.value?.cancelPendingRequests) {
        await subCategoryListRef.value.cancelPendingRequests();
    }
    selectedCategory.value = slug;
};

const refreshCategories = () => {
    categoryListRef.value?.fetchCategories();
};
const onCategoryDeleted = async () => {
    if (subCategoryListRef.value?.cancelPendingRequests) {
        await subCategoryListRef.value.cancelPendingRequests();
    }

    selectedCategory.value = null; // This will cause SubCategoryList to clear
};
</script>
