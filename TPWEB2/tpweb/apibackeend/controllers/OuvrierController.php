<?php
require_once __DIR__ . '/../models/Ouvrier.php';

class OuvrierController {
    private $ouvrier;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->ouvrier = new Ouvrier($db);
    }

    public function create($data) {
        if (empty($data->nom) || empty($data->prenom) || empty($data->email) || empty($data->gestionnaire_id)) {
            http_response_code(400);
            echo json_encode(array("message" => "Impossible de créer l'ouvrier. Données incomplètes (nom, prenom, email, gestionnaire_id requis)."));
            return;
        }

        $this->ouvrier->nom = $data->nom;
        $this->ouvrier->prenom = $data->prenom;
        $this->ouvrier->email = $data->email;
        $this->ouvrier->telephone = isset($data->telephone) ? $data->telephone : null;
        $this->ouvrier->gestionnaire_id = $data->gestionnaire_id;
        $this->ouvrier->date_embauche = isset($data->date_embauche) ? $data->date_embauche : date('Y-m-d');

        if ($this->ouvrier->create()) {
            http_response_code(201);
            echo json_encode(array("message" => "Ouvrier créé avec succès."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Impossible de créer l'ouvrier. L'email est peut-être déjà utilisé ou le gestionnaire n'existe pas."));
        }
    }

    public function readAll() {
        $stmt = $this->ouvrier->read();
        $num = $stmt->rowCount();

        if ($num > 0) {
            $ouvriers_arr = array();
            $ouvriers_arr["records"] = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($ouvriers_arr["records"], $row);
            }
            http_response_code(200);
            echo json_encode($ouvriers_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Aucun ouvrier trouvé."));
        }
    }

    public function readOne($id) {
        $this->ouvrier->id = $id;
        if ($this->ouvrier->readOne()) {
            $ouvrier_arr = array(
                "id" => $this->ouvrier->id,
                "nom" => $this->ouvrier->nom,
                "prenom" => $this->ouvrier->prenom,
                "email" => $this->ouvrier->email,
                "telephone" => $this->ouvrier->telephone,
                "gestionnaire_id" => $this->ouvrier->gestionnaire_id,
                "date_embauche" => $this->ouvrier->date_embauche
            );
            http_response_code(200);
            echo json_encode($ouvrier_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Ouvrier non trouvé."));
        }
    }

    public function update($data) {
        if (empty($data->id) || empty($data->nom) || empty($data->prenom) || empty($data->email) || empty($data->gestionnaire_id)) {
            http_response_code(400);
            echo json_encode(array("message" => "Impossible de mettre à jour l'ouvrier. Données incomplètes."));
            return;
        }

        $this->ouvrier->id = $data->id;
        $this->ouvrier->nom = $data->nom;
        $this->ouvrier->prenom = $data->prenom;
        $this->ouvrier->email = $data->email;
        $this->ouvrier->telephone = isset($data->telephone) ? $data->telephone : null;
        $this->ouvrier->gestionnaire_id = $data->gestionnaire_id;
        $this->ouvrier->date_embauche = isset($data->date_embauche) ? $data->date_embauche : null; // Allow null to keep existing

        if ($this->ouvrier->update()) {
            http_response_code(200);
            echo json_encode(array("message" => "Ouvrier mis à jour."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Impossible de mettre à jour l'ouvrier. L'email est peut-être déjà utilisé ou le gestionnaire n'existe pas."));
        }
    }

    public function delete($id) {
        if (empty($id)) {
            http_response_code(400);
            echo json_encode(array("message" => "Impossible de supprimer l'ouvrier. ID manquant."));
            return;
        }

        if ($this->ouvrier->delete($id)) {
            http_response_code(200);
            echo json_encode(array("message" => "Ouvrier supprimé."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Impossible de supprimer l'ouvrier. Il peut avoir des tâches associées."));
        }
    }

    public function getAssignedTasks($ouvrier_id) {
        $this->ouvrier->id = $ouvrier_id;
        if (!$this->ouvrier->readOne()) {
            http_response_code(404);
            echo json_encode(array("message" => "Ouvrier non trouvé."));
            return;
        }

        $stmt = $this->ouvrier->getAssignedTasks();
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
            echo json_encode(array("message" => "Aucune tâche assignée à cet ouvrier."));
        }
    }

    public function getManagerDetails($ouvrier_id) {
        $this->ouvrier->id = $ouvrier_id;
        if (!$this->ouvrier->readOne()) {
            http_response_code(404);
            echo json_encode(array("message" => "Ouvrier non trouvé."));
            return;
        }

        $manager_details = $this->ouvrier->getManagerDetails();
        if ($manager_details) {
            http_response_code(200);
            echo json_encode($manager_details);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Aucun gestionnaire assigné à cet ouvrier ou gestionnaire non trouvé."));
        }
    }

    public function assignToManager($data) {
        if (empty($data->id) || empty($data->new_gestionnaire_id)) {
            http_response_code(400);
            echo json_encode(array("message" => "ID de l'ouvrier ou du nouveau gestionnaire manquant."));
            return;
        }

        $this->ouvrier->id = $data->id;
        if (!$this->ouvrier->readOne()) {
            http_response_code(404);
            echo json_encode(array("message" => "Ouvrier non trouvé."));
            return;
        }

        require_once __DIR__ . '/../models/Gestionnaire.php';
        $gestionnaire_check = new Gestionnaire($this->db);
        $gestionnaire_check->id = $data->new_gestionnaire_id;
        if (!$gestionnaire_check->readOne()) {
            http_response_code(404);
            echo json_encode(array("message" => "Nouveau gestionnaire non trouvé."));
            return;
        }

        if ($this->ouvrier->assignToManager($data->new_gestionnaire_id)) {
            http_response_code(200);
            echo json_encode(array("message" => "Ouvrier assigné au nouveau gestionnaire avec succès."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Impossible d'assigner l'ouvrier au nouveau gestionnaire."));
        }
    }
}
?>