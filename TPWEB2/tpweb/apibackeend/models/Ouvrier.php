<?php
require_once 'BaseModel.php';

class Ouvrier extends BaseModel {
    protected $table_name = "ouvriers";

    public $id;
    public $nom;
    public $prenom;
    public $email;
    public $telephone;
    public $gestionnaire_id; 
    public $date_embauche;

    public function __construct($db) {
        parent::__construct($db);
        $this->table_name = "ouvriers";
    }


    /**
     * @return bool True on success, false on failure.
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET
                    nom=:nom,
                    prenom=:prenom,
                    email=:email,
                    telephone=:telephone,
                    gestionnaire_id=:gestionnaire_id,
                    date_embauche=:date_embauche";

        $stmt = $this->conn->prepare($query);

        $this->nom = $this->sanitize($this->nom);
        $this->prenom = $this->sanitize($this->prenom);
        $this->email = $this->sanitize($this->email);
        $this->telephone = $this->sanitize($this->telephone);
        $this->gestionnaire_id = $this->sanitize($this->gestionnaire_id);
        $this->date_embauche = $this->sanitize($this->date_embauche);

        $stmt->bindParam(":nom", $this->nom);
        $stmt->bindParam(":prenom", $this->prenom);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":telephone", $this->telephone);
        $stmt->bindParam(":gestionnaire_id", $this->gestionnaire_id);
        $stmt->bindParam(":date_embauche", $this->date_embauche);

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
            $this->nom = $row['nom'];
            $this->prenom = $row['prenom'];
            $this->email = $row['email'];
            $this->telephone = $row['telephone'];
            $this->gestionnaire_id = $row['gestionnaire_id'];
            $this->date_embauche = $row['date_embauche'];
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
                    nom=:nom,
                    prenom=:prenom,
                    email=:email,
                    telephone=:telephone,
                    gestionnaire_id=:gestionnaire_id,
                    date_embauche=:date_embauche
                  WHERE
                    id=:id";

        $stmt = $this->conn->prepare($query);

        $this->nom = $this->sanitize($this->nom);
        $this->prenom = $this->sanitize($this->prenom);
        $this->email = $this->sanitize($this->email);
        $this->telephone = $this->sanitize($this->telephone);
        $this->gestionnaire_id = $this->sanitize($this->gestionnaire_id);
        $this->date_embauche = $this->sanitize($this->date_embauche);
        $this->id = $this->sanitize($this->id);

        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':prenom', $this->prenom);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':telephone', $this->telephone);
        $stmt->bindParam(':gestionnaire_id', $this->gestionnaire_id);
        $stmt->bindParam(':date_embauche', $this->date_embauche);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }


    /**
     * @return PDOStatement
     */
    public function getAssignedTasks() {
        $query = "SELECT * FROM taches WHERE ouvrier_id = :ouvrier_id ORDER BY date_creation DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":ouvrier_id", $this->id);
        $stmt->execute();
        return $stmt;
    }

    /**
     * @return array|false An associative array of manager details, or false if not found.
     */
    public function getManagerDetails() {
        if (empty($this->gestionnaire_id)) {
            return false; 
        }
        $query = "SELECT id, nom, prenom, email FROM gestionnaires WHERE id = :gestionnaire_id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":gestionnaire_id", $this->gestionnaire_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * @param int $new_gestionnaire_id The ID of the new manager.
     * @return bool True on success, false on failure.
     */
    public function assignToManager($new_gestionnaire_id) {
        $query = "UPDATE " . $this->table_name . " SET gestionnaire_id=:new_gestionnaire_id WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $this->id = $this->sanitize($this->id);
        $new_gestionnaire_id = $this->sanitize($new_gestionnaire_id);

        $stmt->bindParam(':new_gestionnaire_id', $new_gestionnaire_id);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            $this->gestionnaire_id = $new_gestionnaire_id; 
            return true;
        }
        return false;
    }
}
?>