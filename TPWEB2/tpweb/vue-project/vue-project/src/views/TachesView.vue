<template>
  <v-container fluid class="taches-view-container">
    <h1 class="text-h6 mb-6">Gestion des Tâches</h1>

    <LoadingSpinner v-if="loading" message="Chargement des tâches..." />
    <ErrorMessage :message="error" />

    <v-card class="mb-6 pa-4" elevation="2">
      <v-card-title class="d-flex justify-center">
        <v-btn color="primary" @click="openAddDialog">
          Ajouter une nouvelle tâche
        </v-btn>
      </v-card-title>
    </v-card>

    <v-card class="list-section mb-8" elevation="2">
      <v-card-title class="text-h6 justify-center">
        Liste des Tâches ({{ taches.length }})
      </v-card-title>
      <v-card-text>
        <p v-if="!loading && !taches.length && !error" class="text-center grey--text text-body-1">
          Aucune tâche trouvée.
        </p>
        <v-list class="taches-list">
          <TacheCard
            v-for="tache in taches"
            :key="tache.id"
            :tache="tache"
            @edit="openEditDialog"
            @delete="confirmDeleteTache"
            @view-detail="navigateToTacheDetail"
          />
        </v-list>
      </v-card-text>
    </v-card>

    <v-dialog v-model="addDialog" max-width="600px">
      <v-card>
        <v-card-title class="text-h5 d-flex justify-space-between align-center">
          <span>Ajouter une nouvelle tâche</span>
          <v-btn icon @click="closeAddDialog" variant="text">
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-card-text class="pt-4">
          <FormTache
            :gestionnaires="gestionnairesForSelect"
            :ouvriers="ouvriersForSelect"
            @submit-form="addTacheAndCloseDialog"
            @cancel="closeAddDialog"
          />
        </v-card-text>
      </v-card>
    </v-dialog>

    <v-dialog v-model="editDialog" max-width="600px">
      <v-card>
        <v-card-title class="text-h5 d-flex justify-space-between align-center">
          <span>Modifier la Tâche</span>
          <v-btn icon @click="closeEditDialog" variant="text">
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-card-text class="pt-4">
          <FormTache
            :initial-data="selectedTache"
            :gestionnaires="gestionnairesForSelect"
            :ouvriers="ouvriersForSelect"
            @submit-form="updateTache"
            @cancel="closeEditDialog"
          />
        </v-card-text>
      </v-card>
    </v-dialog>

    <v-dialog v-model="confirmDeleteDialog" max-width="500px">
      <v-card>
        <v-card-title class="text-h5">Warning</v-card-title>
        <v-card-text>
          Êtes-vous sûr de vouloir supprimer cette tâche ? Cette action est irréversible.
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="grey-lighten-1" variant="text" @click="cancelDelete">No</v-btn>
          <v-btn color="red-darken-1" variant="text" @click="deleteTache">Yes</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-container>
</template>

<script>
import api from '@/services/Api';
import TacheCard from '@/components/taches/TacheCard.vue';
import FormTache from '@/components/taches/FormTache.vue';
import LoadingSpinner from '@/components/common/LoadingSpinner.vue';
import ErrorMessage from '@/components/common/ErrorMessage.vue';

