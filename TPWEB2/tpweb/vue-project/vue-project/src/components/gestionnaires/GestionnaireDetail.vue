<template>
  <v-container class="gestionnaire-detail-container">
     <v-row class="mb-2">
      <v-col cols="auto">
        <h1 class="text-h6">Détails du gestionnaire</h1>
      </v-col>
      <v-spacer></v-spacer> <v-col cols="auto">
        <v-btn text color="primary" @click="$router.back()">
          <v-icon left>mdi-arrow-left</v-icon>
          Retour à la liste
        </v-btn>
      </v-col>
    </v-row>

    <LoadingSpinner v-if="loading" message="Chargement des détails..." />
    <ErrorMessage v-if="error" :message="error" />

    <v-card v-if="gestionnaire" class="detail-card pa-4" elevation="6">
      <v-card-title class="d-flex align-center">
       
        <h2 class="text-h5 text-primary">{{ gestionnaire.prenom }} {{ gestionnaire.nom }}</h2>
      </v-card-title>

      <v-card-text class="pt-4">
        <v-list dense>
          <v-list-item>
            <v-list-item-content>
              <v-list-item-title class="font-weight-bold">Email:</v-list-item-title>
              <v-list-item-subtitle>{{ gestionnaire.email }}</v-list-item-subtitle>
            </v-list-item-content>
          </v-list-item>

          <v-list-item>
            <v-list-item-content>
              <v-list-item-title class="font-weight-bold">ID:</v-list-item-title>
              <v-list-item-subtitle>{{ gestionnaire.id }}</v-list-item-subtitle>
            </v-list-item-content>
          </v-list-item>

          <v-list-item v-if="gestionnaire.date_creation">
            <v-list-item-content>
              <v-list-item-title class="font-weight-bold">Date de création:</v-list-item-title>
              <v-list-item-subtitle>{{ formatDate(gestionnaire.date_creation) }}</v-list-item-subtitle>
            </v-list-item-content>
          </v-list-item>
        </v-list>
      </v-card-text>

    </v-card>

    <v-card v-else-if="!loading && !error" class="pa-4 text-center" elevation="2">
      <v-card-text>
        <p>Gestionnaire non trouvé.</p>
        <v-btn color="secondary" text @click="goBack">
          Retour à la liste
        </v-btn>
      </v-card-text>
    </v-card>
  </v-container>
</template>

<script>
import api from '@/services/Api'; // Your API service
import ErrorMessage from '@/components/common/ErrorMessage.vue';

export default {
  name: 'GestionnaireDetail',
  components: {
    ErrorMessage
  },
  props: {
    id: {
      type: [String, Number],
      required: true
    }
  },
  data() {
    return {
      gestionnaire: null,
      loading: false,
      error: null
    };
  },
  watch: {
    id: {
      immediate: true,
      handler(newId) {
        if (newId) {
          this.fetchGestionnaireDetail(newId);
        }
      }
    }
  },
  methods: {
    async fetchGestionnaireDetail(id) {
      this.loading = true;
      this.error = null;
      this.gestionnaire = null;

      try {
        const response = await api.getGestionnaireById(id);
        console.log("API Response Data for Detail:", response.data);

        if (response.data && response.data.gestionnaire) {
           this.gestionnaire = response.data.gestionnaire;
        } else if (response.data && response.data.id) {
           this.gestionnaire = response.data;
        } else {
            this.error = 'Structure de données inattendue de l\'API.';
            this.gestionnaire = null;
        }
      } catch (err) {
        console.error("Erreur lors du chargement des détails du gestionnaire:", err);
        if (err.response) {
          if (err.response.status === 404) {
            this.error = 'Gestionnaire non trouvé.';
          } else if (err.response.data && err.response.data.message) {
            this.error = err.response.data.message;
          } else {
            this.error = 'Une erreur est survenue lors du chargement des détails.';
          }
        } else {
          this.error = 'Impossible de se connecter au serveur.';
        }
        this.gestionnaire = null;
      } finally {
        this.loading = false;
      }
    },
    formatDate(dateString) {
      if (!dateString) return 'N/A';
      try {
        const date = new Date(dateString);
        if (isNaN(date.getTime())) {
          return 'Date invalide';
        }
        const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
        return date.toLocaleDateString('fr-FR', options);
      } catch (e) {
        console.error("Error formatting date:", e);
        return 'Date invalide';
      }
    },
    goBack() {
      this.$router.go(-1);
    }
  }
};
</script>

<style scoped>
.gestionnaire-detail-container {
  max-width: 800px; 
}

.detail-card {
  border-radius: 12px;
}

</style>