<script setup>
import { useForm } from '@inertiajs/vue3'

defineProps({
  orders: Array,
  products: Array,
})

// formulário de criação de pedidos
const form = useForm({
  customer_name: '',
  product_id: '',
  quantity: 1,
})

// formulário de importação de CSV
const importForm = useForm({
  file: null,
})
</script>

<template>
  <div>
    <h1>Pedidos</h1>

    <!-- Criar pedido -->
    <form @submit.prevent="form.post(route('orders.store'))">
      <input v-model="form.customer_name" placeholder="Cliente" />

      <select v-model="form.product_id">
        <option value="">Produto</option>
        <option v-for="p in products" :key="p.id" :value="p.id">
          {{ p.name }}
        </option>
      </select>

      <input type="number" v-model="form.quantity" min="1" />

      <button type="submit">Criar</button>
    </form>

    <hr />

    <!-- Importar CSV -->
    <form @submit.prevent="importForm.post(route('orders.import'))" enctype="multipart/form-data">
      <input type="file" @change="e => importForm.file = e.target.files[0]" accept=".csv" />
      <button type="submit">Importar CSV</button>
    </form>

    <hr />

    <ul>
      <li v-for="o in orders" :key="o.id">
        {{ o.customer_name }} —
        {{ o.product.name }} —
        {{ o.quantity }} —
        R$ {{ o.total }}
      </li>
    </ul>
  </div>
</template>
