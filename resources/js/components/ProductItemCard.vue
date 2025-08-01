<!-- src/components/ProductItemCard.vue -->
<template>
  <v-card class="mb-4" outlined>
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
      <v-btn icon @click="$emit('edit', item)">
        <v-icon>mdi-pencil</v-icon>
      </v-btn>
      <v-btn icon color="error" @click="$emit('delete', item)">
        <v-icon>mdi-delete</v-icon>
      </v-btn>
    </v-card-actions>
  </v-card>
</template>

<script setup>
defineProps({
  item: Object
})

defineEmits(['edit', 'delete'])
</script>
