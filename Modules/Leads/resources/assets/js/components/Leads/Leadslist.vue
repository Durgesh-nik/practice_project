<template>
  <v-container fluid class="pa-6">
    <v-row>
      <v-col>
        <v-card class="pa-4">
          <v-card-title class="d-flex justify-space-between align-center">
            <span class="text-h5">Leads</span>
          </v-card-title>

          <v-divider></v-divider>

          <v-card-text>
            <v-data-table
              :headers="headers"
              :items="leads"
              class="elevation-1"
              item-value="id"
              no-data-text="No leads available."
              density="comfortable"
              :items-per-page="10"
            >
              <template v-slot:item.actions="{ item }">
                <!-- Edit button -->
                <v-btn
                  icon
                  color="primary"
                  variant="text"
                  @click="editLead(item.id)"
                >
                  <v-icon>mdi-pencil</v-icon>
                </v-btn>

                <!-- Delete button -->
                <v-btn
                  icon
                  color="error"
                  variant="text"
                  @click="deleteLead(item.id)"
                >
                  <v-icon>mdi-delete</v-icon>
                </v-btn>
              </template>
            </v-data-table>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>


<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../../../../../../../resources/js/services/api'

// Define emits
const emit = defineEmits(['edit-lead'])
const leads = ref([])

const headers = [
  { title: 'Name', value: 'name' },
  { title: 'Contact Person', value: 'contact_person' },
  { title: 'Email', value: 'email' },
  { title: 'Phone', value: 'phone' },
  { title: 'Actions', value: 'actions', sortable: false },
]

const fetchLeads = async () => {
  try {
    const response = await api.get('/leads')
    if (Array.isArray(response.data)) {
      leads.value = response.data
    } else {
      console.error('Unexpected response format:', response.data)
      leads.value = []
    }
  } catch (err) {
    console.error('Error fetching leads:', err)
  }
}

// Emit edit event instead of navigating
const editLead = (id) => {
  emit('edit-lead', id)
}

const deleteLead = async (id) => {
  if (confirm('Are you sure you want to delete this lead?')) {
    try {
      await api.delete(`/leads/${id}`)
      leads.value = leads.value.filter((lead) => lead.id !== id)
    } catch (err) {
      console.error('Failed to delete lead:', err)
    }
  }
}

onMounted(fetchLeads)
defineExpose({ fetchLeads })
</script>

