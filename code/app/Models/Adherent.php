<?php

class Adherent {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM Adherents ORDER BY nom, prenom");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM Adherents WHERE numAdherent = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): bool {
        $sql = "INSERT INTO Adherents (nom, prenom, adresse, codePostal, ville, dateNaissance) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['adresse'],
            $data['codePostal'],
            $data['ville'],
            $data['dateNaissance']
        ]);
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE Adherents 
                SET nom = ?, prenom = ?, adresse = ?, codePostal = ?, ville = ?, dateNaissance = ?
                WHERE numAdherent = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['adresse'],
            $data['codePostal'],
            $data['ville'],
            $data['dateNaissance'],
            $id
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM Adherents WHERE numAdherent = ?");
        return $stmt->execute([$id]);
    }
}
