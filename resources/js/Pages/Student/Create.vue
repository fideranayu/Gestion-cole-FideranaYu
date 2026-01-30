<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({
  matricule: '',
  classe: '',
  date_naissance: '',
})

const submit = () => {
  form.post(route('student.store'))
}
</script>

<template>
  <div>
    <h1>Compléter mon profil élève</h1>

    <form @submit.prevent="submit">
      <input v-model="form.matricule" placeholder="Matricule" />
      <input v-model="form.classe" placeholder="Classe" />
      <input type="date" v-model="form.date_naissance" />
      <button>Valider</button>
    </form>
  </div>
</template>
