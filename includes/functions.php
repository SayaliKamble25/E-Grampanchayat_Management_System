<?php
session_start();
require_once '../config/database.php';

class GrampanchayatSystem {
    private $conn;
    private $db;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    // Admin authentication
    public function login($username, $password) {
        try {
            $query = "SELECT * FROM admin_users WHERE username = :username AND password = MD5(:password)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":username", $username);
            $stmt->bindParam(":password", $password);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                return true;
            }
            return false;
        } catch(PDOException $exception) {
            return false;
        }
    }

    public function isLoggedIn() {
        return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }

    public function logout() {
        session_destroy();
    }

    // Dashboard statistics
    public function getDashboardStats() {
        try {
            $stats = array();
            
            // Total families
            $query = "SELECT COUNT(*) as total FROM families";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $stats['total_families'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // House tax statistics
            $query = "SELECT 
                        SUM(amount) as total_house_tax,
                        SUM(CASE WHEN paid_status = 1 THEN amount ELSE 0 END) as paid_house_tax
                      FROM taxes WHERE tax_type = 'house_tax'";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $house_tax = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['total_house_tax'] = $house_tax['total_house_tax'] ?? 0;
            $stats['paid_house_tax'] = $house_tax['paid_house_tax'] ?? 0;
            $stats['pending_house_tax'] = $stats['total_house_tax'] - $stats['paid_house_tax'];
            
            // Water tax statistics
            $query = "SELECT 
                        SUM(amount) as total_water_tax,
                        SUM(CASE WHEN paid_status = 1 THEN amount ELSE 0 END) as paid_water_tax
                      FROM taxes WHERE tax_type = 'water_tax'";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $water_tax = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['total_water_tax'] = $water_tax['total_water_tax'] ?? 0;
            $stats['paid_water_tax'] = $water_tax['paid_water_tax'] ?? 0;
            $stats['pending_water_tax'] = $stats['total_water_tax'] - $stats['paid_water_tax'];
            
            return $stats;
        } catch(PDOException $exception) {
            return false;
        }
    }

    // Family management
    public function createFamily($data) {
        try {
            $query = "INSERT INTO families (family_head, members, address, phone, aadhaar_numbers, created_at) 
                      VALUES (:family_head, :members, :address, :phone, :aadhaar_numbers, NOW())";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":family_head", $data['family_head']);
            $stmt->bindParam(":members", json_encode($data['members']));
            $stmt->bindParam(":address", $data['address']);
            $stmt->bindParam(":phone", $data['phone']);
            $stmt->bindParam(":aadhaar_numbers", json_encode($data['aadhaar_numbers']));
            return $stmt->execute();
        } catch(PDOException $exception) {
            return false;
        }
    }

    public function getFamilies() {
        try {
            $query = "SELECT * FROM families ORDER BY created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            return false;
        }
    }

    public function getFamily($id) {
        try {
            $query = "SELECT * FROM families WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            return false;
        }
    }

    public function updateFamily($id, $data) {
        try {
            $query = "UPDATE families SET 
                      family_head = :family_head,
                      members = :members,
                      address = :address,
                      phone = :phone,
                      aadhaar_numbers = :aadhaar_numbers
                      WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->bindParam(":family_head", $data['family_head']);
            $stmt->bindParam(":members", json_encode($data['members']));
            $stmt->bindParam(":address", $data['address']);
            $stmt->bindParam(":phone", $data['phone']);
            $stmt->bindParam(":aadhaar_numbers", json_encode($data['aadhaar_numbers']));
            return $stmt->execute();
        } catch(PDOException $exception) {
            return false;
        }
    }

    public function deleteFamily($id) {
        try {
            // First delete related taxes
            $query = "DELETE FROM taxes WHERE family_id = :family_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":family_id", $id);
            $stmt->execute();
            
            // Then delete family
            $query = "DELETE FROM families WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);
            return $stmt->execute();
        } catch(PDOException $exception) {
            return false;
        }
    }

    // Tax management
    public function generateTaxesForYear($year) {
        try {
            $families = $this->getFamilies();
            $created = 0;
            
            foreach ($families as $family) {
                // Check if house tax exists
                $query = "SELECT COUNT(*) as count FROM taxes WHERE family_id = :family_id AND tax_type = 'house_tax' AND year = :year";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(":family_id", $family['id']);
                $stmt->bindParam(":year", $year);
                $stmt->execute();
                
                if ($stmt->fetch(PDO::FETCH_ASSOC)['count'] == 0) {
                    $query = "INSERT INTO taxes (family_id, tax_type, year, amount, created_at) VALUES (:family_id, 'house_tax', :year, 5000, NOW())";
                    $stmt = $this->conn->prepare($query);
                    $stmt->bindParam(":family_id", $family['id']);
                    $stmt->bindParam(":year", $year);
                    $stmt->execute();
                    $created++;
                }
                
                // Check if water tax exists
                $query = "SELECT COUNT(*) as count FROM taxes WHERE family_id = :family_id AND tax_type = 'water_tax' AND year = :year";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(":family_id", $family['id']);
                $stmt->bindParam(":year", $year);
                $stmt->execute();
                
                if ($stmt->fetch(PDO::FETCH_ASSOC)['count'] == 0) {
                    $query = "INSERT INTO taxes (family_id, tax_type, year, amount, created_at) VALUES (:family_id, 'water_tax', :year, 2000, NOW())";
                    $stmt = $this->conn->prepare($query);
                    $stmt->bindParam(":family_id", $family['id']);
                    $stmt->bindParam(":year", $year);
                    $stmt->execute();
                    $created++;
                }
            }
            
            return $created;
        } catch(PDOException $exception) {
            return false;
        }
    }

    public function getTaxes($tax_type = null, $year = null) {
        try {
            $query = "SELECT t.*, f.family_head FROM taxes t 
                      INNER JOIN families f ON t.family_id = f.id";
            $conditions = array();
            
            if ($tax_type) {
                $conditions[] = "t.tax_type = :tax_type";
            }
            if ($year) {
                $conditions[] = "t.year = :year";
            }
            
            if (!empty($conditions)) {
                $query .= " WHERE " . implode(" AND ", $conditions);
            }
            
            $query .= " ORDER BY t.year DESC, f.family_head";
            
            $stmt = $this->conn->prepare($query);
            if ($tax_type) {
                $stmt->bindParam(":tax_type", $tax_type);
            }
            if ($year) {
                $stmt->bindParam(":year", $year);
            }
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            return false;
        }
    }

    public function payTax($family_id, $tax_type, $year) {
        try {
            $query = "UPDATE taxes SET paid_status = 1, paid_date = NOW() 
                      WHERE family_id = :family_id AND tax_type = :tax_type AND year = :year";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":family_id", $family_id);
            $stmt->bindParam(":tax_type", $tax_type);
            $stmt->bindParam(":year", $year);
            return $stmt->execute();
        } catch(PDOException $exception) {
            return false;
        }
    }
}
?>