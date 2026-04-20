<?php
// includes/AsteroidRepository.php
require_once __DIR__ . '/Database.php';

class AsteroidRepository {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getDashboardStats(): array {
        $stmt = $this->db->query("
            SELECT 
                COUNT(*) as total_asteroids,
                SUM(CASE WHEN is_potentially_hazardous = 1 THEN 1 ELSE 0 END) as hazardous,
                SUM(fs.resource_value_usd) as total_value
            FROM asteroids a
            LEFT JOIN feasibility_scores fs ON a.id = fs.asteroid_id AND fs.score_date = (SELECT MAX(score_date) FROM feasibility_scores)
        ");
        return $stmt->fetch() ?: [];
    }

    public function getTopTargets(int $limit = 3): array {
        $stmt = $this->db->prepare("
            SELECT a.id, a.name, fs.roi_score, fs.feasibility_tier, fs.resource_value_usd, st.type_code
            FROM asteroids a
            JOIN feasibility_scores fs ON a.id = fs.asteroid_id
            LEFT JOIN spectral_types st ON a.spectral_type_id = st.id
            WHERE fs.score_date = (SELECT MAX(score_date) FROM feasibility_scores)
            ORDER BY fs.roi_score DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCatalogCount(string $type = '', bool $hazardousOnly = false): int {
        $sql = "SELECT COUNT(*) FROM asteroids a LEFT JOIN spectral_types st ON a.spectral_type_id = st.id";
        $where = [];
        $params = [];

        if ($type !== '') {
            $where[] = "st.type_code = :type";
            $params[':type'] = $type;
        }
        if ($hazardousOnly) {
            $where[] = "a.is_potentially_hazardous = 1";
        }

        if (count($where) > 0) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function getCatalog(int $limit, int $offset, string $type = '', bool $hazardousOnly = false): array {
        $sql = "
            SELECT a.id, a.name, a.estimated_diameter_max_km, a.is_potentially_hazardous, 
                   st.type_code, ac.class_name
            FROM asteroids a
            LEFT JOIN spectral_types st ON a.spectral_type_id = st.id
            LEFT JOIN asteroid_classes ac ON a.class_id = ac.id
        ";
        
        $where = [];
        $params = [];

        if ($type !== '') {
            $where[] = "st.type_code = :type";
            $params[':type'] = $type;
        }
        if ($hazardousOnly) {
            $where[] = "a.is_potentially_hazardous = 1";
        }

        if (count($where) > 0) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        $sql .= " ORDER BY a.name ASC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllSpectralTypes(): array {
        return $this->db->query("SELECT type_code FROM spectral_types ORDER BY type_code ASC")->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getAsteroidById(string $id): ?array {
        $stmt = $this->db->prepare("
            SELECT a.*, st.type_code, st.description as type_desc, ac.class_name, ac.description as class_desc,
                   od.min_orbit_dist_au, od.orbital_period_days, od.eccentricity,
                   fs.roi_score, fs.feasibility_tier, fs.resource_value_usd, fs.delta_v_kms
            FROM asteroids a
            LEFT JOIN spectral_types st ON a.spectral_type_id = st.id
            LEFT JOIN asteroid_classes ac ON a.class_id = ac.id
            LEFT JOIN orbital_data od ON a.id = od.asteroid_id
            LEFT JOIN feasibility_scores fs ON a.id = fs.asteroid_id AND fs.score_date = (SELECT MAX(score_date) FROM feasibility_scores WHERE asteroid_id = a.id)
            WHERE a.id = :id
        ");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function getMineralComposition(string $id): array {
        $stmt = $this->db->prepare("SELECT * FROM mineral_composition WHERE asteroid_id = :id ORDER BY estimated_pct DESC");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public function getResearcherNotes(string $id): array {
        $stmt = $this->db->prepare("SELECT * FROM researcher_notes WHERE asteroid_id = :id ORDER BY created_at DESC");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public function addResearcherNote(string $id, string $name, string $text): bool {
        $stmt = $this->db->prepare("INSERT INTO researcher_notes (asteroid_id, researcher_name, note_text) VALUES (:id, :name, :text)");
        return $stmt->execute([
            ':id' => $id,
            ':name' => htmlspecialchars(trim($name)),
            ':text' => htmlspecialchars(trim($text))
        ]);
    }

    public function getFeasibilityRankings(int $limit = 50): array {
        $stmt = $this->db->prepare("
            SELECT a.id, a.name, fs.roi_score, fs.feasibility_tier, fs.resource_value_usd, fs.delta_v_kms
            FROM feasibility_scores fs
            JOIN asteroids a ON fs.asteroid_id = a.id
            WHERE fs.score_date = (SELECT MAX(score_date) FROM feasibility_scores)
            ORDER BY fs.roi_score DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // New method for charting ROI vs Delta-V
    public function getChartData(int $limit = 10): array {
        $stmt = $this->db->prepare("
            SELECT a.name, fs.roi_score, fs.resource_value_usd, fs.delta_v_kms
            FROM feasibility_scores fs
            JOIN asteroids a ON fs.asteroid_id = a.id
            WHERE fs.score_date = (SELECT MAX(score_date) FROM feasibility_scores)
            ORDER BY fs.roi_score DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // New method for Resource Map - Minerals by Asteroid
    public function getResourceMap(string $mineralFilter = ''): array {
        $sql = "
            SELECT 
                mc.mineral_name, 
                a.id AS asteroid_id,
                a.name AS asteroid_name, 
                mc.estimated_pct, 
                (mc.estimated_pct / 100 * a.mass_kg * mc.value_per_tonne_usd / 1000) AS mineral_value_usd
            FROM mineral_composition mc
            JOIN asteroids a ON mc.asteroid_id = a.id
        ";
        
        $params = [];
        if ($mineralFilter !== '') {
            $sql .= " WHERE mc.mineral_name LIKE :mineral";
            $params[':mineral'] = "%$mineralFilter%";
        }

        $sql .= " ORDER BY mc.mineral_name ASC, mineral_value_usd DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
