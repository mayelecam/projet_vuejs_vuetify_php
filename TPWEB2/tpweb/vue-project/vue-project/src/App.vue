<template>
  <v-app>
    <v-app-bar app v-if="$route.path !== '/login'">
      <v-app-bar-nav-icon
        v-if="!mdAndUp"
        @click="drawer = !drawer"
      ></v-app-bar-nav-icon>
      <v-app-bar-nav-icon
        v-else
        @click="rail = !rail"
      ></v-app-bar-nav-icon>

      <v-toolbar-title class="u-name">
        GESTIONDES<span :style="{ color: 'rgb(53 97 142)' }" class="font-weight-bold">TACHES</span>
      </v-toolbar-title>

      <v-spacer></v-spacer>

      <v-btn-toggle
        v-model="selectedTheme"
        density="compact"
        divided
        class="theme-toggle"
        color="primary"
        group
      >
        <v-btn value="light">
          <v-icon>mdi-white-balance-sunny</v-icon>
        </v-btn>
        <v-btn value="dark">
          <v-icon>mdi-weather-night</v-icon>
        </v-btn>
      </v-btn-toggle>

      <v-btn @click="logout" class="ml-4" icon v-if="mdAndUp">
        <v-icon>mdi-logout</v-icon>
        <v-tooltip activator="parent" location="bottom">LogOut</v-tooltip>
      </v-btn>
    </v-app-bar>

    <v-navigation-drawer
      v-model="drawer"
      app
      :rail="rail"
      :permanent="mdAndUp"
      @update:modelValue="onDrawerChange"
      width="180"
      v-if="$route.path !== '/login'"
    >
      <v-list>
        <v-list-item
          prepend-avatar="/img/user.jpg"
          title="Camille"
        >
          <template v-slot:append>
            <v-btn
              v-if="mdAndUp"
              :icon="rail ? 'mdi-chevron-right' : 'mdi-chevron-left'"
              variant="text"
              @click.stop="rail = !rail"
            ></v-btn>
          </template>
        </v-list-item>
      </v-list>

      <v-divider></v-divider>

      <v-list dense nav>
        <v-list-item link to="/gestionnaires" prepend-icon="mdi-account-group" title="Gestionnaires" value="gestionnaires"></v-list-item>
        <v-list-item link to="/ouvriers" prepend-icon="mdi-account-hard-hat" title="Ouvriers" value="ouvriers"></v-list-item>
        <v-list-item link to="/taches" prepend-icon="mdi-format-list-checks" title="Tâches" value="taches"></v-list-item>
      </v-list>
    </v-navigation-drawer>

    <v-main>
      <router-view />
    </v-main>
  </v-app>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import { useTheme, useDisplay } from 'vuetify';
import { useRoute, useRouter } from 'vue-router'; 

const { mdAndUp } = useDisplay();
const route = useRoute(); 
const router = useRouter(); 

const drawer = ref<boolean>(mdAndUp.value);
const rail = ref<boolean>(false);

const theme = useTheme();

const selectedTheme = ref(theme.global.name.value);

watch(selectedTheme, (newTheme) => {
  theme.global.name.value = newTheme;
});

watch(mdAndUp, (newVal) => {
  if (newVal) {
    drawer.value = true;
    rail.value = false;
  } else {
    drawer.value = false;
    rail.value = false;
  }
}, { immediate: true });

const onDrawerChange = (newVal: boolean) => {
  drawer.value = newVal;
};

watch(rail, (newValue: boolean) => {
  console.log('Drawer rail mode is now:', newValue ? 'Enabled (mini-variant)' : 'Disabled (expanded)');
});

const logout = () => {
  localStorage.removeItem('user');
  router.push('/login'); 
};


const logoutAndPreventDefault = (event: Event) => {
  event.preventDefault(); 
  logout();
};
</script>

<style scoped>

.u-name {
  font-size: 20px;
  padding-left: 17px;
}


.v-list-item .v-icon,
.v-list-item .v-list-item-title,
.v-list-item .v-list-item__prepend .v-avatar .v-img {
  color: white !important;
}


:deep(.v-theme--light) .v-list-item .v-icon,
:deep(.v-theme--light) .v-list-item .v-list-item-title,
:deep(.v-theme--light) .v-list-item .v-list-item__prepend .v-avatar .v-img {
  color: black !important;
}


.v-list-item:hover {
  background-color: rgba(0, 0, 0, 0.1) !important; 
}
:deep(.v-theme--dark) .v-list-item:hover {
  background-color: rgba(255, 255, 255, 0.1) !important; 
}

.v-navigation-drawer--rail .user-p,
.v-navigation-drawer--mini-variant .user-p {
  visibility: hidden;
  height: 0;
  padding-top: 0 !important;
  padding-bottom: 0 !important;
}
.v-navigation-drawer--rail .v-list-item__title,
.v-navigation-drawer--rail .v-list-item__subtitle {
  opacity: 0 !important;
  pointer-events: none !important;
}
.v-navigation-drawer--rail .v-list-item__prepend .v-avatar {
  margin-right: 0 !important;
}
.v-navigation-drawer--rail .v-list-item__append {
  display: none !important;
}
.v-navigation-drawer--rail .v-list-item-title,
.v-navigation-drawer--mini-variant .v-list-item-title {
  display: none !important;
}
.v-navigation-drawer--rail .v-list-item__prepend,
.v-navigation-drawer--mini-variant .v-list-item__prepend {
  display: flex !important;
  min-width: 48px !important;
  justify-content: center !important;
  align-items: center !important;
}
.v-navigation-drawer--rail .v-list-item__prepend .v-icon,
.v-navigation-drawer--mini-variant .v-list-item__prepend .v-icon {
  visibility: visible !important;
  opacity: 1 !important;
  display: inline-flex !important;
  width: auto !important;
  height: auto !important;
}


.theme-toggle {
  background-color: transparent !important;
  box-shadow: none !important;
  margin-right: 16px;
  border-radius: 4px;
  border: 1px solid rgba(var(--v-theme-on-surface-rgb), 0.3) !important;
}

.theme-toggle .v-btn {

  color: var(--v-theme-on-surface) !important; 
  background-color: transparent !important;
  opacity: 0.8;
  min-width: unset !important;
  padding: 0 8px;
}

.theme-toggle .v-btn.v-btn--active {
  color: var(--v-theme-primary) !important;
  background-color: var(--v-theme-surface) !important;
  opacity: 1;
}

@media (max-width: 599px) {
  .theme-toggle .v-btn span {
    display: none !important;
  }
}

header { line-height: 1.5; }
.logo { display: block; margin: 0 auto 2rem; }
@media (min-width: 1024px) {
  header { display: flex; place-items: center; padding-right: calc(var(--section-gap) / 2); }
  .logo { margin: 0 2rem 0 0; }
  header .wrapper { display: flex; place-items: flex-start; flex-wrap: wrap; }
}
</style>