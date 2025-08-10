<?php
require_once __DIR__ . '/../models/Gestionnaire.php';

class GestionnaireController {
    private $gestionnaire;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->gestionnaire = new Gestionnaire($db);
    }

    /**
     * @param object $data JSON decoded request body.
     */
    public function create($data) {
        // Input validation
        if (empty($data->nom) || empty($data->prenom) || empty($data->email) || empty($data->mot_de_passe)) {
            http_response_code(400); 
            echo json_encode(array("message" => "Impossible de créer le gestionnaire. Données incomplètes (nom, prenom, email, mot_de_passe requis)."));
            return;
        }

        $this->gestionnaire->nom = $data->nom;
        $this->gestionnaire->prenom = $data->prenom;
        $this->gestionnaire->email = $data->email;
        $this->gestionnaire->mot_de_passe = $data->mot_de_passe; 

        if ($this->gestionnaire->emailExists($this->gestionnaire->email)) {
            http_response_code(409);
            echo json_encode(array("message" => "Impossible de créer le gestionnaire. Cet email est déjà utilisé."));
            return;
        }

        if ($this->gestionnaire->create()) {
            http_response_code(201); 
            echo json_encode(array("message" => "Gestionnaire créé avec succès.", "id" => $this->db->lastInsertId()));
        } else {
            http_response_code(503); 
            echo json_encode(array("message" => "Impossible de créer le gestionnaire en raison d'une erreur interne du serveur."));
        }
    }

    public function readAll() {
        $stmt = $this->gestionnaire->read();
        $num = $stmt->rowCount();

        if ($num > 0) {
            $gestionnaires_arr = array();
            $gestionnaires_arr["records"] = array();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                unset($row['mot_de_passe']);
                array_push($gestionnaires_arr["records"], $row);
            }
            http_response_code(200);
            echo json_encode($gestionnaires_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Aucun gestionnaire trouvé."));
        }
    }

    /**
     * @param int $id The ID of the gestionnaire to retrieve.
     */
    public function readOne($id) {
        $this->gestionnaire->id = $id;
        if ($this->gestionnaire->readOne()) {
            $gestionnaire_arr = array(
                "id" => $this->gestionnaire->id,
                "nom" => $this->gestionnaire->nom,
                "prenom" => $this->gestionnaire->prenom,
                "email" => $this->gestionnaire->email,
                "date_creation" => $this->gestionnaire->date_creation
            );
            http_response_code(200);
            echo json_encode($gestionnaire_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Gestionnaire non trouvé."));
        }
    }

    /**
     * @param object $data JSON decoded request body containing gestionnaire ID and new data.
     */
    public function update($data) {
        if (empty($data->id) || empty($data->nom) || empty($data->prenom) || empty($data->email)) {
            http_response_code(400); 
            echo json_encode(array("message" => "Impossible de mettre à jour le gestionnaire. Données incomplètes (id, nom, prenom, email requis)."));
            return;
        }

        $this->gestionnaire->id = $data->id;
        $this->gestionnaire->nom = $data->nom;
        $this->gestionnaire->prenom = $data->prenom;
        $this->gestionnaire->email = $data->email;

        if ($this->gestionnaire->update()) {
            http_response_code(200);
            echo json_encode(array("message" => "Gestionnaire mis à jour."));
        } else {
            if ($this->gestionnaire->emailExists($data->email)) {
                http_response_code(409); 
                echo json_encode(array("message" => "Impossible de mettre à jour le gestionnaire. L'email est déjà utilisé par un autre compte."));
            } else {
                http_response_code(503); 
                echo json_encode(array("message" => "Impossible de mettre à jour le gestionnaire en raison d'une erreur interne du serveur."));
            }
        }
    }

    /**
     * @param int $id The ID of the gestionnaire to delete.
     */
    public function delete($id) {
        if (empty($id)) {
            http_response_code(400); 
            echo json_encode(array("message" => "Impossible de supprimer le gestionnaire. ID manquant."));
            return;
        }

        if ($this->gestionnaire->delete($id)) {
            http_response_code(200);
            echo json_encode(array("message" => "Gestionnaire supprimé."));
        } else {
            http_response_code(503); 
            echo json_encode(array("message" => "Impossible de supprimer le gestionnaire en raison d'une erreur interne du serveur."));
        }
    }

    /**
     * @param int $gestionnaire_id The ID of the managing gestionnaire.
     */
    public function getManagedOuvriers($gestionnaire_id) {
        $this->gestionnaire->id = $gestionnaire_id;
        if (!$this->gestionnaire->readOne()) { 
            http_response_code(404);
            echo json_encode(array("message" => "Gestionnaire non trouvé."));
            return;
        }

        $stmt = $this->gestionnaire->getManagedOuvriers();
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
            echo json_encode(array("message" => "Aucun ouvrier géré par ce gestionnaire."));
        }
    }

    /**
     * @param int $gestionnaire_id The ID of the gestionnaire.
     */
    public function getCreatedTasks($gestionnaire_id) {
        $this->gestionnaire->id = $gestionnaire_id;
        if (!$this->gestionnaire->readOne()) { 
            http_response_code(404);
            echo json_encode(array("message" => "Gestionnaire non trouvé."));
            return;
        }

        $stmt = $this->gestionnaire->getCreatedTasks();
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
            echo json_encode(array("message" => "Aucune tâche créée par ce gestionnaire."));
        }
    }

    /**
     * @param object $data JSON decoded request body containing email and mot_de_passe.
     */
    public function login($data) {
        if (empty($data->email) || empty($data->mot_de_passe)) {
            http_response_code(400); 
            echo json_encode(array("message" => "Email et mot de passe sont requis."));
            return;
        }

        $this->gestionnaire->email = $data->email;
        $this->gestionnaire->mot_de_passe = $data->mot_de_passe; 

        if ($this->gestionnaire->login()) {
            http_response_code(200); 
            echo json_encode(array(
                "message" => "Connexion réussie.",
                "gestionnaire_id" => $this->gestionnaire->id,
                "nom" => $this->gestionnaire->nom,
                "prenom" => $this->gestionnaire->prenom
            ));
        } else {
            http_response_code(401); 
            echo json_encode(array("message" => "Email ou mot de passe incorrect."));
        }
    }
}