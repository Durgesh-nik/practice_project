<template>
    <v-row style="margin-top: 150px; margin-left: 300px; width: 1200px;">
        <v-col cols="12">
            <v-card>
                <v-card-item class="d-flex justify-space-between align-center">
                    <v-card-title>Products</v-card-title>
                    <v-btn color="primary"  @click="openAddDialog">Add Product</v-btn>
                </v-card-item>
                <v-card-text>
                    <ProductList ref="productListRef" @edit="handleEditProduct" />
                </v-card-text>
            </v-card>
        </v-col>
    </v-row>
     <AddProductForm v-model:modelValue="dialog" :product="selectedProduct" @submit="handleProductSubmit" />
</template>
<script setup>
import { ref } from 'vue'
import ProductList from '@/components/ProductList.vue'
import AddProductForm from '@/components/AddProductForm.vue'
import api from '@/services/api'

const dialog = ref(false)
const selectedProduct = ref(null)
const productListRef = ref(null)

const openAddDialog = () => {
  selectedProduct.value = null
  dialog.value = true
}

const handleEditProduct = (product) => {
  selectedProduct.value = product
  dialog.value = true
}

const handleProductSubmit = async (formData) => {
  try {
    // 👉 formData is already a FormData object
    const isEdit = formData.get('slug') !== null

    const url = isEdit ? `/products/${formData.get('slug')}` : '/products'
    if (isEdit) {
      formData.append('_method', 'PUT')
    }

    await api.post(url, formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })

    dialog.value = false
    selectedProduct.value = null
    productListRef.value?.fetchProducts()
  } catch (error) {
    console.error('Error submitting product:', error.response?.data || error.message)
  }
}

</script>
