<template>
    <v-container v-if="subcategories.length > 0 || loading" class="pt-6">
        <v-card elevation="4">
            <v-card-title class="text-h6 font-weight-bold d-flex justify-space-between align-center">
                Subcategories
                <v-btn color="primary" @click="dialog = true" size="small" :disabled="!categorySlug">
                    Add Subcategory
                </v-btn>
            </v-card-title>

            <v-card-text>
                <!-- Loading State -->
                <div v-if="loading" class="text-center py-4">
                    <v-progress-circular indeterminate color="primary"></v-progress-circular>
                    <p class="mt-2">Loading subcategories...</p>
                </div>

                <v-list v-else dense>
                    <v-list-item v-for="sub in subcategories" :key="sub.slug" class="category-item d-flex align-center">
                        <v-list-item-title>
                            <div v-if="editingSlug === sub.slug">
                                <v-text-field v-model="editName" density="compact" hide-details autofocus
                                    :loading="updating" :disabled="updating" style="width: 300px"
                                    @keydown.enter="updateSubcategory(sub.slug)"
                                    @keydown.esc="cancelEdit" />
                            </div>
                            <div v-else>
                                {{ sub.name }}
                            </div>
                        </v-list-item-title>

                        <v-spacer></v-spacer>

                        <v-list-item-action class="ms-auto ga-2">
                            <v-btn icon size="small" color="blue"
                                :disabled="editingSlug !== null || updating || deleting === sub.slug"
                                @click.stop="startEdit(sub)">
                                <v-icon>mdi-pencil</v-icon>
                            </v-btn>

                            <v-btn icon size="small" color="red" @click.stop="deleteSubcategory(sub.slug)"
                                :disabled="editingSlug !== null || updating || deleting === sub.slug"
                                :loading="deleting === sub.slug">
                                <v-icon>mdi-delete</v-icon>
                            </v-btn>
                        </v-list-item-action>

                    </v-list-item>
                </v-list>
            </v-card-text>
        </v-card>
    </v-container>
    <v-container v-else-if="!loading && categorySlug">
        <v-alert type="info">No subcategories to display.</v-alert>
    </v-container>
    <v-container v-else>
        <v-alert type="warning">Please select a category to view subcategories.</v-alert>
    </v-container>

    <!-- Dialog for adding subcategory -->
    <AddSubCategoryDialog v-model:dialog="dialog" :categorySlug="categorySlug"
        @subcategory-added="onSubcategoryAdded" />
    <!-- Error Snackbar -->
    <v-snackbar v-model="showError" color="error" timeout="5000" top>
        {{ errorMessage }}
        <template v-slot:actions>
            <v-btn color="white" variant="text" @click="showError = false">
                Close
            </v-btn>
        </template>
    </v-snackbar>

    <!-- Success Snackbar -->
    <v-snackbar v-model="showSuccess" color="success" timeout="3000" top>
        {{ successMessage }}
    </v-snackbar>
</template>

<script setup>
import { ref, watch } from 'vue';
import api from '@/services/api';
import AddSubCategoryDialog from './AddSubCategoryDialog.vue';

const props = defineProps({
    categorySlug: String,
});

// data
const subcategories = ref([]);
const dialog = ref(false);
const loading = ref(false);
const updating = ref(false);
const deleting = ref(null);

// Error handling
const showError = ref(false);
const errorMessage = ref('');
const showSuccess = ref(false);
const successMessage = ref('');

// Editing logic
const editingSlug = ref(null);
const editName = ref('');
const editSlug = ref(''); // Added for slug generation

// Utility function to generate slug from name
const generateSlug = (name) => {


    return name
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '') // Remove special characters except spaces and hyphens
        .replace(/[\s_-]+/g, '-') // Replace spaces and underscores with single hyphen
        .replace(/^-+|-+$/g, ''); // Remove leading/trailing hyphens
};

