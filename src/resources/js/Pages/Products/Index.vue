<script setup>
import { usePage, router } from '@inertiajs/vue3'
import ProductForm from './Form.vue'

const { products, suppliers } = usePage().props

function removeProduct(id) {
  if (confirm('Remover produto?')) {
    router.delete(`/products/${id}`)
  }
}
</script>

<template>
  <h1>Produtos</h1>

  <ProductForm :suppliers="suppliers" />

  <table border="1" cellpadding="8">
    <tr>
      <th>Fornecedor</th>
      <th>Referência</th>
      <th>Nome</th>
      <th>Cor</th>
      <th>Preço</th>
      <th>Ações</th>
    </tr>

    <tr v-for="product in products" :key="product.id">
      <td>{{ product.supplier.name }}</td>
      <td>{{ product.reference }}</td>
      <td>{{ product.name }}</td>
      <td>{{ product.color }}</td>
      <td>R$ {{ product.price }}</td>
      <td>
        <button @click="removeProduct(product.id)">Remover</button>
      </td>
    </tr>
  </table>
</template>
