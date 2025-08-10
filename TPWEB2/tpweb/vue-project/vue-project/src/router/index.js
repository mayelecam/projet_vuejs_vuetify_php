// src/router/index.js
import { createRouter, createWebHistory } from 'vue-router';
import LoginPage from '../views/LoginPage.vue';
import GestionnairesView from '../views/GestionnairesView.vue';
import GestionnaireDetail from '../components/gestionnaires/GestionnaireDetail.vue'; 
import OuvriersView from '../views/OuvriersView.vue';
import OuvrierDetail from '../components/ouvriers/OuvrierDetail.vue';
import TachesView from '../views/TachesView.vue';
import TacheDetail from '../components/taches/TacheDetail.vue';

const routes = [
  {
    path: '/',
    redirect: '/login' // Redirige la racine vers la page de login
  },
  {
    path: '/login',
    name: 'LoginPage',
    component: LoginPage
  },
  {
    path: '/gestionnaires',
    name: 'GestionnairesView',
    component: GestionnairesView
  },
  {
    path: '/gestionnaires/:id',
    name: 'GestionnaireDetail',
    component: GestionnaireDetail,
    props: true // Permet de passer l'id de la route comme prop au composant
  },
  {
    path: '/ouvriers',
    name: 'OuvriersView',
    component: OuvriersView
  },
  {
    path: '/ouvriers/:id',
    name: 'OuvrierDetail',
    component: OuvrierDetail,
    props: true
  },
  {
    path: '/taches',
    name: 'TachesView',
    component: TachesView
  },
  {
    path: '/taches/:id',
    name: 'TacheDetail',
    component: TacheDetail,
    props: true
  }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});


router.beforeEach((to, from, next) => {
  const publicPages = ['/login'];
  const authRequired = !publicPages.includes(to.path);
  const loggedIn = localStorage.getItem('user'); 

  if (authRequired && !loggedIn) {
    return next('/login');
  }
  next();
});


export default router;