<template>
  <v-container class="py-4">
    <v-card class="pa-4 elevation-8">
      <v-card-title class="text-h6 font-weight-bold">
        Categories
      </v-card-title>

      <v-card-text>
        <v-progress-circular
          v-if="loading"
          indeterminate
          color="primary"
          class="mx-auto my-4"
        />

        <v-alert v-else-if="!categories.length" type="info">
          No categories available.
        </v-alert>

        <v-list v-else>
          <v-list-item
            v-for="category in categories"
            :key="category.slug"
            @click="selectCategory(category.slug)"
            :class="{ 'active-category': selected === category.slug }"
            class="category-item"
          >
            <!-- Editable field or text -->
            <v-list-item-title>
              <div v-if="editingId === category.slug">
                <v-text-field
                  v-model="editName"
                  density="compact"
                  hide-details
                  autofocus
                  @keydown.esc="cancelEdit"
                  @keydown.enter="updateCategory(category.slug)"
                />
              </div>
              <div v-else>
                {{ category.name }}
              </div>
            </v-list-item-title>

            <v-spacer></v-spacer>

            <!-- Actions -->
            <v-list-item-action class="d-flex justify-end mb-5 ga-2">
              <v-btn
                icon
                size="small"
                color="blue"
                @click.stop="startEdit(category)"
              >
                <v-icon>mdi-pencil</v-icon>
              </v-btn>

              <v-btn
                icon
                size="small"
                color="red"
                @click.stop="deleteCategory(category.slug)"
              >
                <v-icon>mdi-delete</v-icon>
              </v-btn>
            </v-list-item-action>
          </v-list-item>
        </v-list>
      </v-card-text>
    </v-card>
  </v-container>
</template>


<script setup>
import { ref, onMounted } from 'vue';
import api from '@/services/api';

const categories = ref([]);
const loading = ref(true);
const selected = ref(null);

const editingId = ref(null);
const editName = ref('');

const cancelEdit = () => {
  editingId.value = null;
  editName.value = '';
};

const fetchCategories = async () => {
  try {
    const res = await api.get('/categories');
    categories.value = res.data;
  } catch (error) {
    console.error('Error fetching categories:', error);
  } finally {
    loading.value = false;
  }
};

onMounted(fetchCategories);
defineExpose({ fetchCategories });

const emit = defineEmits(['select', 'category-deleted']);

const selectCategory = (slug) => {
  selected.value = slug;
  emit('select', slug);
};

const startEdit = (category) => {
  editingId.value = category.slug; // ✅ use slug
  editName.value = category.name;
};

const updateCategory = async (slug) => {
  if (!editName.value.trim()) {
    editingId.value = null;
    return;
  }

  try {
    await api.put(`/categories/${slug}`, { name: editName.value }); // ✅ slug in URL
    await fetchCategories();
  } catch (error) {
    console.error('Error updating category:', error);
  } finally {
    editingId.value = null;
    editName.value = '';
  }
};


const deleteCategory = async (slug) => { // ✅ slug instead of id
  if (!confirm('Are you sure you want to delete this category?')) return;

  try {
    await api.delete(`/categories/${slug}`);
    await fetchCategories();
    if (selected.value === slug) {
      selected.value = null;
      emit('category-deleted');
    }
  } catch (error) {
    console.error('Error deleting category:', error);
  }
};
</script>


<style scoped>
.category-item {
  border-radius: 8px;
  transition: background-color 0.2s, color 0.2s;
}

.category-item:hover {
  background-color: #86a4e0;
  cursor: pointer;
}

.active-category {
  background-color: #1976d2;
  color: #fff;
}
</style>
