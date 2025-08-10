<script>
import api from '@/services/Api';
import ErrorMessage from '@/components/common/ErrorMessage.vue';

export default {
  name: 'LoginPage',
  components: {
    ErrorMessage
  },
  data() {
    return {
      email: '',
      password: '',
      loading: false,
      error: null
    };
  },
  methods: {
    async handleLogin() {
      this.loading = true;
      this.error = null;
      try {
        const response = await api.loginGestionnaire({
          email: this.email,
          mot_de_passe: this.password
        });

        console.log("API Response Data:", response.data);

        if (response.data && response.data.message === 'Connexion réussie.') {
          localStorage.setItem('user', JSON.stringify(response.data.gestionnaire)); 
          alert('Connexion réussie!');
          this.$router.push('/gestionnaires'); 
        } 
        else {
          this.error = response.data.message || 'Identifiants incorrects.';
        }
      } catch (err) {
        console.error("Erreur de connexion:", err);
        if (err.response) {
          if (err.response.status === 401) {
            this.error = 'Email ou mot de passe incorrect.';
          } 
          else if (err.response.data && err.response.data.message) {
            this.error = err.response.data.message;
          } 
          else {
            this.error = 'Une erreur est survenue lors de la connexion.';
          }
        } 
        else {
          this.error = 'Impossible de se connecter au serveur.';
        }
      } 
      finally {
        this.loading = false;
      }

    }
  }
};
</script>

<template>
  <div class="login-container">
    <h2>Connexion Gestionnaire</h2>
    <ErrorMessage :message="error" />
    <form @submit.prevent="handleLogin">
      <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" v-model="email" required autocomplete="email" />
      </div>
      <div class="form-group">
        <label for="password">Mot de passe:</label>
        <input type="password" id="password" v-model="password" required autocomplete="current-password" />
      </div>
      <button type="submit" :disabled="loading">
        <span v-if="loading">Connexion...</span>
        <span v-else>Se connecter</span>
      </button>
    </form>
  </div>
</template>

<style scoped>
.login-container {
  max-width: 400px;
  margin: 50px auto;
  padding: 30px;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  background-color: #fff;
}

h2 {
  text-align: center;
  color: #333;
  margin-bottom: 25px;
  font-size: 1.8em;
}

.form-group {
  margin-bottom: 20px;
}

label {
  display: block;
  margin-bottom: 8px;
  font-weight: bold;
  color: #555;
}

input[type="email"],
input[type="password"] {
  width: calc(100% - 20px);
  padding: 12px 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
  font-size: 1em;
  transition: border-color 0.3s ease;
}

input[type="email"]:focus,
input[type="password"]:focus {
  border-color: #007bff;
  outline: none;
  box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
}

button {
  width: 100%;
  padding: 12px;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 5px;
  font-size: 1.1em;
  cursor: pointer;
  transition: background-color 0.3s ease, transform 0.1s ease;
}

button:hover:not(:disabled) {
  background-color: #0056b3;
  transform: translateY(-1px);
}

button:disabled {
  background-color: #cccccc;
  cursor: not-allowed;
}
</style>

