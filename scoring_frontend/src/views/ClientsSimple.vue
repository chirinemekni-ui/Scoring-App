<template>
  <div class="page">
    <h1>Clients List</h1>

    <button @click="fetchClients" class="btn">
      Load Clients
    </button>

    <p v-if="loading">Loading...</p>
    <p v-if="error" class="error">{{ error }}</p>

    <table v-if="clients.length">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Email</th>
          <th>Balance</th>
          <th>Status</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="c in clients" :key="c.id">
          <td>{{ c.id }}</td>
          <td>{{ c.nom || c.name || "-" }}</td>
          <td>{{ c.prenom || "-" }}</td>
          <td>{{ c.email || "-" }}</td>
          <td>{{ c.balance ?? c.income ?? 0 }}</td>
          <td>{{ c.status || "-" }}</td>
        </tr>
      </tbody>
    </table>

    <p v-if="!loading && clients.length === 0">
      No data found
    </p>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { clientService } from "@/services/clientService";

const clients = ref([]);
const loading = ref(false);
const error = ref("");

async function fetchClients() {
  loading.value = true;
  error.value = "";

  try {
    const res = await clientService.getClients();

    // 🔥 DEBUG (VERY IMPORTANT)
    console.log("API RESPONSE:", res.data);

    // 🔥 SAFE DATA HANDLING (fix all backend formats)
    let data = res.data;

    if (data?.data) {
      data = data.data;
    }

    if (!Array.isArray(data)) {
      data = [];
    }

    clients.value = data;

  } catch (err) {
    console.error("API ERROR:", err);
    error.value = "Failed to load clients (check backend)";
  } finally {
    loading.value = false;
  }
}

onMounted(() => {
  fetchClients();
});
</script>

<style scoped>
.page {
  padding: 20px;
  font-family: Arial;
}

.btn {
  padding: 8px 14px;
  background: #0f4f4f;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  margin-bottom: 10px;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
}

th {
  background: #0f4f4f;
  color: white;
  padding: 10px;
}

td {
  border: 1px solid #ddd;
  padding: 10px;
}

.error {
  color: red;
}
</style>