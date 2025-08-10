<template>
  <v-card class="gestionnaire-card" outlined hover>
    <v-card-title class="d-flex justify-space-between align-center pb-2">
      <h3 class="text-h6 text-primary">{{ gestionnaire.prenom }} {{ gestionnaire.nom }}</h3>
      <v-spacer></v-spacer>
      </v-card-title>

    <v-card-text>
      <div class="info">
        <p class="mb-1 text-body-2">
          Email: {{ gestionnaire.email }}
        </p>
        <p v-if="gestionnaire.date_creation" class="mb-0 text-body-2">
          Créé le: {{ formatDate(gestionnaire.date_creation) }}
        </p>
      </div>
    </v-card-text>

    <v-card-actions class="d-flex justify-end pt-0">
      <v-btn
        small
        text
        color="info"
        @click="$emit('view-detail', gestionnaire.id)"
        class="text-capitalize"
      >
        <v-icon left>mdi-information-outline</v-icon> Détails
      </v-btn>
      <v-btn
        small
        text
        color="warning"
        @click="$emit('edit', gestionnaire)"
        class="text-capitalize"
      >
        <v-icon left>mdi-pencil</v-icon> Modifier
      </v-btn>
      <v-btn
        small
        text
        color="error"
        @click="$emit('delete', gestionnaire.id)"
        class="text-capitalize"
      >
        <v-icon left>mdi-delete</v-icon> Supprimer
      </v-btn>
    </v-card-actions>
  </v-card>
</template>

<script>
export default {
  name: 'GestionnaireCard',
  props: {
    gestionnaire: {
      type: Object,
      required: true
    }
  },
  methods: {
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
    }
  }
};
</script>

<style scoped>
.gestionnaire-card {
  height: 100%; 
  display: flex;
  flex-direction: column; 
}

</style>