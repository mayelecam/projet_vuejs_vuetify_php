<template>
      <v-form @submit.prevent="handleSubmit" ref="tacheForm">
        <!-- Titre -->
        <v-text-field
          v-model="form.titre"
          label="Titre"
          required
          outlined
          class="mb-4"
        />

        <!-- Description -->
        <v-textarea
          v-model="form.description"
          label="Description"
          rows="3"
          outlined
          class="mb-4"
        />

        <!-- Date d'échéance avec menu -->
        <v-menu
          v-model="dateMenu"
          :close-on-content-click="false"
          transition="scale-transition"
          offset-y
        >
          <template #activator="{ props }">
            <v-text-field
              v-model="formattedDate"
              label="Date d'échéance"
              readonly
              outlined
              required
              
              v-bind="props"
              class="mb-4"
            />
          </template>

          <v-date-picker
            v-model="form.date_due"
            @update:model-value="onDateSelected"
            locale="fr-FR"
            color="primary"
          />
        </v-menu>

        <!-- Statut -->
        <v-select
          v-model="form.statut"
          :items="['En attente', 'En cours', 'Terminée', 'Annulée']"
          label="Statut"
          outlined
          class="mb-4"
        />

        <!-- Priorité -->
        <v-select
          v-model="form.priorite"
          :items="['Basse', 'Moyenne', 'Haute', 'Critique']"
          label="Priorité"
          outlined
          class="mb-4"
        />

        <!-- Gestionnaire -->
        <v-select
          v-model="form.gestionnaire_id"
          :items="gestionnaires"
          item-title="name"
          item-value="id"
          label="Gestionnaire"
          outlined
          required
          class="mb-4"
        />

        <!-- Ouvrier -->
        <v-select
          v-model="form.ouvrier_id"
          :items="ouvriers"
          item-title="name"
          item-value="id"
          label="Ouvrier assigné"
          outlined
          clearable
          placeholder="Non assigné"
          class="mb-4"
        />

        <!-- Boutons -->
        <v-card-actions class="justify-end pt-4">
          <v-btn
            v-if="isEditMode"
            color="grey"
            variant="text"
            @click="$emit('cancel')"
          >
            Annuler
          </v-btn>
          <v-btn type="submit" color="primary" variant="elevated">
            {{ isEditMode ? 'Mettre à jour' : 'Ajouter' }}
          </v-btn>
        </v-card-actions>
      </v-form>

</template>

<script>
export default {
  name: 'FormTache',
  props: {
    initialData: {
      type: Object,
      default: () => ({
        id: null,
        titre: '',
        description: '',
        date_due: '',
        statut: 'En attente',
        priorite: 'Moyenne',
        gestionnaire_id: null,
        ouvrier_id: null
      })
    },
    gestionnaires: {
      type: Array,
      default: () => []
    },
    ouvriers: {
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      form: {
        ...this.initialData,
        date_due: this.initialData.date_due
          ? new Date(this.initialData.date_due)
          : null
      },
      dateMenu: false
    };
  },
  computed: {
    isEditMode() {
      return !!this.initialData.id;
    },
    formattedDate() {
      if (!this.form.date_due) return '';
      const d = new Date(this.form.date_due);
      return d.toISOString().split('T')[0];
    }
  },
  watch: {
    initialData: {
      handler(newVal) {
        this.form = {
          ...newVal,
          date_due: newVal.date_due ? new Date(newVal.date_due) : null
        };
      },
      deep: true,
      immediate: true
    }
  },
  methods: {
    onDateSelected(date) {
      this.form.date_due = date;
      this.dateMenu = false;
    },
    handleSubmit() {
      const payload = {
        ...this.form,
        date_due: this.form.date_due
          ? new Date(this.form.date_due).toISOString().split('T')[0]
          : null
      };
      this.$emit('submit-form', payload);

      if (!this.isEditMode) {
        this.form = {
          id: null,
          titre: '',
          description: '',
          date_due: null,
          statut: 'En attente',
          priorite: 'Moyenne',
          gestionnaire_id: null,
          ouvrier_id: null
        };
      }
    }
  }
};
</script>

<style scoped>
.mb-4 {
  margin-bottom: 16px;
}
</style>
