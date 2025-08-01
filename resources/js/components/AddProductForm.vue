<template>
    <v-dialog v-model="internalDialog" max-width="600px" persistent>
        <v-card>
            <v-card-title class="d-flex justify-space-between align-center">
                {{ isEditMode ? 'Edit Product' : 'Add Product' }}
                <v-btn icon @click="closeDialog">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>

            <v-card-text>
                <v-form @submit.prevent="submitForm" v-model="isValid" ref="formRef">
                    <v-text-field v-model="form.product_name" label="Product Name" :rules="productNameRules" required />

                    <v-file-input v-model="form.product_image" label="Product Image" accept="image/*"
                        prepend-icon="mdi-camera" :rules="[fileRule]" :required="!isEditMode" />

                    <v-select v-model="form.category" :items="categories" item-title="name" item-value="slug"
                        label="Category" :rules="categoryRules" required />

                    <v-select v-model="form.sub_category_id" :items="subcategories" item-title="name" item-value="id"
                        label="Subcategory" :disabled="!form.category" :rules="subcategoryRules" required />

                    <v-btn type="submit" color="primary" class="mt-4">
                        {{ isEditMode ? 'Update' : 'Submit' }}
                    </v-btn>
                </v-form>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script setup>
import { ref, watch, onMounted, computed, nextTick } from 'vue'
import api from '@/services/api'

const props = defineProps({
    modelValue: Boolean,
    product: Object,
})

const emit = defineEmits(['update:modelValue', 'submit'])

const internalDialog = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val),
})

const isEditMode = computed(() => !!props.product)
const formRef = ref(null)
const isValid = ref(false)

const form = ref({
    product_name: '',
    product_image: null,
    category: null,
    sub_category_id: null,
})

const productNameRules = [
    v => !!v || 'Product name is required',
    v => (v && v.length >= 3) || 'Minimum 3 characters',
    v => (v && v.length <= 100) || 'Maximum 100 characters',
]

const categoryRules = [v => !!v || 'Category is required']

const subcategoryRules = [v => !!v || 'Subcategory is required']

const fileRule = (value) => {
    if (!isEditMode.value && !value) return 'Product image is required'
    return true
}



const categories = ref([])
const subcategories = ref([])

const fetchCategories = async () => {
    try {
        const res = await api.get('/categories')
        categories.value = res.data
    } catch (error) {
        console.error('Failed to load categories:', error)
    }
}

const fetchSubcategories = async (categorySlug) => {
    try {
        const res = await api.get(`/categories/${categorySlug}/subcategories`)
        subcategories.value = Array.isArray(res.data) ? res.data : []
    } catch (error) {
        console.error('Failed to load subcategories:', error)
        subcategories.value = []
    }
}

const isInitializing = ref(false)

// ✅ Watch to reactively populate form in edit mode
watch(
    () => props.product,
    async (product) => {
        if (product) {
            isInitializing.value = true
            await fetchCategories()

            form.value.product_name = product.product_name || ''
            form.value.product_image = null
            form.value.category = product.category?.slug || null

            if (form.value.category) {
                await fetchSubcategories(form.value.category)
                form.value.sub_category_id = product.subcategory?.id || null
            }

            await nextTick()
            formRef.value?.validate()
            isInitializing.value = false
        }
    },
    { immediate: true }
)


// 🔁 Update subcategories when category changes
watch(
    () => form.value.category,
    async (newVal) => {
        if (!isInitializing.value) {
            form.value.sub_category_id = null
            if (newVal) {
                await fetchSubcategories(newVal)
            }
        }
    }
)

watch(
  () => internalDialog.value,
  (val) => {
    if (val && !isEditMode.value) {
      resetForm()
    }
  }
)

// Form reset function
const resetForm = () => {
    form.value = {
        product_name: '',
        product_image: null,
        category: null,
        sub_category_id: null,
    }
    formRef.value?.resetValidation()
}

const submitForm = async () => {
    const { valid } = await formRef.value?.validate() || {}
    if (!valid) return

    const formData = new FormData()
    formData.append('product_name', form.value.product_name)
    formData.append('category', form.value.category)
    formData.append('sub_category_id', form.value.sub_category_id)

    if (form.value.product_image) {
        formData.append('product_image', form.value.product_image)
    }

    if (isEditMode.value) {
        formData.append('slug', props.product.slug)
    }

    emit('submit', formData)

    if (!isEditMode.value) {
        resetForm()
        formRef.value?.resetValidation();
    }

    closeDialog()
}


const closeDialog = () => {
    if (!isEditMode.value) {
        resetForm()
    }
    emit('update:modelValue', false)
}

onMounted(() => {
    fetchCategories()
})
</script>
