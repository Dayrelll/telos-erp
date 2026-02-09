<script setup>
import { useForm } from '@inertiajs/vue3'

defineProps({
  orders: Array,
  products: Array,
})

const form = useForm({
  customer_name: '',
  product_id: '',
  quantity: 1,
})
</script>

<template>
  <div>
    <h1>Pedidos</h1>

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
