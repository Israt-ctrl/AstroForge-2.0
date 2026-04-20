<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$search = $_GET['mineral'] ?? '';
$minerals_data = $repo->getResourceMap($search);

// Group the data by mineral for display
$grouped = [];
foreach ($minerals_data as $row) {
    $min = $row['mineral_name'];
    if (!isset($grouped[$min])) {
        $grouped[$min] = [
            'total_value' => 0,
            'asteroids' => []
        ];
    }
    $grouped[$min]['total_value'] += $row['mineral_value_usd'];
    $grouped[$min]['asteroids'][] = $row;
}
?>

<div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-end;">
    <div>
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem; color: var(--accent-purple);"><i class="fa-solid fa-gem"></i> Resource Map</h1>
        <p style="color: var(--text-secondary);">Minerals by Asteroid — Track specific resources across the solar system.</p>
    </div>
    <form method="GET" action="resource_map.php" style="display: flex; gap: 1rem;">
        <div class="form-group" style="margin: 0; width: 300px;">
            <input type="text" name="mineral" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search mineral (e.g. Platinum, Iron)..." style="background: var(--glass-bg);">
        </div>
        <button type="submit" class="btn"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
        <?php if ($search): ?>
            <a href="resource_map.php" class="btn btn-outline">Clear</a>
        <?php endif; ?>
    </form>
</div>

<?php if (empty($grouped)): ?>
    <div class="card" style="text-align: center; padding: 4rem 2rem;">
        <i class="fa-solid fa-gem" style="font-size: 3rem; color: var(--text-secondary); margin-bottom: 1rem; opacity: 0.5;"></i>
        <p style="color: var(--text-secondary); font-size: 1.1rem;">No minerals found matching "<?php echo htmlspecialchars($search); ?>".</p>
    </div>
<?php else: ?>
    <?php foreach ($grouped as $mineral => $data): ?>
        <div class="card" style="margin-bottom: 2rem; border-color: var(--accent-purple);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px solid var(--glass-border); padding-bottom: 1rem;">
                <h2 style="color: var(--text-primary); font-size: 1.5rem;">
                    <?php echo htmlspecialchars($mineral); ?>
                </h2>
                <div style="text-align: right;">
                    <div style="font-size: 0.85rem; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em;">Total Tracked Value</div>
                    <div style="font-size: 1.25rem; font-weight: 800; color: var(--accent-green);">$<?php echo number_format($data['total_value']); ?></div>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table style="margin-top: 0; border: none; background: transparent;">
                    <thead>
                        <tr>
                            <th style="background: rgba(255,255,255,0.02); border-top-left-radius: 8px;">Asteroid Target</th>
                            <th style="background: rgba(255,255,255,0.02);">Composition %</th>
                            <th style="background: rgba(255,255,255,0.02); text-align: right; border-top-right-radius: 8px;">Estimated Value (USD)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['asteroids'] as $ast): ?>
                            <tr>
                                <td>
                                    <a href="asteroid_detail.php?id=<?php echo urlencode($ast['asteroid_id']); ?>" style="color: var(--accent-blue); font-weight: 600;">
                                        <?php echo htmlspecialchars($ast['asteroid_name']); ?>
                                    </a>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div style="flex: 1; height: 6px; background: rgba(255,255,255,0.1); border-radius: 3px; overflow: hidden; max-width: 150px;">
                                            <div style="height: 100%; width: <?php echo min(100, $ast['estimated_pct']); ?>%; background: var(--accent-purple);"></div>
                                        </div>
                                        <span class="font-mono"><?php echo number_format($ast['estimated_pct'], 1); ?>%</span>
                                    </div>
                                </td>
                                <td style="text-align: right; font-family: 'JetBrains Mono', monospace; color: var(--text-primary);">
                                    $<?php echo number_format($ast['mineral_value_usd']); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
