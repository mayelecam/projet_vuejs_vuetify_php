<template>
  <v-container class="detail-container">
    <v-row class="mb-2">
      <v-col cols="auto">
        <h1 class="text-h6">Détails de la Tâche</h1>
      </v-col>
      <v-spacer></v-spacer> <v-col cols="auto">
        <v-btn text color="primary" @click="$router.back()">
          <v-icon left>mdi-arrow-left</v-icon>
          Retour aux Tâches
        </v-btn>
      </v-col>
    </v-row>

    <LoadingSpinner v-if="loading" message="Chargement des détails..." />
    <ErrorMessage :message="error" />

    <LoadingSpinner v-if="loading" message="Chargement des détails..." />
    <ErrorMessage :message="error" />

    <v-card v-if="tache && !loading" class="detail-card pa-6" elevation="4">
      <v-card-title class="text-h5 font-weight-bold pb-2">
        {{ tache.titre }}
      </v-card-title>
      <v-card-text>
        <p v-if="tache.description" class="text-body-2 mb-1">
          Description: {{ tache.description }}
        </p>
        <p class="text-body-2 mb-1">
          Statut:
          <v-chip
            :color="getStatusColor(tache.statut)"
            density="compact"
            label
            class="ml-2"
          >{{ tache.statut }}</v-chip>
        </p>
        <p class="text-body-2 mb-1">
           Priorité:
          <v-chip
            :color="getPriorityColor(tache.priorite)"
            density="compact"
            label
            class="ml-2"
          >{{ tache.priorite }}</v-chip>
        </p>
        <p v-if="tache.date_creation" class="text-body-2 mb-1">
          Date de création: {{ formatDate(tache.date_creation) }}
        </p>
        <p v-if="tache.date_due" class="text-body-2 mb-1">
          Date d'échéance: {{ formatDate(tache.date_due) }}
        </p>

        <v-divider class="my-4"></v-divider>

        <p class="text-body-2 mb-1">
          Créée par:
          <span v-if="manager && manager.prenom && manager.nom" class="ml-1">
            {{ manager.prenom }} {{ manager.nom }} (ID: {{ manager.id }})
          </span>
          <span v-else-if="tache.gestionnaire_id && !manager" class="ml-1 text-grey-darken-1">Chargement...</span>
          <span v-else class="ml-1 text-grey-darken-1">Inconnu</span>
        </p>
        <p class="text-body-2 mb-1">
          Assignée à:
          <span v-if="ouvrier && ouvrier.prenom && ouvrier.nom" class="ml-1">
            {{ ouvrier.prenom }} {{ ouvrier.nom }} (ID: {{ ouvrier.id }})
          </span>
          <span v-else-if="tache.ouvrier_id && !ouvrier" class="ml-1 text-grey-darken-1">Chargement...</span>
          <span v-else class="ml-1 text-grey-darken-1">Non assigné</span>
        </p>


        <v-divider class="my-4"></v-divider>

        <div class="d-flex flex-wrap justify-center ga-4 mt-6">
          <v-btn color="warning" variant="elevated" @click="openEditDialog">
            <v-icon start>mdi-pencil</v-icon>
            Modifier la Tâche
          </v-btn>
          <v-btn color="error" variant="elevated" @click="confirmDeleteTache">
            <v-icon start>mdi-delete</v-icon>
            Supprimer la Tâche
          </v-btn>
        </div>

        <div class="section-actions mt-8">
          <h3 class="text-h6 mb-4">Actions Rapides</h3>

          <v-row dense justify="center" align="center" class="mb-4">
            <v-col cols="12" md="auto" class="text-md-right">
              <label class="font-weight-medium text-body-1">Changer le statut:</label>
            </v-col>
            <v-col cols="12" md="4">
              <v-select
                v-model="newStatus"
                :items="['En attente', 'En cours', 'Terminée', 'Annulée']"
                label="Statut"
                variant="outlined"
                density="compact"
                hide-details
              ></v-select>
            </v-col>
            <v-col cols="12" md="auto">
              <v-btn color="primary" variant="elevated" @click="updateStatus">
                Mettre à jour statut
              </v-btn>
            </v-col>
          </v-row>

          <v-row dense justify="center" align="center">
            <v-col cols="12" md="auto" class="text-md-right">
              <label class="font-weight-medium text-body-1">Assigner Ouvrier:</label>
            </v-col>
            <v-col cols="12" md="4">
              <v-select
                v-model="newOuvrierId"
                :items="ouvriersForSelect"
                item-title="name"
                item-value="id"
                label="Sélectionner un ouvrier"
                variant="outlined"
                density="compact"
                hide-details
                clearable
              ></v-select>
            </v-col>
            <v-col cols="12" md="auto">
              <v-btn color="primary" variant="elevated" @click="assignWorker">
                Assigner
              </v-btn>
            </v-col>
          </v-row>
        </div>
      </v-card-text>
    </v-card>
    <p v-else-if="!loading && !tache && !error" class="text-center text-h6 text-grey-darken-1 mt-8">Tâche non trouvée.</p>

    <v-dialog v-model="showEditModal" max-width="600px">
      <v-card>
        <v-card-title class="text-h5 d-flex justify-space-between align-center">
          <span>Modifier la Tâche</span>
          <v-btn icon="mdi-close" variant="text" @click="showEditModal = false"></v-btn>
        </v-card-title>
        <v-card-text class="pt-4">
          <FormTache
            :initial-data="tache"
            :gestionnaires="gestionnairesForSelect"
            :ouvriers="ouvriersForSelect"
            @submit-form="updateTacheAndCloseDialog"
            @cancel="showEditModal = false"
          />
        </v-card-text>
      </v-card>
    </v-dialog>

    <v-dialog v-model="isConfirmModalVisible" max-width="500px">
      <v-card>
        <v-card-title class="text-h5">Confirmation de suppression</v-card-title>
        <v-card-text>
          Êtes-vous sûr de vouloir supprimer cette tâche ? Cette action est irréversible.
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="grey-lighten-1" variant="text" @click="cancelDelete">Annuler</v-btn>
          <v-btn color="red-darken-1" variant="text" @click="deleteTache">Supprimer</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-container>
