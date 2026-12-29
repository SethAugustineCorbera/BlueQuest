<template>
  <div>
    <div v-if="show" class="modal_backdrop">
      <div class="modal">
        <h3>{{ mode === 'login' ? 'Login' : 'Register' }}</h3>

        <!-- Example form -->
        <form @submit.prevent="submitForm">
          <div v-if="mode === 'register'">
            <label>Name</label>
            <input type="text" v-model="form.name" />
          </div>

          <label>Email</label>
          <input type="email" v-model="form.email" />

          <label>Password</label>
          <input type="password" v-model="form.password" />

          <button type="submit">
            {{ mode === 'login' ? 'Login' : 'Register' }}
          </button>
        </form>

        <button @click="show = false">Close</button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "AuthModal",
  data() {
    return {
      show: false,       // controls visibility of modal
      mode: "login",     // can be 'login' or 'register'
      form: { name: "", email: "", password: "" },
    };
  },
  methods: {
    submitForm() {
      console.log(this.mode, this.form);
    },
  },
  mounted() {
    // 👇 Add this block here (inside <script>, after methods)
    window.addEventListener("open-auth-modal", (e) => {
      this.show = true;
      this.mode = e.detail?.type || "login";
    });
  },
};
</script>

<style>
.modal_backdrop {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  display: flex;
  justify-content: center;
  align-items: center;
}
.modal {
  background: white;
  padding: 20px;
  border-radius: 10px;
}
</style>
