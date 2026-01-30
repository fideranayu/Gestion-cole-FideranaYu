<script setup>
defineProps({ emplois: Array })
</script>

<template>
  <div>
    <h1>Emploi du temps</h1>
    <ul>
      <li v-for="e in emplois" :key="e.id">
        {{ e.jour }} - {{ e.heure }} - {{ e.matiere }}
      </li>
    </ul>
  </div>
</template>
