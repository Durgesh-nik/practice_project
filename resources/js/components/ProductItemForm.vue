<template>
    <v-dialog v-model="internalDialog" max-width="700px" persistent>
        <v-card>
            <v-card-title class="d-flex justify-space-between align-center">
                {{ isEditMode ? 'Edit Product Item' : 'Add Product Item' }}
                <v-btn icon @click="closeDialog">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>

            <v-card-text>
                <v-form @submit.prevent="submitForm" ref="formRef" v-model="formValid">
                    <v-text-field v-model="form.name" label="Item Name" :rules="[rules.required]" required />

                    <v-textarea v-model="form.description" label="Description" rows="3" :rules="[rules.required]" />

                    <v-file-input v-model="form.image" label="Product Item Image" accept="image/*"
                        prepend-icon="mdi-camera" :rules="[fileRule]" :required="!isEditMode" />

                    <v-text-field v-model="form.price" label="Price" type="number" step="0.01"
                        :rules="[rules.required, rules.positiveNumber]" required />

                    <v-divider class="my-4" />
                    <h4 class="text-h6 mb-2">Specifications</h4>

                    <div v-for="(spec, index) in form.specification" :key="index" class="d-flex align-center mb-2"
                        style="gap: 10px">
                        <v-text-field v-model="spec.title" label="Title" class="flex-grow-1" dense hide-details
                            :rules="[rules.required]" required />
                        <v-text-field v-model="spec.value" label="Value" class="flex-grow-1" dense hide-details
                            :rules="[rules.required]" required />
                        <v-btn icon color="error" @click="removeSpecification(index)">
                            <v-icon>mdi-delete</v-icon>
                        </v-btn>
                    </div>

                    <v-btn variant="text" color="primary" @click="addSpecification">
                        <v-icon start>mdi-plus</v-icon> Add Specification
                    </v-btn>

                    <!-- Add vertical space -->
                    <v-divider class="my-4" />

                    <v-btn type="submit" color="primary" class="mt-4">
                        {{ isEditMode ? 'Update' : 'Submit' }}
                    </v-btn>
                </v-form>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import api from '@/services/api'

const props = defineProps({
    modelValue: Boolean,
    productItem: Object,
    productSlug: String, // ✅ use this instead of productId
})
const emit = defineEmits(['update:modelValue', 'submit'])

const internalDialog = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val),
})

const isEditMode = computed(() => !!props.productItem)

const formRef = ref(null)
const formValid = ref(true)

const rules = {
    required: (v) => !!v || 'This field is required',
    positiveNumber: (v) => (v > 0 ? true : 'Must be a positive number'),
}

const form = ref({
    name: '',
    description: '',
    image: null,
    price: '',
    specification: [],
})

const fileRule = (value) => {
    if (!isEditMode.value && !value) return 'Image is required'
    return true
}

watch(
    () => props.productItem,
    (item) => {
        if (item) {
            form.value.name = item.name || ''
            form.value.description = item.description || ''
            form.value.image = null
            form.value.price = item.price || ''
            form.value.specification = Array.isArray(item.specification)
                ? [...item.specification]
                : []
        }
    },
    { immediate: true }
)

watch(
  () => internalDialog.value,
  (val) => {
    // When dialog opens AND it's not edit mode, reset the form
    if (val && !isEditMode.value) {
      resetForm()
    }
  }
)

const addSpecification = () => {
    form.value.specification.push({ title: '', value: '' })
}

const removeSpecification = (index) => {
    form.value.specification.splice(index, 1)
}

const resetForm = () => {
  form.value = {
    name: '',
    description: '',
    image: null,
    price: '',
    specification: [],
  }
  formRef.value?.resetValidation()
}

const submitForm = async () => {
    const { valid } = await formRef.value.validate()
    if (!valid) return
    const payload = {
        name: form.value.name,
        description: form.value.description,
        price: form.value.price,
        specification: form.value.specification.filter(
            (spec) => spec.title && spec.value
        ),
    }

    if (form.value.image) {
        payload.image = form.value.image
    }

    if (isEditMode.value) {
        payload.slug = props.productItem.slug
    }

    emit('submit', payload)

    if (!isEditMode.value) {
         resetForm()
    }

    emit('update:modelValue', false)

}
const closeDialog = () => {
  if (!isEditMode.value) {
    resetForm()
  }
  emit('update:modelValue', false)
}
</script>
