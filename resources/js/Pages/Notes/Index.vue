<script setup>
defineProps({ notes: Array })
</script>

<template>
  <div>
    <h1>Mes Notes</h1>
    <table>
      <tr v-for="note in notes" :key="note.id">
        <td>{{ note.matiere }}</td>
        <td>{{ note.note }}</td>
      </tr>
    </table>
  </div>
</template>
