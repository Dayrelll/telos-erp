<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({ suppliers: Array })

const form = useForm({
  supplier_id: '',
  reference: '',
  name: '',
  color: '',
  price: '',
})

function submit() {
  form.post('/products')
}
</script>

<template>
  <form @submit.prevent="submit">
    <select v-model="form.supplier_id">
      <option value="">Fornecedor</option>
      <option v-for="s in suppliers" :value="s.id">{{ s.name }}</option>
    </select>

    <input v-model="form.reference" placeholder="Referência" />
    <input v-model="form.name" placeholder="Nome" />
    <input v-model="form.color" placeholder="Cor" />
    <input v-model="form.price" placeholder="Preço" />

    <button>Salvar</button>
  </form>
</template>