// Watch function for name changes
watch(editName, (newName, oldName) => {
    if (newName !== oldName) {
        editSlug.value = generateSlug(newName);
    }
});

// Helper function to show error
const showErrorMessage = (message) => {
    errorMessage.value = message;
    showError.value = true;
};

// Helper function to show success
const showSuccessMessage = (message) => {
    successMessage.value = message;
    showSuccess.value = true;
};

const fetchSubcategories = async () => {
    if (!props.categorySlug) {
        subcategories.value = [];
        return;
    }

    loading.value = true;
    try {
        const response = await api.get(`/categories/${props.categorySlug}/subcategories`);
        subcategories.value = response.data;
    } catch (error) {
        console.error('Error fetching subcategories:', error);
        subcategories.value = [];

        if (error.response?.status === 404) {
            showErrorMessage('Category not found');
        } else {
            showErrorMessage('Failed to load subcategories');
        }
    } finally {
        loading.value = false;
    }
};

watch(() => props.categorySlug, fetchSubcategories, { immediate: true });

const startEdit = (subcategory) => {
    editingSlug.value = subcategory.slug;
    editName.value = subcategory.name;
    editSlug.value = generateSlug(subcategory.name);; // Clear slug
};

const cancelEdit = () => {
    editingSlug.value = null;
    editName.value = '';
    editSlug.value = ''; // Clear slug
};

const updateSubcategory = async (slug) => {
    if (!editName.value.trim()) {
        cancelEdit();
        return;
    }
    const currentSub = subcategories.value.find(sub => sub.slug === slug);
    const newName = editName.value.trim();
    const newSlug = editSlug.value;

    if (!currentSub || currentSub.name === newName) {
        cancelEdit();
        return;
    }

    updating.value = true;

    try {
        const response = await api.put(`/categories/${props.categorySlug}/subcategories/${slug}`, {
            name: newName,
            slug: newSlug
        });

        const updated = response.data?.data;

        if (updated) {
            // Replace the subcategory with the updated one (new slug & name)
            const index = subcategories.value.findIndex(sub => sub.slug === slug);
            if (index !== -1) {
                subcategories.value[index] = updated;
            }

            cancelEdit();
            showSuccessMessage('Subcategory updated successfully');
        } else {
            throw new Error('Unexpected response');
        }
    } catch (error) {
        const updated = error.response?.data?.data;
        if (updated?.id) {
            const index = subcategories.value.findIndex(sub => sub.slug === slug);
            if (index !== -1) {
                subcategories.value[index] = updated;
            }
            cancelEdit();
            showSuccessMessage('Subcategory updated successfully (despite 404)');
            return;
        }

        if (error.response?.status === 422) {
            const firstError = Object.values(error.response.data.errors)[0][0];
            showErrorMessage(firstError || 'Validation error');
        } else if (error.response?.status === 404) {
            showErrorMessage('Subcategory not found');
        } else {
            showErrorMessage('Failed to update subcategory');
        }

        cancelEdit();
    } finally {
        updating.value = false;
    }
};


const deleteSubcategory = async (slug) => {
    if (!confirm('Are you sure you want to delete this subcategory?')) return;

    deleting.value = slug;

    try {
        await api.delete(`/categories/${props.categorySlug}/subcategories/${slug}`);
        subcategories.value = subcategories.value.filter(sub => sub.slug !== slug);
        showSuccessMessage('Subcategory deleted successfully');
    } catch (error) {
        if (error.response?.status === 404) {
            showErrorMessage('Subcategory not found');
        } else if (error.response?.status === 409) {
            showErrorMessage('Cannot delete subcategory - it may be in use');
        } else {
            showErrorMessage('Failed to delete subcategory');
        }
    } finally {
        deleting.value = null;
    }
};

const onSubcategoryAdded = () => {
    dialog.value = false;
    fetchSubcategories();
    showSuccessMessage('Subcategory added successfully');
};
</script>
