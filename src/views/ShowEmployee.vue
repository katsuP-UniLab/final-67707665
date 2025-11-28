<script setup>
import { onMounted, ref } from "vue";

const emp_data = ref()

onMounted(async () => {
  let callEmp = await (await fetch("http://localhost/final-1/php_api/api_employee.php")).json()
  emp_data.value = callEmp.data
})
</script>

<template>
  <div class="container">
    <div class="row">
      <div class=" col-md-4 col-12 p-2" v-for="emp in emp_data" :key="emp.emp_id">
        <div class="card">
          <div class="card-header">
            <img :src="`http://localhost/final-1/php_api/uploads/${emp.image}`" alt="profile"
              style="width: 100%; aspect-ratio: 1/1;">
          </div>
          <div class="card-body">
            <p>{{ emp.first_name }} {{ emp.last_name }}</p>
            <p>เบอร์โทรศัพท์: {{ emp.phone }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style>
.flex-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 1rem;
}
</style>