<template>
    <v-dialog v-model="internalDialog" max-width="500">
        <v-card>
            <v-card-title class="text-h6 font-weight-bold">Add Subcategory</v-card-title>
            <v-card-text>
                <v-form @submit.prevent="submitForm" ref="formRef" v-model="isValid">
                    <v-text-field v-model="subcategoryName" label="Subcategory Name" :rules="subcategoryRules"
                        required />
                </v-form>
            </v-card-text>
            <v-card-actions>
                <v-spacer />
                <v-btn text @click="internalDialog = false">Cancel</v-btn>
                <v-btn color="primary" @click="submitForm">Add</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script setup>
import { ref, watch } from 'vue';
import api from '@/services/api';

const props = defineProps({
    dialog: Boolean,
    categorySlug: String,
});

const emit = defineEmits(['update:dialog', 'subcategory-added']);

const internalDialog = ref(props.dialog);
const subcategoryName = ref('');
const formRef = ref(null);
const isValid = ref(false);

const subcategoryRules = [
    v => !!v || 'Subcategory name is required',
    v => v.length >= 3 || 'Minimum 3 characters',
    v => v.length <= 50 || 'Maximum 50 characters allowed',
];

// Sync external and internal dialog state
watch(() => props.dialog, (val) => (internalDialog.value = val));
watch(internalDialog, (val) => emit('update:dialog', val));

const submitForm = async () => {
    //   if (!subcategoryName.value || !props.categorySlug) return;
    const valid = await formRef.value?.validate();
    if (!valid || !props.categorySlug) return;
    try {
        await api.post(`/categories/${props.categorySlug}/subcategories`, {
            name: subcategoryName.value,
        });
        subcategoryName.value = '';
        internalDialog.value = false;
        emit('subcategory-added');
    } catch (error) {
        console.error('Failed to add subcategory:', error);
    }
};
</script>
