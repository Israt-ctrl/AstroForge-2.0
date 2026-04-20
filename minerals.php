<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

$mineralFilter = $_GET['mineral'] ?? '';

if ($mineralFilter) {
    $repo->logActivity($_SESSION['user_id'], 'Map Resource', "Searched resource map for: $mineralFilter");
} else {
    $repo->logActivity($_SESSION['user_id'], 'View Resource Map', 'Viewed the global resource map.');
}

require_once 'includes/header.php';
$minerals = $repo->getUniqueMinerals();
$mapData = $repo->getResourceMap($mineralFilter);
?>

<div style="display: flex; gap: 2rem; align-items: center; margin-bottom: 2rem;">
    <div style="flex: 1;">
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem; color: var(--accent-blue);">Resource Map</h1>
        <p style="color: var(--text-secondary); font-size: 1.1rem;">
            Discover which asteroids contain specific minerals. Filter by resource type to find the most abundant deposits in the Near-Earth catalog.
        </p>
    </div>
    
    <div style="background: var(--bg-card); padding: 1.5rem; border-radius: 8px; border: 1px solid var(--border-color); box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <form method="GET" style="display: flex; gap: 1rem; align-items: flex-end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label style="font-size: 0.9rem;">Target Resource</label>
                <select name="mineral" style="min-width: 200px;">
                    <option value="">All Minerals</option>
                    <?php foreach ($minerals as $m): ?>
                        <option value="<?php echo htmlspecialchars($m); ?>" <?php echo ($mineralFilter === $m) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($m); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn">Search Map</button>
        </form>
    </div>
</div>

<div style="overflow-x: auto;">
    <table>
        <thead>
            <tr>
                <th>Resource</th>
                <th>Target Asteroid</th>
                <th>Estimated Percentage</th>
                <th>Total Dollar Value in Asteroid</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mapData as $row): ?>
            <tr>
                <td style="font-weight: 600; color: var(--text-primary);"><i class="fa-solid fa-gem" style="color: var(--text-secondary);"></i> <?php echo htmlspecialchars($row['mineral_name']); ?></td>
                <td style="font-weight: 600; color: var(--accent-blue);"><?php echo htmlspecialchars($row['asteroid_name']); ?></td>
                <td>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <span style="width: 3rem; font-size: 0.9rem;"><?php echo number_format($row['estimated_pct'], 1); ?>%</span>
                        <div style="flex-grow: 1; height: 6px; background: var(--bg-light); border-radius: 3px; overflow: hidden; border: 1px solid var(--border-color);">
                            <div style="height: 100%; width: <?php echo min(100, $row['estimated_pct']); ?>%; background: var(--accent-blue);"></div>
                        </div>
                    </div>
                </td>
                <td style="color: var(--accent-green); font-weight: 600;">$<?php echo number_format($row['total_value']); ?></td>
                <td><a href="asteroid_detail.php?id=<?php echo urlencode($row['asteroid_id']); ?>" class="btn btn-outline" style="padding: 0.25rem 0.75rem; font-size: 0.8rem;">View Target</a></td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($mapData)): ?>
            <tr>
                <td colspan="5" style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                    No resources found. Try running the import script to populate the database.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
