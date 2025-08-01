<template>
    <div>
        <v-text-field
        v-bind="$attrs"
        :label="label"
        :type="type"
        :model-value="modelValue ?? ''"
        @update:model-value="$emit('update:modelValue', $event)"
        :placeholder="placeholder"
        :rules="rules"
        :prepend-icon="prependIcon"
        clearable
        />
    </div>
</template>

<script setup>
defineProps({
    label: String,
    type: {
        type: String,
        default: 'text',
    },
    placeholder: String,
    modelValue: {
        type: [String, Number],
        default: '',
    },
    rules: {
        type: Array,
        default: () => [],
    },
    prependIcon: String,
})

defineEmits(['update:modelValue'])
</script>
