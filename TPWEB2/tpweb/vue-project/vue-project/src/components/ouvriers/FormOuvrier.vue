<template>
  <v-form @submit.prevent="handleSubmit" ref="ouvrierForm">
    <v-text-field
      label="Nom"
      v-model="form.nom"
      prepend-inner-icon="mdi-account"
      outlined
      dense
      :rules="[v => !!v || 'Le nom est requis']"
      required
      class="mb-4"
    ></v-text-field>

    <v-text-field
      label="Prénom"
      v-model="form.prenom"
      prepend-inner-icon="mdi-account-outline"
      outlined
      dense
      :rules="[v => !!v || 'Le prénom est requis']"
      required
      class="mb-4"
    ></v-text-field>

    <v-text-field
      label="Email"
      v-model="form.email"
      prepend-inner-icon="mdi-email"
      outlined
      dense
      :rules="emailRules"
      required
      type="email"
      class="mb-4"
    ></v-text-field>

    <v-text-field
      label="Téléphone"
      v-model="form.telephone"
      prepend-inner-icon="mdi-phone"
      outlined
      dense
      class="mb-4"
    ></v-text-field>

    <v-select
      label="Gestionnaire"
      v-model="form.gestionnaire_id"
      :items="gestionnaires"
      item-text="name"
      item-value="id"
      prepend-inner-icon="mdi-account-tie"
      outlined
      dense
      :rules="[v => !!v || 'Un gestionnaire est requis']"
      required
      class="mb-6"
    ></v-select>

    <div class="d-flex justify-end">
      <v-btn
        v-if="isEditMode"
        color="grey lighten-1"
        text
        @click="handleCancel"
        class="mr-4"
      >
        Annuler
      </v-btn>
      <v-btn
        color="primary"
        type="submit"
        :loading="isSubmitting"
      >
        {{ isEditMode ? 'Mettre à jour' : 'Ajouter' }}
      </v-btn>
    </div>
  </v-form>
</template>

<script>
export default {
  name: 'FormOuvrier',
  props: {
    initialData: {
      type: Object,
      default: () => ({
        id: null,
        nom: '',
        prenom: '',
        email: '',
        telephone: '',
        date_embauche: '', 
        gestionnaire_id: null
      })
    },
    gestionnaires: { 
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      form: { ...this.initialData },
      dateMenu: false, 
    };
  },
  computed: {
    
    isEditMode() {
      return this.initialData && !!this.initialData.id;
    },
    emailRules() {
      return [
        v => !!v || 'L\'email est requis',
        v => /.+@.+\..+/.test(v) || 'L\'email doit être valide',
      ];
    }
  },
  watch: {
    initialData: {
      handler(newVal) {
        this.form = { ...newVal };

        if (this.form.date_embauche) {
          try {
            const date = new Date(this.form.date_embauche);
            if (!isNaN(date.getTime())) {
              this.form.date_embauche = date.toISOString().split('T')[0];
            } else {
              this.form.date_embauche = '';
              console.warn('Invalid date_embauche format received, clearing field:', newVal.date_embauche);
            }
          } catch (e) {
            console.error('Error parsing date_embauche in watcher:', e);
            this.form.date_embauche = '';
          }
        }
        this.$nextTick(() => {
          if (this.$refs.ouvrierForm) {
            this.$refs.ouvrierForm.resetValidation();
          }
        });
      },
      deep: true,
      immediate: true
    }
  },
  methods: {
    async handleSubmit() {
      const { valid } = await this.$refs.ouvrierForm.validate();

      if (valid) {
        this.$emit('submit-form', this.form);
        if (!this.isEditMode) {
          this.$refs.ouvrierForm.reset(); 
          this.$refs.ouvrierForm.resetValidation();
          this.form = {
            id: null,
            nom: '',
            prenom: '',
            email: '',
            telephone: '',
            date_embauche: '',
            gestionnaire_id: null
          };
        }
      }
    },
    handleCancel() {
      this.$emit('cancel');
      if (this.$refs.ouvrierForm) {
          this.$refs.ouvrierForm.resetValidation();
      }
    }
  }
};
</script>

<style scoped>

</style>