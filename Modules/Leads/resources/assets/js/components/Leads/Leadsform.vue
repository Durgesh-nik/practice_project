<template>
    <v-container>
        <v-card>
            <v-card-title>
                <span class="text-h5">{{ isEdit ? 'Edit' : 'Create' }} Lead</span>
            </v-card-title>

            <v-card-text>
                <v-form @submit.prevent="handleSubmit" ref="leadForm">
                    <v-text-field v-model="form.name" label="Company Name" required></v-text-field>

                    <v-text-field v-model="form.contact_person" label="Contact Person" required></v-text-field>

                    <v-text-field v-model="form.contact_person_role" label="Role"></v-text-field>

                    <v-text-field v-model="form.email" label="Email" type="email"></v-text-field>

                    <v-text-field v-model="form.phone" label="Phone"></v-text-field>

                    <v-textarea v-model="form.address" label="Address" rows="3"></v-textarea>
                </v-form>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="grey" variant="outlined" @click="handleCancel">
                    Cancel
                </v-btn>
                <v-btn color="success" @click="handleSubmit">
                    {{ isEdit ? 'Update' : 'Create' }}
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-container>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import api from '../../../../../../../resources/js/services/api'


// Define props and emits
const props = defineProps({
    leadId: {
        type: [String, Number],
        default: null
    }
})

const emit = defineEmits(['created', 'updated', 'cancel'])

const isEdit = computed(() => !!props.leadId)
const hasChanges = ref(false) // Track changes with a simple flag



const form = ref({
    name: '',
    contact_person: '',
    contact_person_role: '',
    email: '',
    phone: '',
    address: '',
})

const originalForm = ref({})

// Watch form changes to set the flag
watch(form, () => {
    hasChanges.value = true
}, { deep: true })

const resetForm = () => {
    form.value = {
        name: '',
        contact_person: '',
        contact_person_role: '',
        email: '',
        phone: '',
        address: '',
    }

    originalForm.value = {}
    hasChanges.value = false

}


const loadLead = async (id) => {
    try {
        const response = await api.get(`leads/${id}`)
        form.value = response.data
        originalForm.value = { ...response.data }
         hasChanges.value = false // Reset flag after loading
    } catch (err) {
        console.error('Failed to load lead:', err)
    }
}


// Reset form when leadId changes
watch(() => props.leadId, (newId) => {
    if (newId) {
        loadLead(newId)
    } else {
        resetForm()
    }
}, { immediate: true })





const handleSubmit = async () => {
    try {
        if (isEdit.value) {
            await api.put(`leads/${props.leadId}`, form.value)
            emit('updated')
        } else {
            await api.post('leads', form.value)
            emit('created')
        }
         hasChanges.value = false // Reset flag after successful submit
    } catch (err) {
        console.error('Failed to submit lead:', err)
    }
}



const handleCancel = () => {
    if (hasChanges.value) {
        if (!confirm('Are you sure you want to close? Any unsaved changes will be lost.')) {
            return
        }
    }

    resetForm()
    emit('cancel')
}
</script>
