<template>
  <v-card
    class="mb-4 tache-card"
    :class="statusClass"
    elevation="2"
  >
    <v-card-text class="d-flex align-center justify-space-between">
      <div class="info flex-grow-1 mr-4">
        <h3 class="text-h6 mb-1">{{ tache.titre }}</h3>
        <p v-if="tache.description" class="text-body-2 text--secondary mb-1">
          Description: {{ tache.description }}
        </p>
        <p class="text-body-2 mb-1">Statut: <strong class="text--primary">{{ tache.statut }}</strong></p>
        <p class="text-body-2 mb-1">
          Priorité: <span :class="priorityClass">{{ tache.priorite }}</span>
        </p>
        <p v-if="tache.date_due" class="text-body-2 mb-1">
          Date d'échéance: {{ formatDate(tache.date_due) }}
        </p>
        <p v-if="tache.gestionnaire_id" class="text-body-2 mb-1">
          Assigné par Gestionnaire ID: {{ tache.gestionnaire_id }}
        </p>
        <p v-if="tache.ouvrier_id" class="text-body-2">
          Assigné à Ouvrier ID: {{ tache.ouvrier_id }}
        </p>
      </div>

      <v-card-actions class="d-flex flex-column align-end pa-0">
        <v-btn
          small
          color="info"
          class="mb-2"
          @click.stop="$emit('view-detail', tache.id)"
        >
          Détails
        </v-btn>
        <v-btn
          small
          color="warning"
          class="mb-2"
          @click.stop="$emit('edit', tache)"
        >
          Modifier
        </v-btn>
        <v-btn
          small
          color="error"
          @click.stop="$emit('delete', tache.id)"
        >
          Supprimer
        </v-btn>
      </v-card-actions>
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  name: 'TacheCard',
  props: {
    tache: {
      type: Object,
      required: true
    }
  },
  computed: {
    // Keep your existing statusClass logic
    statusClass() {
      switch (this.tache.statut) {
        case 'Terminée': return 'status-completed';
        case 'En cours': return 'status-in-progress';
        case 'En attente': return 'status-pending';
        case 'Annulée': return 'status-cancelled';
        default: return '';
      }
    },
    // Keep your existing priorityClass logic
    priorityClass() {
      switch (this.tache.priorite) {
        case 'Basse': return 'priority-low';
        case 'Moyenne': return 'priority-medium';
        case 'Haute': return 'priority-high';
        case 'Critique': return 'priority-critical';
        default: return '';
      }
    }
  },
  methods: {
    formatDate(dateString) {
      if (!dateString) return 'N/A';
      const options = { year: 'numeric', month: 'long', day: 'numeric' };
      return new Date(dateString).toLocaleDateString('fr-FR', options);
    }
  }
};
</script>

<style scoped>
.v-card.tache-card {
  border-radius: 8px; 
  transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out; 
}

.v-card.tache-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08) !important;
} 
.info h3 {
  color: #007bff; 
}
.v-card-actions .v-btn {
  min-width: unset !important; 
  padding: 0 8px !important;
}



.tache-card.status-completed {
  border-left: 5px solid #28a745 !important; 
}
.tache-card.status-in-progress {
  border-left: 5px solid #007bff !important; 
}
.tache-card.status-pending {
  border-left: 5px solid #ffc107 !important; 
}
.tache-card.status-cancelled {
  border-left: 5px solid #6c757d !important; 
}


.priority-low {
  color: #28a745; 
  font-weight: bold;
}
.priority-medium {
  color: #007bff; 
  font-weight: bold;
}
.priority-high {
  color: #ffc107; 
  font-weight: bold;
}
.priority-critical {
  color: #dc3545; 
  font-weight: bold;
}
</style>