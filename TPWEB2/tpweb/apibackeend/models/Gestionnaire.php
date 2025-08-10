<?php
// apibackend/models/Gestionnaire.php
require_once 'BaseModel.php';

class Gestionnaire extends BaseModel {
    protected $table_name = "gestionnaires";

    // Object properties
    public $id;
    public $nom;
    public $prenom;
    public $email;
    public $mot_de_passe; // Will store hashed password
    public $date_creation;

    // Constructor with $db as database connection
    public function __construct($db) {
        parent::__construct($db);
        $this->table_name = "gestionnaires"; // Redundant, but harmless if already set in BaseModel
    }

    /**
     * Create a new gestionnaire.
     * Hashes the password before insertion.
     * @return bool True on success, false on failure.
     */
    public function create() {
        // Check if email already exists
        if ($this->emailExists($this->email)) {
            // It's good practice to handle this at the model level
            // but the controller should also explicitly check for duplicate emails.
            return false;
        }

        $query = "INSERT INTO " . $this->table_name . "
                  SET
                    nom=:nom,
                    prenom=:prenom,
                    email=:email,
                    mot_de_passe=:mot_de_passe,
                    date_creation=:date_creation";

        $stmt = $this->conn->prepare($query);

        // Sanitize and hash data
        $this->nom = $this->sanitize($this->nom);
        $this->prenom = $this->sanitize($this->prenom);
        $this->email = $this->sanitize($this->email);
        $this->mot_de_passe = password_hash($this->mot_de_passe, PASSWORD_BCRYPT); // Hash password
        $this->date_creation = date('Y-m-d H:i:s');

        // Bind values
        $stmt->bindParam(":nom", $this->nom);
        $stmt->bindParam(":prenom", $this->prenom);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":mot_de_passe", $this->mot_de_passe);
        $stmt->bindParam(":date_creation", $this->date_creation);

        try {
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            // Log the error for debugging, but don't expose it in production
            error_log("Gestionnaire creation error: " . $e->getMessage());
        }
        return false;
    }

    /**
     * Checks if a given email already exists in the database.
     * @param string $email The email to check.
     * @return bool True if email exists, false otherwise.
     */
    public function emailExists($email) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return ($stmt->rowCount() > 0);
    }

    /**
     * Read all gestionnaires.
     * @return PDOStatement
     */
    public function read() {
        return $this->readAll(); // Using inherited method
    }

    /**
     * Read single gestionnaire by ID.
     * Populates object properties if found.
     * @return bool True if record found and properties populated, false otherwise.
     */
    public function readOne() {
        // Ensure ID is set before calling the base method
        if (empty($this->id)) {
            return false;
        }
        $row = $this->readOneById($this->id); // Using inherited method
        if ($row) {
            $this->nom = $row['nom'];
            $this->prenom = $row['prenom'];
            $this->email = $row['email'];
            $this->date_creation = $row['date_creation'];
            // Do not expose password hash by setting it here from DB
            return true;
        }
        return false;
    }

    /**
     * Update a gestionnaire.
     * Excludes password from this update.
     * @return bool True on success, false on failure.
     */
    public function update() {
        // If email is being updated, check for duplicates (excluding the current user's email)
        $currentEmailQuery = "SELECT email FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $currentEmailStmt = $this->conn->prepare($currentEmailQuery);
        $currentEmailStmt->bindParam(":id", $this->id);
        $currentEmailStmt->execute();
        $currentEmailRow = $currentEmailStmt->fetch(PDO::FETCH_ASSOC);

        if ($currentEmailRow && $currentEmailRow['email'] !== $this->email) {
            // If email is changed, check if the new email already exists
            if ($this->emailExists($this->email)) {
                return false; // New email is already in use
            }
        }

        $query = "UPDATE " . $this->table_name . "
                  SET
                    nom=:nom,
                    prenom=:prenom,
                    email=:email
                  WHERE
                    id=:id";

        $stmt = $this->conn->prepare($query);

        // Sanitize data
        $this->nom = $this->sanitize($this->nom);
        $this->prenom = $this->sanitize($this->prenom);
        $this->email = $this->sanitize($this->email);
        $this->id = $this->sanitize($this->id);

        // Bind values
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':prenom', $this->prenom);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':id', $this->id);

        try {
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            error_log("Gestionnaire update error: " . $e->getMessage());
        }
        return false;
    }

    /**
     * Update a gestionnaire's password.
     * @return bool True on success, false on failure.
     */
    public function updatePassword() {
        $query = "UPDATE " . $this->table_name . " SET mot_de_passe=:mot_de_passe WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $this->mot_de_passe = password_hash($this->mot_de_passe, PASSWORD_BCRYPT);
        $this->id = $this->sanitize($this->id);

        $stmt->bindParam(':mot_de_passe', $this->mot_de_passe);
        $stmt->bindParam(':id', $this->id);

        try {
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            error_log("Gestionnaire password update error: " . $e->getMessage());
        }
        return false;
    }

    /**
     * Authenticate a gestionnaire by email and password.
     * Populates object properties if successful.
     * @return bool True on successful authentication, false otherwise.
     */
    public function login() {
        $query = "SELECT id, nom, prenom, email, mot_de_passe
                  FROM " . $this->table_name . "
                  WHERE email = :email
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $this->email = $this->sanitize($this->email); // Sanitize email before binding
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify password
        if ($row && password_verify($this->mot_de_passe, $row['mot_de_passe'])) {
            $this->id = $row['id'];
            $this->nom = $row['nom'];
            $this->prenom = $row['prenom'];
            $this->email = $row['email']; // Set email for consistency
            // Do not store plain password
            return true;
        }
        return false;
    }

    /**
     * Get all workers managed by this gestionnaire.
     * @return PDOStatement
     */
    public function getManagedOuvriers() {
        // Ensure gestionnaire ID is set
        if (empty($this->id)) {
            return false; // Or throw an exception
        }
        $query = "SELECT id, nom, prenom, email, date_embauche FROM ouvriers WHERE gestionnaire_id = :gestionnaire_id ORDER BY nom, prenom";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":gestionnaire_id", $this->id);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Get all tasks created/assigned by this gestionnaire.
     * @return PDOStatement
     */
    public function getCreatedTasks() {
        // Ensure gestionnaire ID is set
        if (empty($this->id)) {
            return false; // Or throw an exception
        }
        $query = "SELECT id, titre, description, statut, priorite, date_creation, date_limite FROM taches WHERE gestionnaire_id = :gestionnaire_id ORDER BY date_creation DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":gestionnaire_id", $this->id);
        $stmt->execute();
        return $stmt;
    }
}
?>