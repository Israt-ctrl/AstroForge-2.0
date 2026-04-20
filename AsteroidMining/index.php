<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Using OOP AsteroidRepository
$stats = $repo->getDashboardStats();
$top_targets = $repo->getTopTargets(3);
?>

<div style="margin-bottom: 3rem; text-align: center;">
    <h1 style="font-size: 3.5rem; margin-bottom: 1rem; background: linear-gradient(to right, var(--accent-blue), var(--accent-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Targeting the Future of Space Economy</h1>
    <p style="color: var(--text-secondary); font-size: 1.25rem;">Analyzing orbital mechanics and mineral compositions of Near-Earth Objects.</p>
</div>

<div class="grid">
    <div class="card" style="text-align: center;">
        <div style="font-size: 2.5rem; color: var(--accent-blue); font-weight: 800;"><?php echo number_format($stats['total_asteroids'] ?? 0); ?></div>
        <div style="color: var(--text-secondary);"><i class="fa-solid fa-meteor"></i> Asteroids Analyzed</div>
    </div>
    <div class="card" style="text-align: center;">
        <div style="font-size: 2.5rem; color: var(--accent-red); font-weight: 800;"><?php echo number_format($stats['hazardous'] ?? 0); ?></div>
        <div style="color: var(--text-secondary);"><i class="fa-solid fa-triangle-exclamation"></i> Potentially Hazardous</div>
    </div>
    <div class="card" style="text-align: center;">
        <div style="font-size: 2.5rem; color: var(--accent-green); font-weight: 800;">$<?php echo number_format(($stats['total_value'] ?? 0) / 1000000000, 2); ?>B</div>
        <div style="color: var(--text-secondary);"><i class="fa-solid fa-sack-dollar"></i> Total Est. Mineral Value</div>
    </div>
</div>

<h2 style="margin-top: 3rem; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
    Top Mining Targets
    <a href="catalog.php" class="btn btn-outline" style="font-size: 1rem;"><i class="fa-solid fa-list"></i> View Full Catalog</a>
</h2>

<div class="grid">
    <?php foreach ($top_targets as $target): ?>
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <h3><?php echo htmlspecialchars($target['name']); ?></h3>
            <span class="badge <?php echo $target['feasibility_tier']; ?>"><?php echo strtoupper($target['feasibility_tier']); ?></span>
        </div>
        <p style="color: var(--text-secondary); margin-bottom: 1rem;">Type <?php echo htmlspecialchars($target['type_code']); ?> Asteroid</p>
        
        <div style="margin-bottom: 1rem;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.9rem;">
                <span>ROI Score</span>
                <span style="font-weight: 700; color: var(--accent-blue);"><?php echo htmlspecialchars($target['roi_score']); ?>/100</span>
            </div>
            <div style="background: rgba(255,255,255,0.05); height: 8px; border-radius: 4px; overflow: hidden; box-shadow: inset 0 1px 3px rgba(0,0,0,0.5);">
                <div style="width: <?php echo min(100, max(0, $target['roi_score'])); ?>%; background: linear-gradient(90deg, var(--accent-blue), var(--accent-purple)); height: 100%;"></div>
            </div>
        </div>
 
        <div style="margin-bottom: 1.5rem;">
            <span style="color: var(--text-secondary); font-size: 0.9rem;">Est. Value:</span>
            <span style="font-weight: 700; color: var(--accent-green); display: block; font-size: 1.25rem;">$<?php echo number_format($target['resource_value_usd']); ?></span>
        </div>

        <a href="asteroid_detail.php?id=<?php echo urlencode($target['id']); ?>" class="btn" style="width: 100%;"><i class="fa-solid fa-microscope"></i> Analyze Target</a>
    </div>
    <?php endforeach; ?>
    
    <?php if (empty($top_targets)): ?>
    <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem;">
        <i class="fa-solid fa-database" style="font-size: 3rem; color: var(--text-secondary); margin-bottom: 1rem; opacity: 0.5;"></i>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; font-size: 1.1rem;">No data available. Please run the setup script and import data.</p>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
