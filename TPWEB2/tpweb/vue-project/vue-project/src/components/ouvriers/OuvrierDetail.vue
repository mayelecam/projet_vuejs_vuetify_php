<template>
  <v-container >
    <v-row class="mb-2">
      <v-col cols="auto">
        <h1 class="text-h6">Détails de l'Ouvrier</h1>
      </v-col>
      <v-spacer></v-spacer> <v-col cols="auto">
        <v-btn text color="primary" @click="$router.back()">
          <v-icon left>mdi-arrow-left</v-icon>
          Retour aux Ouvriers
        </v-btn>
      </v-col>
    </v-row>

    <LoadingSpinner v-if="loading" message="Chargement des détails..." />
    <ErrorMessage :message="error" />

    <v-card v-if="ouvrier && !loading" elevation="4" class="detail-card mb-6">
      <v-card-title class="text-h5 pb-2">
        {{ ouvrier.prenom }} {{ ouvrier.nom }}
      </v-card-title>
      <v-card-text class="text-on-surface"> <p class="mb-1"><strong>Email:</strong> {{ ouvrier.email }}</p>
        <p class="mb-1" v-if="ouvrier.telephone"><strong>Téléphone:</strong> {{ ouvrier.telephone }}</p>
        <p class="mb-1" v-if="ouvrier.date_embauche"><strong>Date d'embauche:</strong> {{ formatDate(ouvrier.date_embauche) }}</p>
        <p class="mb-0">
          <strong>Gestionnaire:</strong>
          <span v-if="manager">{{ manager.prenom }} {{ manager.nom }} (ID: {{ manager.id }})</span>
          <span v-else>Non assigné</span>
        </p>
      </v-card-text>

      <v-divider class="my-4"></v-divider>

      <v-card-actions class="d-flex justify-center flex-wrap">
        <v-btn color="warning" class="ma-2" @click="openEditFormDialog">
          <v-icon start>mdi-pencil</v-icon>
          Modifier l'Ouvrier
        </v-btn>
        <v-btn color="error" class="ma-2" @click="confirmDeleteOuvrier">
          <v-icon start>mdi-delete</v-icon>
          Supprimer l'Ouvrier
        </v-btn>
        <v-btn color="success" class="ma-2" @click="openAssignManagerDialog">
          <v-icon start>mdi-account-tie</v-icon>
          {{ manager ? 'Changer de Gestionnaire' : 'Assigner un Gestionnaire' }}
        </v-btn>
      </v-card-actions>

      <v-divider class="my-4"></v-divider>

      <v-card-title class="text-h6 pb-2">
        Tâches assignées ({{ taches.length }})
      </v-card-title>
      <v-card-text class="text-on-surface"> <LoadingSpinner v-if="loadingTaches" />
        <ErrorMessage :message="tachesError" />
        <v-list dense v-if="taches.length">
          <v-list-item v-for="tache in taches" :key="tache.id" :to="{ name: 'TacheDetail', params: { id: tache.id } }">
            <v-list-item-content>
              <v-list-item-title>{{ tache.titre }}</v-list-item-title>
              <v-list-item-subtitle>Statut: {{ tache.statut }}</v-list-item-subtitle>
            </v-list-item-content>
          </v-list-item>
        </v-list>
        <p v-else-if="!loadingTaches">Aucune tâche assignée à cet ouvrier.</p>
      </v-card-text>
    </v-card>
    <p v-else-if="!loading && !ouvrier && !error" class="text-center text-body-1 text-grey-darken-1">Ouvrier non trouvé.</p>

    <v-dialog v-model="formDialog" max-width="600px">
      <v-card>
        <v-card-title class="text-h5 d-flex justify-space-between align-center">
          <span>Modifier l'Ouvrier</span>
          <v-btn icon @click="closeFormDialog" variant="text">
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-card-text class="pt-4">
          <FormOuvrier
            :initial-data="selectedOuvrier"
            :gestionnaires="gestionnairesForSelect"
            @submit-form="updateOuvrier"
            @cancel="closeFormDialog"
          />
        </v-card-text>
      </v-card>
    </v-dialog>

    <v-dialog v-model="assignManagerDialog" max-width="500px">
      <v-card>
        <v-card-title class="text-h5 d-flex justify-space-between align-center">
          <span>{{ manager ? 'Changer le Gestionnaire' : 'Assigner un Gestionnaire' }}</span>
          <v-btn icon @click="closeAssignManagerDialog" variant="text">
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-card-text class="pt-4">
          <ErrorMessage :message="assignManagerError" />
          <v-select
            label="Sélectionner un gestionnaire"
            v-model="newGestionnaireId"
            :items="gestionnairesForSelect"
            item-title="name"
            item-value="id"
            variant="outlined"
            density="compact"
            clearable
            placeholder="Non assigné"
          ></v-select>
        </v-card-text>
        <v-card-actions class="d-flex justify-end">
          <v-btn color="grey-lighten-1" variant="text" @click="closeAssignManagerDialog">Annuler</v-btn>
          <v-btn color="primary" @click="assignManager" variant="elevated">
            {{ manager ? 'Changer' : 'Assigner' }}
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <v-dialog v-model="confirmDeleteDialog" max-width="500px">
      <v-card>
        <v-card-title class="text-h5">Confirmation de suppression</v-card-title>
        <v-card-text>
          Êtes-vous sûr de vouloir supprimer cet ouvrier ? Cette action est irréversible.
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="grey-lighten-1" variant="text" @click="cancelDelete">Annuler</v-btn>
          <v-btn color="red-darken-1" variant="text" @click="deleteOuvrier">Supprimer</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-container>
