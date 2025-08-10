<?php
require_once __DIR__ . '/../models/Tache.php';
require_once __DIR__ . '/../models/Gestionnaire.php'; 
require_once __DIR__ . '/../models/Ouvrier.php';     

class TacheController {
    private $tache;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->tache = new Tache($db);
    }

    public function create($data) {
        if (empty($data->titre) || empty($data->gestionnaire_id) || empty($data->date_due)) {
            http_response_code(400);
            echo json_encode(array("message" => "Impossible de créer la tâche. Titre, date d'échéance et ID du gestionnaire sont requis."));
            return;
        }

        // Validate gestionnaire_id
        $gestionnaire_check = new Gestionnaire($this->db);
        $gestionnaire_check->id = $data->gestionnaire_id;
        if (!$gestionnaire_check->readOne()) {
            http_response_code(400);
            echo json_encode(array("message" => "Gestionnaire assigné non trouvé."));
            return;
        }

        // Validate ouvrier_id if provided
        if (isset($data->ouvrier_id) && !empty($data->ouvrier_id)) {
            $ouvrier_check = new Ouvrier($this->db);
            $ouvrier_check->id = $data->ouvrier_id;
            if (!$ouvrier_check->readOne()) {
                http_response_code(400);
                echo json_encode(array("message" => "Ouvrier assigné non trouvé."));
                return;
            }
            $this->tache->ouvrier_id = $data->ouvrier_id;
        } else {
            $this->tache->ouvrier_id = null;
        }

        $this->tache->titre = $data->titre;
        $this->tache->description = isset($data->description) ? $data->description : null;
        $this->tache->date_due = $data->date_due;
        $this->tache->statut = isset($data->statut) ? $data->statut : 'En attente';
        $this->tache->priorite = isset($data->priorite) ? $data->priorite : 'Moyenne';
        $this->tache->gestionnaire_id = $data->gestionnaire_id;

        if ($this->tache->create()) {
            http_response_code(201);
            echo json_encode(array("message" => "Tâche créée avec succès."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Impossible de créer la tâche."));
        }
    }

    public function readAll() {
        $stmt = $this->tache->read(); // Assuming Tache model has a 'read' method returning all
        $num = $stmt->rowCount();

        if ($num > 0) {
            $taches_arr = array();
            $taches_arr["records"] = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($taches_arr["records"], $row);
            }
            http_response_code(200);
            echo json_encode($taches_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Aucune tâche trouvée."));
        }
    }

    public function readOne($id) {
        $this->tache->id = $id;
        if ($this->tache->readOne()) { 
            $tache_arr = array(
                "id" => $this->tache->id,
                "titre" => $this->tache->titre,
                "description" => $this->tache->description,
                "date_creation" => $this->tache->date_creation,
                "date_due" => $this->tache->date_due,
                "statut" => $this->tache->statut,
                "priorite" => $this->tache->priorite,
                "gestionnaire_id" => $this->tache->gestionnaire_id,
                "ouvrier_id" => $this->tache->ouvrier_id
            );
            http_response_code(200);
            echo json_encode($tache_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Tâche non trouvée."));
        }
    }

    public function update($data) {
        if (empty($data->id) || empty($data->titre) || empty($data->gestionnaire_id) || empty($data->date_due)) {
            http_response_code(400);
            echo json_encode(array("message" => "Impossible de mettre à jour la tâche. Données incomplètes."));
            return;
        }

        // Validate gestionnaire_id
        $gestionnaire_check = new Gestionnaire($this->db);
        $gestionnaire_check->id = $data->gestionnaire_id;
        if (!$gestionnaire_check->readOne()) {
            http_response_code(400);
            echo json_encode(array("message" => "Nouveau gestionnaire assigné non trouvé."));
            return;
        }

        if (isset($data->ouvrier_id) && !empty($data->ouvrier_id)) {
            $ouvrier_check = new Ouvrier($this->db);
            $ouvrier_check->id = $data->ouvrier_id;
            if (!$ouvrier_check->readOne()) {
                http_response_code(400);
                echo json_encode(array("message" => "Nouvel ouvrier assigné non trouvé."));
                return;
            }
            $this->tache->ouvrier_id = $data->ouvrier_id;
        } else {
            $this->tache->ouvrier_id = null; 
        }

        $this->tache->id = $data->id;
        $this->tache->titre = $data->titre;
        $this->tache->description = isset($data->description) ? $data->description : null;
        $this->tache->date_due = $data->date_due;
        $this->tache->statut = isset($data->statut) ? $data->statut : 'En attente';
        $this->tache->priorite = isset($data->priorite) ? $data->priorite : 'Moyenne';
        $this->tache->gestionnaire_id = $data->gestionnaire_id;

        if ($this->tache->update()) { // Assuming Tache model has an 'update' method
            http_response_code(200);
            echo json_encode(array("message" => "Tâche mise à jour."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Impossible de mettre à jour la tâche."));
        }
    }

    public function delete($id) {
        if (empty($id)) {
            http_response_code(400);
            echo json_encode(array("message" => "Impossible de supprimer la tâche. ID manquant."));
            return;
        }

        $this->tache->id = $id;

        if ($this->tache->delete($id)) { 
            http_response_code(200);
            echo json_encode(array("message" => "Tâche supprimée."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Impossible de supprimer la tâche."));
        }
    }

    public function assignToOuvrier($data) {
        if (empty($data->id) || !isset($data->ouvrier_id)) { 
            echo json_encode(array("message" => "ID de la tâche ou de l'ouvrier manquant."));
            return;
        }

        $this->tache->id = $data->id;
        if (!$this->tache->readOne()) { 
            http_response_code(404);
            echo json_encode(array("message" => "Tâche non trouvée."));
            return;
        }

        if ($data->ouvrier_id !== null) { 
            $ouvrier_check = new Ouvrier($this->db);
            $ouvrier_check->id = $data->ouvrier_id;
            if (!$ouvrier_check->readOne()) { 
                http_response_code(404);
                echo json_encode(array("message" => "Ouvrier assigné non trouvé."));
                return;
            }
            if ($this->tache->assignToOuvrier($data->ouvrier_id)) {
                http_response_code(200);
                echo json_encode(array("message" => "Tâche assignée à l'ouvrier avec succès."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Impossible d'assigner la tâche à l'ouvrier."));
            }
        } else { // If unassigning worker
            if ($this->tache->unassignWorker()) {
                http_response_code(200);
                echo json_encode(array("message" => "Ouvrier désassigné de la tâche avec succès."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Impossible de désassigner l'ouvrier de la tâche."));
            }
        }
    }

    public function updateStatus($data) {
        if (empty($data->id) || empty($data->statut)) {
            http_response_code(400);
            echo json_encode(array("message" => "ID de la tâche ou statut manquant."));
            return;
        }
        $valid_statuses = ['En attente', 'En cours', 'Terminée', 'Annulée'];
        if (!in_array($data->statut, $valid_statuses)) {
            http_response_code(400);
            echo json_encode(array("message" => "Statut invalide. Statuts acceptés: " . implode(", ", $valid_statuses)));
            return;
        }

        $this->tache->id = $data->id;
        if (!$this->tache->readOne()) { 
            http_response_code(404);
            echo json_encode(array("message" => "Tâche non trouvée."));
            return;
        }

        if ($this->tache->updateStatus($data->statut)) {
            http_response_code(200);
            echo json_encode(array("message" => "Statut de la tâche mis à jour."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Impossible de mettre à jour le statut de la tâche."));
        }
    }

    public function getAssignedOuvrierDetails($tache_id) {
        $this->tache->id = $tache_id;
        if (!$this->tache->readOne()) { 
            http_response_code(404);
            echo json_encode(array("message" => "Tâche non trouvée."));
            return;
        }

        $ouvrier_details = $this->tache->getAssignedWorkerForTask(); 
        if ($ouvrier_details) {
            http_response_code(200);
            echo json_encode($ouvrier_details);
        } else {
            http_response_code(200); 
            echo json_encode(array("message" => "Aucun ouvrier assigné à cette tâche."));
        }
    }

    public function getManagerDetails($tache_id) {
        $this->tache->id = $tache_id;
        if (!$this->tache->readOne()) { 
            http_response_code(404);
            echo json_encode(array("message" => "Tâche non trouvée."));
            return;
        }

        $manager_details = $this->tache->getManagerForTask(); 
        if ($manager_details) {
            http_response_code(200);
            echo json_encode($manager_details);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Gestionnaire de la tâche non trouvé."));
        }
    }

    public function getTasksByStatus($status) {
        $valid_statuses = ['En attente', 'En cours', 'Terminée', 'Annulée'];
        if (!in_array($status, $valid_statuses)) {
            http_response_code(400);
            echo json_encode(array("message" => "Statut invalide. Statuts acceptés: " . implode(", ", $valid_statuses)));
            return;
        }

        $stmt = $this->tache->getTasksByStatus($status);
        $num = $stmt->rowCount();

        if ($num > 0) {
            $taches_arr = array();
            $taches_arr["records"] = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($taches_arr["records"], $row);
            }
            http_response_code(200);
            echo json_encode($taches_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Aucune tâche trouvée avec le statut '{$status}'."));
        }
    }

    public function getTasksByPriority($priority) {
        $valid_priorities = ['Basse', 'Moyenne', 'Haute', 'Critique'];
        if (!in_array($priority, $valid_priorities)) {
            http_response_code(400);
            echo json_encode(array("message" => "Priorité invalide. Priorités acceptées: " . implode(", ", $valid_priorities)));
            return;
        }

        $stmt = $this->tache->getTasksByPriority($priority);
        $num = $stmt->rowCount();

        if ($num > 0) {
            $taches_arr = array();
            $taches_arr["records"] = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($taches_arr["records"], $row);
            }
            http_response_code(200);
            echo json_encode($taches_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Aucune tâche trouvée avec la priorité '{$priority}'."));
        }
    }
}
?>