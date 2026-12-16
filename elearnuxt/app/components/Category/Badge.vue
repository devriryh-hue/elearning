<!-- app/components/CategoryBadge.vue -->
<script setup lang="ts">
defineProps<{ category?: { name: string; color: string } | null }>()
</script>

<template>
  <span
    class="badge"
    :style="{
      backgroundColor: category?.color ?? '#6c757d',
      color: readableTextColor(category?.color ?? '#6c757d'),
    }"
  >
    {{ category?.name ?? 'Sans catégorie' }}
  </span>
</template>