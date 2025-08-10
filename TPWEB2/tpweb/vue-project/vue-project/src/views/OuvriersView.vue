<template>
  <v-container class="ouvriers-view-container">
    <h1 class="text-h6 mb-6">Gestion des Ouvriers</h1>

    <LoadingSpinner v-if="loading" message="Chargement des ouvriers..." />
    <ErrorMessage :message="error" />

    <v-card class="mb-6 pa-4" elevation="2">
      <v-card-title class="d-flex justify-center">
        <v-btn color="primary" @click="openAddFormDialog">
          Ajouter un nouvel ouvrier
        </v-btn>
      </v-card-title>
    </v-card>

    <v-card class="list-section pa-4" elevation="2">
      <v-card-title class="text-h6">
        Liste des Ouvriers ({{ ouvriers.length }})
      </v-card-title>
      <v-card-text>
        <p v-if="!loading && !ouvriers.length && !error">Aucun ouvrier trouvé.</p>
        <v-row v-else>
          <v-col
            v-for="ouvrier in ouvriers"
            :key="ouvrier.id"
            cols="12"
            sm="6"
            md="4"
            lg="3"
          >
            <OuvrierCard
              :ouvrier="ouvrier"
              @edit="openEditFormDialog"
              @delete="confirmDeleteOuvrier"
              @view-detail="navigateToOuvrierDetail"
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
          <FormOuvrier
            :initial-data="selectedOuvrier"
            :gestionnaires="gestionnairesForSelect"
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
          Êtes-vous sûr de vouloir supprimer cet ouvrier ? Cette action est irréversible.
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="grey lighten-1" text @click="cancelDelete">No</v-btn>
          <v-btn color="red darken-1" text @click="deleteOuvrier">Yes</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-container>
</template>

<script>
import api from '@/services/Api';
import OuvrierCard from '@/components/ouvriers/OuvrierCard.vue';
import FormOuvrier from '@/components/ouvriers/FormOuvrier.vue'; 
import LoadingSpinner from '@/components/common/LoadingSpinner.vue';
import ErrorMessage from '@/components/common/ErrorMessage.vue';
export default {name: 'OuvriersView',components: {OuvrierCard,FormOuvrier,LoadingSpinner,ErrorMessage,},
  data() {
    return {
      ouvriers: [],
      gestionnairesForSelect: [],
      loading: false,
      error: null,

      formDialog: false,       
      dialogTitle: '',          
      selectedOuvrier: null,    

      confirmDialog: false,     
      ouvrierToDeleteId: null,  
    };
  },
  async created() {
    await this.fetchOuvriers();
    await this.fetchGestionnairesForSelect();
  },
  methods: {
    async fetchOuvriers() {
      this.loading = true;
      this.error = null;
      try {
        const response = await api.getAllOuvriers();
        if (response.data && Array.isArray(response.data.records)) {
          this.ouvriers = response.data.records;
        } else if (response.data && response.data.message) {
          this.ouvriers = [];
          console.warn(response.data.message);
        } else {
          this.ouvriers = [];
        }
      } catch (err) {
        console.error("Erreur lors de la récupération des ouvriers:", err);
        this.error = "Impossible de charger les ouvriers. Veuillez réessayer.";
      } finally {
        this.loading = false;
      }
    },
    async fetchGestionnairesForSelect() {
      try {
        const response = await api.getAllGestionnaires();
        if (response.data && Array.isArray(response.data.records)) {
          this.gestionnairesForSelect = response.data.records.map(g => ({
            id: g.id,
            name: `${g.prenom} ${g.nom}`
          }));
        } else {
          this.gestionnairesForSelect = [];
        }
      } catch (err) {
        console.error("Erreur lors de la récupération des gestionnaires pour le select:", err);
        
      }
    },

  
    openAddFormDialog() {
      this.selectedOuvrier = null; 
      this.dialogTitle = 'Ajouter un Nouvel Ouvrier';
      this.formDialog = true;
    },
    openEditFormDialog(ouvrier) {
      this.selectedOuvrier = JSON.parse(JSON.stringify(ouvrier));
      this.dialogTitle = 'Modifier l\'Ouvrier';
      this.formDialog = true;
    },
    closeFormDialog() {
      this.formDialog = false;
      this.selectedOuvrier = null; 
    },
    async handleFormSubmit(ouvrierData) {
      if (ouvrierData.id) {
        await this.updateOuvrier(ouvrierData);
      } else {
        await this.addOuvrier(ouvrierData);
      }
      this.closeFormDialog();
    },

    async addOuvrier(ouvrierData) {
      this.error = null;
      try {
        await api.createOuvrier(ouvrierData);
        alert('Ouvrier ajouté avec succès!'); 
        await this.fetchOuvriers(); 
      } catch (err) {
        console.error("Erreur lors de l'ajout de l'ouvrier:", err);
        this.error = "Impossible d'ajouter l'ouvrier.";
        if (err.response && err.response.data && err.response.data.message) {
          this.error += ` ${err.response.data.message}`;
        }
      }
    },
    async updateOuvrier(ouvrierData) {
      this.error = null;
      try {
        await api.updateOuvrier(ouvrierData.id, ouvrierData);
        alert('Ouvrier mis à jour avec succès!'); 
        await this.fetchOuvriers();
      } catch (err) {
        console.error("Erreur lors de la mise à jour de l'ouvrier:", err);
        this.error = "Impossible de mettre à jour l'ouvrier.";
        if (err.response && err.response.data && err.response.data.message) {
          this.error += ` ${err.response.data.message}`;
        }
      }
    },

    
    confirmDeleteOuvrier(id) {
      this.ouvrierToDeleteId = id;
      this.confirmDialog = true;
    },
    async deleteOuvrier() {
      this.error = null;
      try {
        await api.deleteOuvrier(this.ouvrierToDeleteId);
        alert('Ouvrier supprimé avec succès!'); 
        await this.fetchOuvriers();
      } catch (err) {
        console.error("Erreur lors de la suppression de l'ouvrier:", err);
        this.error = "Impossible de supprimer l'ouvrier.";
        if (err.response && err.response.data && err.response.data.message) {
          this.error += ` ${err.response.data.message}`;
        }
      } finally {
        this.confirmDialog = false;
        this.ouvrierToDeleteId = null;
      }
    },
    cancelDelete() {
      this.confirmDialog = false;
      this.ouvrierToDeleteId = null;
    },
    navigateToOuvrierDetail(id) {
      this.$router.push({ name: 'OuvrierDetail', params: { id } });
    }
  }
};
</script>

<style scoped>
.ouvriers-view-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}


.v-card.mb-6, .v-card.list-section {
  border-radius: 8px; 
}
</style>