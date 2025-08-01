<template>
    <v-dialog v-model="isOpen" max-width="500">
        <v-card>
            <v-card-title class="text-h6 font-weight-bold">
                Add New Category
            </v-card-title>

            <v-card-text>
                <v-form ref="formRef" v-model="isValid" @submit.prevent="submitForm">
                    <v-text-field
                    label="Category Name"
                    v-model="name"
                    :rules="nameRules"
                    required
                    >
                    </v-text-field>
                </v-form>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn text @click="cancelForm">Cancel</v-btn>
                <v-btn color="primary" @click="submitForm">Add</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script setup>
import { ref, watch } from 'vue';
import api from '../services/api.js';

const props = defineProps({
    modelValue: Boolean,
});
const emit = defineEmits(['update:modelValue', 'added']);

const isOpen = ref(false);
watch(() => props.modelValue, val => isOpen.value = val);
watch(isOpen, val => emit('update:modelValue', val));

const name = ref('');
const formRef = ref(null);
const isValid = ref(false);


const nameRules = [
    v => !!v || 'Category name is required',
    v => (v && v.length >= 3) || 'Minimum 3 characters required',
    v => (v && v.length <= 50) || 'Maximum 50 characters allowed',
];


const resetForm = () => {
    name.value = '';
    formRef.value?.resetValidation?.();
};

const submitForm = async () => {
    //   if (!name.value.trim()) return;
    const valid = await formRef.value?.validate();
    if (!valid) return;

    try {
        await api.post('/categories', { name: name.value });

        emit('added');
        resetForm();
        isOpen.value = false;
    } catch (error) {
        console.error('Error adding category:', error);
    }
};

const cancelForm = () => {
    resetForm();
    isOpen.value = false;
};
</script>
