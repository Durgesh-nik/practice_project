<template>
  <v-container class="pa-6">
    <v-row style="margin-top: 150px; margin-left: 300px; width: 1200px;">
      <v-col cols="12">
        <v-card class="pa-4">
          <v-card-title class="d-flex justify-space-between align-center">
            <span class="text-h5">Leads</span>
            <v-btn color="primary" prepend-icon="mdi-plus" @click="openCreateForm">
               Add Lead
            </v-btn>
          </v-card-title>

          <v-divider></v-divider>

          <v-card-text>
            <Leadsform
              v-if="showForm"
              :leadId="editingLeadId"
              @created="onLeadCreated"
              @updated="onLeadUpdated"
              @cancel="closeForm"
              :key="formKey"
            />

            <Leadslist v-else ref="leadsListRef" @edit-lead="openEditForm"/>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script setup>
import { ref } from 'vue'
import Leadsform from '../components/Leads/Leadsform.vue'
import Leadslist from '../components/Leads/Leadslist.vue'

const showForm = ref(false)
const formKey = ref(Date.now()) // Used to reset form
const editingLeadId = ref(null)

const leadsListRef = ref(null)

const openCreateForm = () => {
  editingLeadId.value = null
  showForm.value = true
  formKey.value = Date.now()
}

const openEditForm = (leadId) => {
  editingLeadId.value = leadId
  showForm.value = true
  formKey.value = Date.now()
}


const closeForm = () => {
  showForm.value = false
  editingLeadId.value = null
}

const onLeadCreated = () => {
  closeForm()
  leadsListRef.value?.fetchLeads?.()
}

const onLeadUpdated = () => {
  closeForm()
  leadsListRef.value?.fetchLeads?.()
}

</script>
