<template>
    <v-data-table :headers="headers" :items="products" :loading="loading" class="elevation-2" item-value="id">
        <!-- Product Image Column -->
        <template #item.product_image="{ item }">
            <v-avatar size="60" class="my-2">
                <v-img :src="`/storage/${item.product_image}`" :alt="item.product_name" cover>
                    <template #error>
                        <div class="d-flex align-center justify-center bg-grey-lighten-3">
                            <v-icon color="grey-darken-1" size="24">mdi-image-off</v-icon>
                        </div>
                    </template>
                </v-img>
            </v-avatar>
        </template>

        <!-- Product Name Column -->
        <template #item.product_name="{ item }">
            <div class="text-subtitle-1 font-weight-medium">
                {{ item.product_name }}
            </div>
        </template>

        <!-- Actions Column -->
        <template #item.actions="{ item }">
            <div class="d-flex align-center">
                <v-btn icon="mdi-heart-outline" variant="text" size="small" @click="toggleFavorite(item)"
                    class="mr-1" />
                <v-btn icon="mdi-share-variant" variant="text" size="small" @click="shareProduct(item)" />
            </div>
        </template>

        <!-- No Data Slot -->
        <template #no-data>
            <div class="text-center pa-4">
                <v-icon size="64" color="grey-lighten-1" class="mb-4">
                    mdi-package-variant
                </v-icon>
                <div class="text-h6 mb-2">No Products Found</div>
                <div class="text-body-2">There are no products to display.</div>
            </div>
        </template>

        <!-- Loading Slot -->
        <template #loading>
            <div class="text-center pa-4">
                <v-progress-circular indeterminate color="primary" />
                <div class="mt-2">Loading products...</div>
            </div>
        </template>
    </v-data-table>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'

const props = defineProps({
    products: {
        type: Array,
        default: () => []
    },
    loading: {
        type: Boolean,
        default: false
    }
})

const router = useRouter()

// Table headers configuration
const headers = computed(() => [
    {
        title: 'Image',
        key: 'product_image',
        sortable: false,
        width: '100px'
    },
    {
        title: 'Product Name',
        key: 'product_name',
        sortable: true
    },
    {
        title: 'Actions',
        key: 'actions',
        sortable: false,
        align: 'center',
        width: '120px'
    }
])



const toggleFavorite = (product) => {
    console.log('Toggle favorite for product:', product.id)
    // Implement favorite functionality
}

const shareProduct = (product) => {
    console.log('Share product:', product.id)
    // Implement share functionality
}
</script>
