<?php
require_once 'BaseModel.php';

class Tache extends BaseModel {
    protected $table_name = "taches";

    public $id;
    public $titre;
    public $description;
    public $date_creation;
    public $date_due;
    public $statut; // ENUM('En attente', 'En cours', 'Terminée', 'Annulée')
    public $priorite; // ENUM('Basse', 'Moyenne', 'Haute', 'Critique')
    public $gestionnaire_id;
    public $ouvrier_id;  

    public function __construct($db) {
        parent::__construct($db);
        $this->table_name = "taches";
    }



    /**
     * @return bool True on success, false on failure.
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET
                    titre=:titre,
                    description=:description,
                    date_due=:date_due,
                    statut=:statut,
                    priorite=:priorite,
                    gestionnaire_id=:gestionnaire_id,
                    ouvrier_id=:ouvrier_id,
                    date_creation=:date_creation"; 

        $stmt = $this->conn->prepare($query);

        // Sanitize data
        $this->titre = $this->sanitize($this->titre);
        $this->description = $this->sanitize($this->description);
        $this->date_due = $this->sanitize($this->date_due);
        $this->statut = $this->sanitize($this->statut);
        $this->priorite = $this->sanitize($this->priorite);
        $this->gestionnaire_id = $this->sanitize($this->gestionnaire_id);
        $this->ouvrier_id = ($this->ouvrier_id !== null) ? $this->sanitize($this->ouvrier_id) : null;
        $this->date_creation = date('Y-m-d H:i:s');


        // Bind values
        $stmt->bindParam(":titre", $this->titre);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":date_due", $this->date_due);
        $stmt->bindParam(":statut", $this->statut);
        $stmt->bindParam(":priorite", $this->priorite);
        $stmt->bindParam(":gestionnaire_id", $this->gestionnaire_id);
        $stmt->bindParam(":date_creation", $this->date_creation);
        $stmt->bindParam(":ouvrier_id", $this->ouvrier_id, PDO::PARAM_INT | PDO::PARAM_NULL);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * @return PDOStatement
     */
    public function read() {
        return $this->readAll(); 
    }

    /**
     * @return bool True if record found and properties populated, false otherwise.
     */
    public function readOne() {
        $row = $this->readOneById($this->id); 
        if ($row) {
            $this->titre = $row['titre'];
            $this->description = $row['description'];
            $this->date_creation = $row['date_creation'];
            $this->date_due = $row['date_due'];
            $this->statut = $row['statut'];
            $this->priorite = $row['priorite'];
            $this->gestionnaire_id = $row['gestionnaire_id'];
            $this->ouvrier_id = $row['ouvrier_id'];
            return true;
        }
        return false;
    }

    /**
     * @return bool True on success, false on failure.
     */
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET
                    titre=:titre,
                    description=:description,
                    date_due=:date_due,
                    statut=:statut,
                    priorite=:priorite,
                    gestionnaire_id=:gestionnaire_id,
                    ouvrier_id=:ouvrier_id
                  WHERE
                    id=:id";

        $stmt = $this->conn->prepare($query);

        // Sanitize data
        $this->titre = $this->sanitize($this->titre);
        $this->description = $this->sanitize($this->description);
        $this->date_due = $this->sanitize($this->date_due);
        $this->statut = $this->sanitize($this->statut);
        $this->priorite = $this->sanitize($this->priorite);
        $this->gestionnaire_id = $this->sanitize($this->gestionnaire_id);
        $this->ouvrier_id = ($this->ouvrier_id !== null) ? $this->sanitize($this->ouvrier_id) : null;
        $this->id = $this->sanitize($this->id);

        // Bind values
        $stmt->bindParam(':titre', $this->titre);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':date_due', $this->date_due);
        $stmt->bindParam(':statut', $this->statut);
        $stmt->bindParam(':priorite', $this->priorite);
        $stmt->bindParam(':gestionnaire_id', $this->gestionnaire_id);
        $stmt->bindParam(':ouvrier_id', $this->ouvrier_id, PDO::PARAM_INT | PDO::PARAM_NULL);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }


    /**
     * @param int $ouvrier_id The ID of the ouvrier to assign.
     * @return bool True on success, false on failure.
     */
    public function assignToOuvrier($ouvrier_id) {
        $query = "UPDATE " . $this->table_name . " SET ouvrier_id=:ouvrier_id WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $this->id = $this->sanitize($this->id);
        $ouvrier_id_sanitized = $this->sanitize($ouvrier_id);

        $stmt->bindParam(':ouvrier_id', $ouvrier_id_sanitized, PDO::PARAM_INT);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            $this->ouvrier_id = $ouvrier_id; 
            return true;
        }
        return false;
    }

    /**
     * @return bool True on success, false on failure.
     */
    public function unassignWorker() {
        $query = "UPDATE " . $this->table_name . " SET ouvrier_id=NULL WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $this->id = $this->sanitize($this->id);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            $this->ouvrier_id = null; 
            return true;
        }
        return false;
    }

    /**
     * @param string $new_status The new status (e.g., 'En cours', 'Terminée').
     * @return bool True on success, false on failure.
     */
    public function updateStatus($new_status) {
        $query = "UPDATE " . $this->table_name . " SET statut=:statut WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $this->id = $this->sanitize($this->id);
        $new_status_sanitized = $this->sanitize($new_status);

        $stmt->bindParam(':statut', $new_status_sanitized);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            $this->statut = $new_status; 
            return true;
        }
        return false;
    }

    /**
     * @return array|false An associative array of ouvrier details, or false if not assigned.
     */
    public function getAssignedOuvrierDetails() {
        if (empty($this->ouvrier_id)) {
            return false; 
        }
        $query = "SELECT id, nom, prenom, email FROM ouvriers WHERE id = :ouvrier_id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":ouvrier_id", $this->ouvrier_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * @return array|false An associative array of manager details.
     */
    public function getManagerDetails() {
        $query = "SELECT id, nom, prenom, email FROM gestionnaires WHERE id = :gestionnaire_id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":gestionnaire_id", $this->gestionnaire_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * @param string $status The status to filter by.
     * @return PDOStatement
     */
    public function getTasksByStatus($status) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE statut = :statut ORDER BY date_due ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":statut", $this->sanitize($status));
        $stmt->execute();
        return $stmt;
    }

    /**
     * Get tasks by a specific priority.
     * @param string $priority The priority to filter by.
     * @return PDOStatement
     */
    public function getTasksByPriority($priority) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE priorite = :priorite ORDER BY date_due ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":priorite", $this->sanitize($priority));
        $stmt->execute();
        return $stmt;
    }
  
    public function getManagerForTask() {
        $query = "SELECT g.id, g.prenom, g.nom
                  FROM " . $this->table_name . " t
                  JOIN gestionnaires g ON t.gestionnaire_id = g.id
                  WHERE t.id = ?
                  LIMIT 0,1"; // Limit to 1 result as there's only one manager per task

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id); 
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return $row; 
        }

        return null; 
    }

    public function getAssignedWorkerForTask() {
        $query = "SELECT o.id, o.prenom, o.nom
                  FROM " . $this->table_name . " t
                  JOIN ouvriers o ON t.ouvrier_id = o.id
                  WHERE t.id = ? AND t.ouvrier_id IS NOT NULL
                  LIMIT 0,1"; 

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id); 
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return $row; 
        }

        return null;
    }
}

?>