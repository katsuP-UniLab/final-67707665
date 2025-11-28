<template>
  <div class="container mt-4 col-md-4 bg-body-secondary">
    <h2 class="text-center mb-3">Add Employee</h2>
    <form @submit.prevent="addEmployee">
      <div class="mb-2">
        <input v-model="employee.first_name" class="form-control" placeholder="ชื่อ" required />
      </div>
      <div class="mb-2">
        <input v-model="employee.last_name" class="form-control" placeholder="นามสกุล" required />
      </div>
      <div class="mb-2">
        <input v-model="employee.address" class="form-control" placeholder="ที่อยู่" required />
      </div>
      <div class="mb-2">
        <input v-model="employee.phone" class="form-control" placeholder="เบอร์" required />
      </div>
      <div class="text-center mt-4 ">
      <button type="submit" class="btn btn-primary mb-4">บันทึก</button> &nbsp;
      <button type="reset" class="btn btn-secondary mb-4">ยกเลิก</button>
      </div>
    </form>

    <div v-if="message" class="alert alert-info mt-3">
      {{ message }}
    </div>
  </div>
</template>


<script>
export default {
  data() {
    return {
      employee: {
        first_name: "",
        last_name: "",
        address: "",
        phone: ""
      },
      message: ""
    };
  },
  methods: {
    async addEmployee() {
      try {
        const res = await fetch("http://localhost/final-1/php_api/add_employee.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(this.employee)
        });
        const data = await res.json();
        this.message = data.message;

        if (data.success) {
          // ✅ เคลียร์ข้อมูลใน textbox หลังบันทึกสำเร็จ
          this.employee = { first_name: "", last_name: "", address: "", phone: "" };
        }

      } catch (err) {
        this.message = "เกิดข้อผิดพลาด: " + err.message;
      }
    }
  }
}
</script>