export default {
  name: 'TachesView',
  components: {
    TacheCard,
    FormTache,
    LoadingSpinner,
    ErrorMessage,
  },
  data() {
    return {
      taches: [],
      gestionnairesForSelect: [],
      ouvriersForSelect: [],
      loading: false,
      error: null,

      addDialog: false, 
      editDialog: false,
      selectedTache: null, 
      confirmDeleteDialog: false,
      tacheToDeleteId: null, 
      filterStatus: '',
      filterPriority: ''
    };
  },
  async created() {
    await this.fetchTaches();
    await this.fetchRelatedEntitiesForForms();
  },
  methods: {
    async fetchTaches() {
      this.loading = true;
      this.error = null;
      try {
        let response;
        response = await api.getAllTaches(); 
        
        if (response.data && Array.isArray(response.data.records)) {
          this.taches = response.data.records;
        } else {
          this.taches = response.data; 
          console.warn("API response format for taches might not contain 'records' key or is not an array:", response.data);
        }

      } catch (err) {
        console.error("Erreur lors de la récupération des tâches:", err);
        this.error = "Impossible de charger les tâches. Veuillez réessayer.";
      } finally {
        this.loading = false;
      }
    },
    async fetchRelatedEntitiesForForms() {
      try {
        const [gestionnairesRes, ouvriersRes] = await Promise.all([
          api.getAllGestionnaires(),
          api.getAllOuvriers()
        ]);
        if (gestionnairesRes.data && Array.isArray(gestionnairesRes.data.records)) {
          this.gestionnairesForSelect = gestionnairesRes.data.records.map(g => ({
            id: g.id,
            name: `${g.prenom} ${g.nom}` 
          }));
        } else {
          console.warn("API response for gestionnaires might not contain 'records' key or is not an array:", gestionnairesRes.data);
          this.gestionnairesForSelect = []; 
        }

        if (ouvriersRes.data && Array.isArray(ouvriersRes.data.records)) {
          this.ouvriersForSelect = ouvriersRes.data.records.map(o => ({
            id: o.id,
            name: `${o.prenom} ${o.nom}` 
          }));
        } else {
          console.warn("API response for ouvriers might not contain 'records' key or is not an array:", ouvriersRes.data);
          this.ouvriersForSelect = []; 
        }
      } catch (err) {
        console.error("Erreur lors du chargement des gestionnaires/ouvriers pour les formulaires:", err);
      }
    },

    openAddDialog() {
      this.selectedTache = null; 
      this.addDialog = true;
    },
    closeAddDialog() {
      this.addDialog = false;
      this.error = null; 
    },
    openEditDialog(tache) {
      this.selectedTache = JSON.parse(JSON.stringify(tache)); 
      this.editDialog = true;
    },
    closeEditDialog() {
      this.editDialog = false;
      this.selectedTache = null; 
      this.error = null;
    },
    confirmDeleteTache(id) {
      this.tacheToDeleteId = id;
      this.confirmDeleteDialog = true;
    },
    cancelDelete() {
      this.confirmDeleteDialog = false;
      this.tacheToDeleteId = null;
      this.error = null; 
    },
    
    async addTacheAndCloseDialog(tacheData) {
      this.loading = true;
      this.error = null;
      try {
        console.log("Tentative d'ajout d'une nouvelle tâche:", tacheData);
        const response = await api.createTache(tacheData);
        console.log("Tâche ajoutée avec succès:", response.data);
        alert('Tâche ajoutée avec succès !');
        
        this.closeAddDialog();
        await this.fetchTaches(); 
      } catch (err) {
        console.error("Erreur lors de l'ajout de la tâche:", err);
        this.error = "Impossible d'ajouter la tâche.";
        if (err.response && err.response.data && err.response.data.message) {
          this.error += ` ${err.response.data.message}`;
        }
      } finally {
        this.loading = false; 
      }
    },
    async updateTache(tacheData) {
      this.loading = true; 
      this.error = null;
      try {
        console.log("Tentative de mise à jour de la tâche avec ID:", tacheData.id, "avec les données:", tacheData);
        await api.updateTache(tacheData.id, tacheData);
        console.log("Tâche mise à jour avec succès.");
        alert('Tâche mise à jour avec succès !');
        
        this.closeEditDialog(); 
        await this.fetchTaches(); 
      } catch (err) {
        console.error("Erreur lors de la mise à jour de la tâche:", err);
        this.error = "Impossible de mettre à jour la tâche.";
        if (err.response && err.response.data && err.response.data.message) {
          this.error += ` ${err.response.data.message}`;
        }
      } finally {
        this.loading = false; 
      }
    },
    async deleteTache() {
      this.loading = true; 
      this.error = null;
      try {
        console.log("Tentative de suppression de la tâche avec ID:", this.tacheToDeleteId);
        await api.deleteTache(this.tacheToDeleteId);
        console.log("Tâche supprimée avec succès.");
        alert('Tâche supprimée avec succès!');
        
        this.confirmDeleteDialog = false; 
        this.tacheToDeleteId = null; 
        await this.fetchTaches(); 
      } catch (err) {
        console.error("Erreur lors de la suppression de la tâche:", err);
        this.error = "Impossible de supprimer la tâche.";
        if (err.response && err.response.data && err.response.data.message) {
          this.error += ` ${err.response.data.message}`;
        }
      } finally {
        this.loading = false; 
      }
    },

    navigateToTacheDetail(id) {
      this.$router.push({ name: 'TacheDetail', params: { id } });
    }
  }
};
</script>

<style scoped>
.taches-view-container {
  max-width: 1200px; 
  margin: auto;
  padding: 24px;
}

.list-section {
  margin-top: 24px;
}

.taches-list {
  padding: 0;
}

.v-card-title .v-btn.v-btn--icon {
  margin-right: -12px;
}
</style>