</template>

<script>
import api from '@/services/Api';
import LoadingSpinner from '@/components/common/LoadingSpinner.vue';
import ErrorMessage from '@/components/common/ErrorMessage.vue';
import FormTache from '@/components/taches/FormTache.vue';

export default {
  name: 'TacheDetail',
  components: {
    LoadingSpinner,
    ErrorMessage,
    FormTache,
  },
  props: {
    id: {
      type: [String, Number],
      required: true
    }
  },
  data() {
    return {
      tache: null,
      manager: null, 
      ouvrier: null, 
      gestionnairesForSelect: [], 
      ouvriersForSelect: [],     
      loading: false,
      error: null,
      showEditModal: false,
      isConfirmModalVisible: false,
      newStatus: '',
      newOuvrierId: null, 
    };
  },
  watch: {
    id: {
      immediate: true,
      handler(newId) {
        if (newId) {
          this.fetchTacheDetails(newId);
          this.fetchManagerForTask(newId);
          this.fetchAssignedWorkerForTask(newId);
          this.fetchEntitiesForSelects();
        }
      }
    },
    tache: {
      handler(newTache) {
        if (newTache) {
          this.newStatus = newTache.statut;
          this.newOuvrierId = newTache.ouvrier_id ? Number(newTache.ouvrier_id) : null;
        }
      },
      deep: true,
    }
  },
  methods: {
    async fetchTacheDetails(id) {
      this.loading = true;
      this.error = null;
      this.tache = null; 
      try {
        const response = await api.getTacheById(id);
        console.log("API Response Data for Tache Detail (ID:", id, "):", response.data);
        let fetchedTache = null;
        if (response.data && response.data.id) { 
          fetchedTache = response.data;
        } else if (response.data.tache && response.data.tache.id) { 
          fetchedTache = response.data.tache;
        } else if (response.data.data && response.data.data.id) { 
          fetchedTache = response.data.data;
        }

        if (fetchedTache) {
          this.tache = fetchedTache;
          this.newStatus = this.tache.statut;
          this.newOuvrierId = this.tache.ouvrier_id ? Number(this.tache.ouvrier_id) : null;
        } else {
          this.error = "Tâche non trouvée. Structure de données API inattendue ou ID non valide.";
        }

      } catch (err) {
        console.error("Erreur lors de la récupération des détails de la tâche:", err);
        this.tache = null; 
        if (err.response) {
          if (err.response.status === 404) {
            this.error = "Tâche introuvable. (ID non valide ou supprimé)";
          } else if (err.response.data && err.response.data.message) {
            this.error = `Impossible de charger les détails de la tâche: ${err.response.data.message}`;
          } else {
            this.error = 'Une erreur est survenue lors du chargement des détails de la tâche.';
          }
        } else {
          this.error = 'Impossible de se connecter au serveur API. Vérifiez votre connexion.';
        }
      } finally {
        this.loading = false;
      }
    },
    async fetchManagerForTask(id) {
      this.manager = null; 
      try {
        const response = await api.getGestionnaireByTache(id);
        console.log("API Response Data for Manager of Tache (ID:", id, "):", response.data);
        if (response.data && response.data.id) { 
          this.manager = response.data;
        } else if (response.data.gestionnaire && response.data.gestionnaire.id) { 
            this.manager = response.data.gestionnaire;
        }
      } catch (err) {
        if (err.response && err.response.status === 404) {
          console.warn(`Gestionnaire pour la tâche ${id} non trouvé (peut-être supprimé ou ID incorrect).`);
        } else {
          console.error("Erreur lors de la récupération du gestionnaire de la tâche:", err);
        }
        this.manager = null;
      }
    },
    async fetchAssignedWorkerForTask(id) {
      this.ouvrier = null; 
      try {
        const response = await api.getOuvrierByTache(id);
        console.log("API Response Data for Assigned Worker of Tache (ID:", id, "):", response.data);
        if (response.data && response.data.id) { 
          this.ouvrier = response.data;
        } else {
          console.log("No ouvrier assigned or found for task (API returned a message/no data):", response.data.message);
        }
      } catch (err) {
        if (err.response && err.response.status === 404) {
          console.warn(`Ouvrier pour la tâche ${id} non trouvé (non assigné ou ID incorrect).`);
        } else {
          console.error("Erreur lors de la récupération de l'ouvrier assigné à la tâche:", err);
        }
        this.ouvrier = null; 
      }
    },

    async fetchEntitiesForSelects() {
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
        }

        if (ouvriersRes.data && Array.isArray(ouvriersRes.data.records)) {
          this.ouvriersForSelect = [{ id: null, name: 'Non assigné' }, ...ouvriersRes.data.records.map(o => ({
            id: o.id,
            name: `${o.prenom} ${o.nom}`
          }))];
        }
      } catch (err) {
        console.error("Erreur lors du chargement des gestionnaires/ouvriers pour les selects:", err);
      }
    },
    formatDate(dateString) {
      if (!dateString) return 'N/A';
      const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
      try {
        return new Date(dateString).toLocaleDateString('fr-FR', options);
      } catch (e) {
        console.error("Erreur de formatage de date:", dateString, e);
        return 'Date invalide';
      }
    },
    getStatusColor(status) {
      switch (status) {
        case 'Terminée': return 'success';
        case 'En cours': return 'info';
        case 'En attente': return 'warning';
        case 'Annulée': return 'error';
        default: return 'grey';
      }
    },
    getPriorityColor(priority) {
      switch (priority) {
        case 'Basse': return 'success';
        case 'Moyenne': return 'info';
        case 'Haute': return 'warning';
        case 'Critique': return 'error';
        default: return 'grey';
      }
    },
    openEditDialog() {
      this.showEditModal = true;
    },
    async updateTacheAndCloseDialog(tacheData) {
      this.error = null;
      try {
        const dataToSend = { ...tacheData, id: this.id };
        await api.updateTache(dataToSend.id, dataToSend);
        alert('Tâche mise à jour avec succès!');
        this.showEditModal = false;
        await this.fetchTacheDetails(this.id);
        await this.fetchManagerForTask(this.id);
        await this.fetchAssignedWorkerForTask(this.id);
      } catch (err) {
        console.error("Erreur lors de la mise à jour de la tâche:", err);
        this.error = "Impossible de mettre à jour la tâche.";
        if (err.response && err.response.data && err.response.data.message) {
          this.error += ` ${err.response.data.message}`;
        }
      }
    },
    async updateStatus() {
      this.error = null;
      if (!this.tache || !this.tache.id || !this.newStatus) {
        this.error = "Impossible de mettre à jour le statut: données manquantes ou statut non sélectionné.";
        return;
      }
      try {
        const updatedTache = { ...this.tache, statut: this.newStatus };

        delete updatedTache.gestionnaire_nom_complet;
        delete updatedTache.ouvrier_nom_complet;

        await api.updateTache(this.id, updatedTache);
        alert('Statut de la tâche mis à jour avec succès!');
        await this.fetchTacheDetails(this.id); 
      } catch (err) {
        console.error("Erreur lors de la mise à jour du statut:", err);
        this.error = "Impossible de mettre à jour le statut.";
        if (err.response && err.response.data && err.response.data.message) {
          this.error += ` ${err.response.data.message}`;
        }
      }
    },
    async assignWorker() {
      this.error = null;
      if (!this.tache || !this.tache.id) {
        this.error = "Impossible d'assigner l'ouvrier: données de tâche manquantes.";
        return;
      }
      try {
        const updatedTache = { ...this.tache, ouvrier_id: this.newOuvrierId };
        delete updatedTache.gestionnaire_nom_complet;
        delete updatedTache.ouvrier_nom_complet;

        await api.updateTache(this.id, updatedTache);
        alert('Ouvrier assigné/désassigné avec succès!');
        await this.fetchTacheDetails(this.id); 
        await this.fetchAssignedWorkerForTask(this.id); 
      } catch (err) {
        console.error("Erreur lors de l'assignation de l'ouvrier:", err);
        this.error = "Impossible d'assigner l'ouvrier.";
        if (err.response && err.response.data && err.response.data.message) {
          this.error += ` ${err.response.data.message}`;
        }
      }
    },
    confirmDeleteTache() {
      this.isConfirmModalVisible = true;
    },
    async deleteTache() {
      this.error = null;
      try {
        await api.deleteTache(this.id);
        alert('Tâche supprimée avec succès!');
        this.$router.push('/taches'); 
      } catch (err) {
        console.error("Erreur lors de la suppression de la tâche:", err);
        this.error = "Impossible de supprimer la tâche.";
        if (err.response && err.response.data && err.response.data.message) {
          this.error += ` ${err.response.data.message}`;
        }
      } finally {
        this.isConfirmModalVisible = false;
      }
    },
    cancelDelete() {
      this.isConfirmModalVisible = false;
    }
  }
};
</script>

<style scoped>

.detail-container {
  max-width: 900px;
  margin-top: 20px;
}

.detail-card {
  border-radius: 12px;
}

.text-body-1 strong {
  font-weight: 600 !important; 
  color: #212121;
}

.section-actions .v-row .v-col.text-md-right label {
  line-height: 40px; 
}
</style>