
import axios from 'axios';

const API_BASE_URL = 'http://localhost:8000/apibackend/public';

const apiClient = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
  },
});


export default {
  getAllGestionnaires() {
    return apiClient.get('/gestionnaires');
  },
  getGestionnaireById(id) {
    return apiClient.get(`/gestionnaires/${id}`);
  },
  createGestionnaire(data) {
    return apiClient.post('/gestionnaires', data);
  },
  updateGestionnaire(id, data) {
    return apiClient.put(`/gestionnaires/${id}`, data);
  },
  deleteGestionnaire(id) {
    return apiClient.delete(`/gestionnaires/${id}`);
  },
  getOuvriersByGestionnaire(gestionnaireId) {
    return apiClient.get(`/gestionnaires/${gestionnaireId}/ouvriers`);
  },
  getTachesByGestionnaire(gestionnaireId) {
    return apiClient.get(`/gestionnaires/${gestionnaireId}/taches`);
  },
  loginGestionnaire(credentials) {
    return apiClient.post('/gestionnaires/login', credentials);
  },

  getAllOuvriers() {
    return apiClient.get('/ouvriers');
  },
  getOuvrierById(id) {
    return apiClient.get(`/ouvriers/${id}`);
  },
  createOuvrier(data) {
    return apiClient.post('/ouvriers', data);
  },
  updateOuvrier(id, data) {
    return apiClient.put(`/ouvriers/${id}`, data);
  },
  deleteOuvrier(id) {
    return apiClient.delete(`/ouvriers/${id}`);
  },
  getTasksByOuvrier(ouvrierId) {
    return apiClient.get(`/ouvriers/${ouvrierId}/taches`);
  },
  getManagerOfOuvrier(ouvrierId) {
    return apiClient.get(`/ouvriers/${ouvrierId}/manager`);
  },
  assignOuvrierToManager(ouvrierId, data) {
    return apiClient.put(`/ouvriers/${ouvrierId}/manager`, data);
  },

  getAllTaches() {
    return apiClient.get('/taches');
  },
  getTacheById(id) {
    return apiClient.get(`/taches/${id}`);
  },
  createTache(data) {
    return apiClient.post('/taches', data);
  },
  updateTache(id, data) {
    return apiClient.put(`/taches/${id}`, data);
  },
  deleteTache(id) {
    return apiClient.delete(`/taches/${id}`);
  },
  assignTacheToOuvrier(tacheId, data) {
    return apiClient.put(`/taches/${tacheId}/assign`, data);
  },
  updateTacheStatus(tacheId, data) {
    return apiClient.put(`/taches/${tacheId}/status`, data);
  },
  getOuvrierByTache(tacheId) {
    return apiClient.get(`/taches/${tacheId}/ouvrier`);
  },
  getGestionnaireByTache(tacheId) {
    return apiClient.get(`/taches/${tacheId}/gestionnaire`);
  },
  getTachesByStatus(statusValue) {
    return apiClient.get(`/taches/filter/status/${encodeURIComponent(statusValue)}`);
  },
  getTachesByPriority(priorityValue) {
    return apiClient.get(`/taches/filter/priority/${encodeURIComponent(priorityValue)}`);
  },
};