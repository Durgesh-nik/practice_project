<template>
    <v-container style="margin-top: 150px; margin-left: 300px; width: 1200px;">
        <v-card>
            <v-card-title class="d-flex justify-space-between align-center">
                Product Items for {{ productName }}
                <v-btn color="primary" @click="openAddItemForm">
                    <v-icon start>mdi-plus</v-icon>
                    Add Product Item
                </v-btn>
            </v-card-title>
            <v-divider class="my-4" />
            <v-card-text>
                <v-row dense>
                    <v-col v-for="item in productItems" :key="item.id" cols="12" md="6" lg="4">
                        <!-- <v-card class="mb-4" outlined>
                            <v-img v-if="item.image" :src="`/storage/${item.image}`" height="150" cover />
                            <v-card-title class="text-h6">{{ item.name }}</v-card-title>
                            <v-card-subtitle class="text-subtitle-2">
                                ₹{{ item.price }}
                            </v-card-subtitle>

                            <v-card-text>
                                <p>{{ item.description }}</p>
                                <br>
                                <div v-if="item.specification && item.specification.length">
                                    <strong>Specifications:</strong>
                                    <ul class="mt-2">
                                        <li v-for="(spec, index) in item.specification" :key="index">
                                            <strong>{{ spec.title }}:</strong> {{ spec.value }}
                                        </li>
                                    </ul>
                                </div>
                            </v-card-text>
                            <v-card-actions>
                                <v-btn icon @click="editItem(item)">
                                    <v-icon>mdi-pencil</v-icon>
                                </v-btn>
                                <v-btn icon color="error" @click="deleteItem(item)">
                                    <v-icon>mdi-delete</v-icon>
                                </v-btn>
                            </v-card-actions>
                        </v-card> -->
                        <ProductItemCard :item="item" @edit="editItem" @delete="deleteItem" />
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>

        <!-- Product Item Form Dialog -->
        <ProductItemForm v-model="showItemForm" :productSlug="productSlug" :productItem="selectedItem"
            @submit="handleItemSubmit" />
    </v-container>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import api from '@/services/api'
import ProductItemForm from '@/components/ProductItemForm.vue'
import ProductItemCard from '@/components/ProductItemCard.vue'

const route = useRoute()

const productSlug = ref(route.params.slug) // ✅ Only use this
const productName = ref('')
const productItems = ref([])

const showItemForm = ref(false)
const selectedItem = ref(null)


const fetchProductItems = async () => {
    try {
        const response = await api.get(`/products/${productSlug.value}/items`)
        productItems.value = response.data.product_items
        productName.value = response.data.product_name
    } catch (error) {
        console.error('Failed to fetch product items:', error)
    }
}

const openAddItemForm = () => {
    selectedItem.value = null
    showItemForm.value = true
}

const handleItemSubmit = async (payload) => {
    try {
        const formData = new FormData()

        formData.append('name', payload.name)
        formData.append('description', payload.description || '')
        formData.append('price', payload.price)

        if (payload.image) {
            formData.append('image', payload.image)
        }

        // Append each specification as JSON
        formData.append('specification', JSON.stringify(payload.specification || []))

        if (selectedItem.value) {
            formData.append('slug', payload.slug)
            formData.append('_method', 'PUT')
            await api.post(`/products/${productSlug.value}/items/${payload.slug}`, formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            })
        } else {

            await api.post(`/products/${productSlug.value}/items`, formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            })
        }

        showItemForm.value = false
        fetchProductItems()
    } catch (err) {
        console.error('Failed to submit product item:', err)
    }
}

const editItem = (item) => {
  selectedItem.value = item
  showItemForm.value = true
}

const deleteItem = async (item) => {
    if(!confirm('Are you sure you want to delete this product item?')) return
  try {
    await api.delete(`/products/${productSlug.value}/items/${item.slug}`)
    fetchProductItems()
  } catch (err) {
    console.error('Failed to delete item:', err)
  }
}


onMounted(fetchProductItems)

watch(
    () => route.params.slug,
    (newSlug) => {
        productSlug.value = newSlug
        fetchProductItems()
    }
)
</script>
