<template>
  <v-container fluid class="pa-2 ma-2 ">
    <h1 class="text-h6  mb-6">Gestion des Gestionnaires</h1>

    <LoadingSpinner v-if="loading" message="Chargement des gestionnaires..." />
    <ErrorMessage :message="error" />

    <v-card class="mb-6 pa-4">
      <v-card-title class="d-flex justify-center">
        <v-btn color="primary" @click="openAddFormDialog">
          Ajouter un gestionnaire
        </v-btn>
      </v-card-title>
    </v-card>

    <v-card class="list-section pa-4">
      <v-card-title class="text-h6">
        Liste des Gestionnaires ({{ gestionnaires.length }})
      </v-card-title>
      <v-card-text>
        <p v-if="!loading && !gestionnaires.length && !error">Aucun gestionnaire trouvé.</p>
        <v-row v-else>
          <v-col
            v-for="gestionnaire in gestionnaires"
            :key="gestionnaire.id"
            cols="12"
            sm="6"
            md="4"
            lg="3"
          >
            <GestionnaireCard
              :gestionnaire="gestionnaire"
              @edit="openEditFormDialog"
              @delete="confirmDeleteGestionnaire"
              @view-detail="navigateToGestionnaireDetail"
            />
          </v-col>
        </v-row>
      </v-card-text>
    </v-card>

    <v-dialog v-model="formDialog" max-width="600px">
      <v-card>
        <v-card-title class="text-h5 d-flex justify-space-between align-center">
          <span>{{ dialogTitle }}</span>
          <v-btn icon @click="closeFormDialog">
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-card-text>
          <FormGestionnaire
            :initial-data="selectedGestionnaire"
            @submit-form="handleFormSubmit"
            @cancel="closeFormDialog"
          />
        </v-card-text>
      </v-card>
    </v-dialog>

    <v-dialog v-model="confirmDialog" max-width="500px">
      <v-card>
        <v-card-title class="text-h5">Warning</v-card-title>
        <v-card-text>
          Êtes-vous sûr de vouloir supprimer ce gestionnaire ? Cette action est irréversible.
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="grey lighten-1" text @click="cancelDelete">No</v-btn>
          <v-btn color="red darken-1" text @click="deleteGestionnaire">Yes</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-container>
</template>

<script>
import api from '@/services/Api';
import GestionnaireCard from '@/components/gestionnaires/GestionnaireCard.vue';
import FormGestionnaire from '@/components/gestionnaires/FormGestionnaire.vue';
import LoadingSpinner from '@/components/common/LoadingSpinner.vue';
import ErrorMessage from '@/components/common/ErrorMessage.vue';

export default {
  name: 'GestionnairesView',
  components: {GestionnaireCard,FormGestionnaire, LoadingSpinner,ErrorMessage},
  data() {
    return {
      gestionnaires: [],
      loading: false,
      error: null,

      formDialog: false, 
      dialogTitle: '', 
      selectedGestionnaire: null, 

      confirmDialog: false, 
      gestionnaireToDeleteId: null, 
    };
  },
  async created() {
    await this.fetchGestionnaires();
  },
  methods: {
    async fetchGestionnaires() {
      this.loading = true;
      this.error = null;
      try {
        const response = await api.getAllGestionnaires();
        console.log("API Response for Gestionnaires List:", response.data);

        if (response.data && Array.isArray(response.data.records)) {
          this.gestionnaires = response.data.records;
        } else if (response.data && response.data.message) {
          this.gestionnaires = [];
          console.warn("API returned a message instead of records:", response.data.message);
        } else {
          this.gestionnaires = [];
          console.warn("API returned unexpected data structure for gestionnaires list:", response.data);
        }
      } catch (err) {
        console.error("Error fetching managers:", err);
        this.error = "Impossible de charger les gestionnaires. Veuillez réessayer.";
        if (err.response) {
          console.error("API Error Response Data:", err.response.data);
          console.error("API Error Status:", err.response.status);
          if (err.response.data && err.response.data.message) {
            this.error += ` ${err.response.data.message}`;
          }
        } else {
          this.error = 'Impossible de se connecter au serveur API. Vérifiez votre connexion.';
        }
      } finally {
        this.loading = false;
      }
    },

    
    openAddFormDialog() {
      this.selectedGestionnaire = null; 
      this.dialogTitle = 'Ajouter un Gestionnaire';
      this.formDialog = true;
    },
    openEditFormDialog(gestionnaire) {
      this.selectedGestionnaire = { ...gestionnaire };
      this.dialogTitle = 'Modifier le Gestionnaire';
      this.formDialog = true;
    },
    closeFormDialog() {
      this.formDialog = false;
      this.selectedGestionnaire = null; 
    },

  
    async handleFormSubmit(gestionnaireData) {
      if (gestionnaireData.id) {
        await this.updateGestionnaire(gestionnaireData);
      } else {
        await this.addGestionnaire(gestionnaireData);
      }
      this.closeFormDialog(); 
    },

    async addGestionnaire(gestionnaireData) {
      this.error = null;
      try {
        await api.createGestionnaire(gestionnaireData);
        alert('Gestionnaire ajouté avec succès!');
        await this.fetchGestionnaires(); 
      } catch (err) {
        console.error("Erreur lors de l'ajout du gestionnaire:", err);
        this.error = "Impossible d'ajouter le gestionnaire.";
        if (err.response && err.response.data && err.response.data.message) {
          this.error += ` ${err.response.data.message}`;
        }
      }
    },
    async updateGestionnaire(gestionnaireData) {
      this.error = null;
      try {
        await api.updateGestionnaire(gestionnaireData.id, gestionnaireData);
        alert('Gestionnaire mis à jour avec succès!');
        await this.fetchGestionnaires(); // Reload the list
      } catch (err) {
        console.error("Erreur lors de la mise à jour du gestionnaire:", err);
        this.error = "Impossible de mettre à jour le gestionnaire.";
        if (err.response && err.response.data && err.response.data.message) {
          this.error += ` ${err.response.data.message}`;
        }
      }
    },

    confirmDeleteGestionnaire(id) {
      this.gestionnaireToDeleteId = id;
      this.confirmDialog = true;
    },
    async deleteGestionnaire() {
      this.error = null;
      try {
        await api.deleteGestionnaire(this.gestionnaireToDeleteId);
        alert('Gestionnaire supprimé avec succès!');
        await this.fetchGestionnaires();
      } catch (err) {
        console.error("Erreur lors de la suppression du gestionnaire:", err);
        this.error = "Impossible de supprimer le gestionnaire.";
        if (err.response && err.response.data && err.response.data.message) {
          this.error += ` ${err.response.data.message}`;
        }
      } finally {
        this.confirmDialog = false;
        this.gestionnaireToDeleteId = null;
      }
    },
    cancelDelete() {
      this.confirmDialog = false;
      this.gestionnaireToDeleteId = null;
    },
    navigateToGestionnaireDetail(id) {
      this.$router.push({ name: 'GestionnaireDetail', params: { id } });
    }
  }
};
</script>

<style scoped>

</style>