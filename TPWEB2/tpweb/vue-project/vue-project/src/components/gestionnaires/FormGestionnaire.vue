<template>
  <v-form @submit.prevent="handleSubmit" class="gestionnaire-form">
    <v-container>
      <v-row>
        <v-col cols="12" sm="6">
          <v-text-field
            label="Nom"
            v-model="form.nom"
            :rules="[rules.required]"
            outlined
            dense
            required
          ></v-text-field>
        </v-col>
        <v-col cols="12" sm="6">
          <v-text-field
            label="Prénom"
            v-model="form.prenom"
            :rules="[rules.required]"
            outlined
            dense
            required
          ></v-text-field>
        </v-col>
      </v-row>

      <v-row>
        <v-col cols="12">
          <v-text-field
            label="Email"
            v-model="form.email"
            :rules="[rules.required, rules.email]"
            outlined
            dense
            required
          ></v-text-field>
        </v-col>
      </v-row>

      <v-row v-if="!isEditMode">
        <v-col cols="12">
          <v-text-field
            label="Mot de passe"
            v-model="form.mot_de_passe"
            type="password"
            :rules="[rules.required, rules.passwordLength]"
            outlined
            dense
            required
          ></v-text-field>
        </v-col>
      </v-row>

      <v-card-actions class="justify-end">
        <v-btn
          v-if="isEditMode"
          color="grey lighten-1"
          text
          @click="$emit('cancel')"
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
      </v-card-actions>
    </v-container>
  </v-form>
</template>

<script>
export default {
  name: 'FormGestionnaire',
  props: {
    initialData: {
      type: Object,
      default: () => ({
        id: null,
        nom: '',
        prenom: '',
        email: '',
        mot_de_passe: ''
      })
    }
  },
  data() {
    return {
      form: { ...this.initialData },
      isSubmitting: false, 
      rules: {
        required: value => !!value || 'Ce champ est requis.',
        email: value => {
          const pattern = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/
          return pattern.test(value) || "L'email n'est pas valide."
        },
        passwordLength: value => (value && value.length >= 6) || 'Le mot de passe doit contenir au moins 6 caractères.',
      },
    };
  },
  computed: {
    isEditMode() {
      return this.initialData && this.initialData.id !== null && this.initialData.id !== undefined;
    }
  },
  watch: {
    initialData: {
      handler(newVal) {
        if (newVal) {
          this.form = { ...newVal };
        } else {
          this.form = { nom: '', prenom: '', email: '', mot_de_passe: '' };
        }
      },
      deep: true,
      immediate: true 
    }
  },
  methods: {
    async handleSubmit() {
      this.isSubmitting = true;
      try {
        this.$emit('submit-form', this.form);

        if (!this.isEditMode) {
          this.form = { nom: '', prenom: '', email: '', mot_de_passe: '' };
        }
      } catch (error) {
        console.error("Error submitting form:", error);
      } finally {
        this.isSubmitting = false;
      }
    }
  }
};
</script>

<style scoped>
.gestionnaire-form {
  padding: 10px; 
}

</style>