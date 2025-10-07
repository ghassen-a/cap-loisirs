<?php
/**
 * Configuration de la base de données
 * Environnement de développement
 */

// Configuration de la connexion
define('DB_HOST', 'localhost');
define('DB_NAME', 'ran_cda_gestion');
define('DB_USER', 'ran_cda_user');
define('DB_PASS', 'RanCda2024!Secure');
define('DB_CHARSET', 'utf8mb4');

/**
 * Fonction pour obtenir une connexion PDO
 * @return PDO
 * @throws PDOException
 */
function getDatabase() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        error_log("Erreur de connexion à la base de données : " . $e->getMessage());
        throw new Exception("Erreur de connexion à la base de données");
    }
}
