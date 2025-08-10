<template>
  <v-card class="mx-auto" elevation="2">
    <v-card-title class="pb-0">
      <div class="text-h6">{{ ouvrier.prenom }} {{ ouvrier.nom }}</div>
    </v-card-title>

    <v-card-text class="pt-2 pb-0">
      <p class="mb-1">Email: {{ ouvrier.email }}</p>
      <p class="mb-1" v-if="ouvrier.telephone">Tel: {{ ouvrier.telephone }}</p>
      <p class="mb-0" v-if="ouvrier.gestionnaire_id">Gestionnaire ID: {{ ouvrier.gestionnaire_id }}</p>
    </v-card-text>

    <v-card-actions class="d-flex justify-end">
      <v-btn
        small
        text
        color="info"
        @click="$emit('view-detail', ouvrier.id)"
        class="text-capitalize"
      >
        <v-icon left>mdi-information-outline</v-icon> Détails
      </v-btn>
      <v-btn
        small
        text
        color="warning"
        @click="$emit('edit', ouvrier)"
        class="text-capitalize"
      >
        <v-icon left>mdi-pencil</v-icon> Modifier
      </v-btn>
      <v-btn
        small
        text
        color="error"
        @click="$emit('delete', ouvrier.id)"
        class="text-capitalize"
      >
        <v-icon left>mdi-delete</v-icon> Supprimer
      </v-btn>
    </v-card-actions>
  </v-card>
</template>

<script>
export default {
  name: 'OuvrierCard',
  props: {
    ouvrier: {
      type: Object,
      required: true
    }
  }
};
</script>

<style scoped>

</style>