</template>

<script>
import api from '@/services/Api';
import LoadingSpinner from '@/components/common/LoadingSpinner.vue';
import ErrorMessage from '@/components/common/ErrorMessage.vue';
import FormOuvrier from '@/components/ouvriers/FormOuvrier.vue';
// No longer need to import useTheme or computed for this component if no toggle
// import { useTheme } from 'vuetify';
// import { computed } from 'vue';

export default {
  name: 'OuvrierDetail',
  components: {
    LoadingSpinner,
    ErrorMessage,
    FormOuvrier,
  },
  props: {
    id: {
      type: [String, Number],
      required: true
    }
  },
  
  data() {
    return {
      ouvrier: null,
      manager: null,
      taches: [],
      gestionnairesForSelect: [],
      loading: false,
      loadingTaches: false,
      error: null,
      tachesError: null,

      formDialog: false,
      selectedOuvrier: null,

      assignManagerDialog: false,
      newGestionnaireId: null,
      assignManagerError: null,

      confirmDeleteDialog: false,
      // isDarkMode and toggleTheme are no longer data properties
    };
  },
  watch: {
    id: {
      immediate: true,
      handler(newId) {
        if (newId) {
          this.fetchOuvrierDetails(newId);
          this.fetchManagerOfOuvrier(newId);
          this.fetchTachesByOuvrier(newId);
          this.fetchGestionnairesForSelect();
        }
      }
    }
  },
  methods: {
    async fetchOuvrierDetails(id) {
      this.loading = true;
      this.error = null;
      try {
        const response = await api.getOuvrierById(id);
        console.log("API Response Data for Ouvrier Detail (ID:", id, "):", response.data);

        if (response.data) {
          if (response.data.ouvrier) {
            this.ouvrier = response.data.ouvrier;
          } else if (response.data.data && response.data.data.id) {
            this.ouvrier = response.data.data;
          } else if (response.data.id) {
            this.ouvrier = response.data;
          } else {
            this.ouvrier = null;
            this.error = "Ouvrier non trouvé. Structure de données API inattendue.";
          }
        } else {
          this.ouvrier = null;
          this.error = "Ouvrier non trouvé. Réponse API vide.";
        }

        if (this.ouvrier) {
            this.newGestionnaireId = this.ouvrier.gestionnaire_id;
        }

      } catch (err) {
        console.error("Erreur lors de la récupération des détails de l'ouvrier:", err);
        this.ouvrier = null;
        if (err.response) {
          if (err.response.status === 404) {
            this.error = "Ouvrier introuvable. (ID non valide ou supprimé)";
          } else if (err.response.data && err.response.data.message) {
            this.error = `Impossible de charger les détails de l'ouvrier: ${err.response.data.message}`;
          } else {
            this.error = 'Une erreur est survenue lors du chargement des détails de l\'ouvrier.';
          }
        } else {
          this.error = 'Impossible de se connecter au serveur API. Vérifiez votre connexion.';
        }
      } finally {
        this.loading = false;
      }
    },
    async fetchManagerOfOuvrier(id) {
        this.manager = null;
        try {
            const response = await api.getManagerOfOuvrier(id);
            if (response.data) {
              if (response.data.gestionnaire) {
                this.manager = response.data.gestionnaire;
              } else if (response.data.id) {
                this.manager = response.data;
              }
            }
        } catch (err) {
            if (err.response && err.response.status !== 404) {
                console.error("Erreur lors de la récupération du gestionnaire de l'ouvrier:", err);
            }
            this.manager = null;
        }
    },
    async fetchTachesByOuvrier(id) {
      this.loadingTaches = true;
      this.tachesError = null;
      try {
        const response = await api.getTachesByOuvrier(id);
        if (response.data && Array.isArray(response.data.records)) {
          this.taches = response.data.records;
        } else {
          this.taches = [];
        }
      } catch (err) {
        console.error("Erreur lors de la récupération des tâches de l'ouvrier:", err);
        this.tachesError = "Impossible de charger les tâches.";
      } finally {
        this.loadingTaches = false;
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
    formatDate(dateString) {
      if (!dateString) return 'N/A';
      const options = { year: 'numeric', month: 'long', day: 'numeric' };
      return new Date(dateString).toLocaleDateString('fr-FR', options);
    },

    openEditFormDialog() {
      this.selectedOuvrier = this.ouvrier ? JSON.parse(JSON.stringify(this.ouvrier)) : null;
      this.formDialog = true;
    },
    closeFormDialog() {
      this.formDialog = false;
      this.selectedOuvrier = null;
    },
    async updateOuvrier(ouvrierData) {
        this.error = null;
        try {
            await api.updateOuvrier(ouvrierData.id, ouvrierData);
            alert('Ouvrier mis à jour avec succès!');
            this.closeFormDialog();
            await this.fetchOuvrierDetails(this.id);
            await this.fetchManagerOfOuvrier(this.id);
        } catch (err) {
            console.error("Erreur lors de la mise à jour de l'ouvrier:", err);
            this.error = "Impossible de mettre à jour l'ouvrier.";
            if (err.response && err.response.data && err.response.data.message) {
                this.error += ` ${err.response.data.message}`;
            }
        }
    },

    openAssignManagerDialog() {
      this.newGestionnaireId = this.ouvrier ? this.ouvrier.gestionnaire_id : null;
      this.assignManagerDialog = true;
    },
    closeAssignManagerDialog() {
      this.assignManagerDialog = false;
      this.assignManagerError = null;
    },
    async assignManager() {
        this.assignManagerError = null;
        try {
            await api.assignOuvrierToManager(this.id, this.newGestionnaireId);
            alert('Gestionnaire assigné/mis à jour avec succès!');
            this.closeAssignManagerDialog();
            await this.fetchOuvrierDetails(this.id);
            await this.fetchManagerOfOuvrier(this.id);
        } catch (err) {
            console.error("Erreur lors de l'assignation du gestionnaire:", err);
            this.assignManagerError = "Impossible d'assigner le gestionnaire.";
            if (err.response && err.response.data && err.response.data.message) {
                this.assignManagerError += ` ${err.response.data.message}`;
            }
        }
    },

    confirmDeleteOuvrier() {
      this.confirmDeleteDialog = true;
    },
    async deleteOuvrier() {
      this.error = null;
      try {
        await api.deleteOuvrier(this.id);
        alert('Ouvrier supprimé avec succès!');
        this.$router.push('/ouvriers');
      } catch (err) {
        console.error("Erreur lors de la suppression de l'ouvrier:", err);
        this.error = "Impossible de supprimer l'ouvrier.";
        if (err.response && err.response.data && err.response.data.message) {
          this.error += ` ${err.response.data.message}`;
        }
      } finally {
        this.confirmDeleteDialog = false;
      }
    },
    cancelDelete() {
      this.confirmDeleteDialog = false;
    }
  }
};
</script>

<style scoped>

.detail-card {
  border-radius: 12px;
}

.text-body-1 strong {
  font-weight: 600 !important;
}

.v-list-item-title, .v-list-item-subtitle {
  white-space: normal;
}
</style>