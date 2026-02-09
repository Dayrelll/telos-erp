<script setup>
import { reactive, watch } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
  supplier: {
    type: Object,
    default: () => ({
      name: '',
      cnpj: '',
      cep: '',
      address: '',
      status: 'active'
    })
  }
})

const form = reactive({ ...props.supplier })

/**
 * 🔹 Busca endereço no ViaCEP
 */
watch(() => form.cep, async (cep) => {
  const cleanCep = cep.replace(/\D/g, '')

  if (cleanCep.length !== 8) return

  try {
    const response = await fetch(`https://viacep.com.br/ws/${cleanCep}/json/`)
    const data = await response.json()

    if (!data.erro) {
      form.address = `${data.logradouro}, ${data.bairro}, ${data.localidade} - ${data.uf}`
    }
  } catch (error) {
    console.error('Erro ao buscar CEP', error)
  }
})

function submit() {
  if (form.id) {
    router.put(`/suppliers/${form.id}`, form)
  } else {
    router.post('/suppliers', form)
  }
}
</script>

<template>
  <form @submit.prevent="submit" class="space-y-4">
    <input v-model="form.name" placeholder="Nome" class="input" />

    <input v-model="form.cnpj" placeholder="CNPJ" class="input" />

    <input v-model="form.cep" placeholder="CEP" class="input" />

    <input
      v-model="form.address"
      placeholder="Endereço"
      class="input"
      readonly
    />

    <select v-model="form.status" class="input">
      <option value="active">Ativo</option>
      <option value="inactive">Inativo</option>
    </select>

    <button class="btn-primary">
      Salvar
    </button>
  </form>
</template>
