<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Chart Data (for JS)
$chartData = $repo->getChartData(20);
$rankings = $repo->getFeasibilityRankings(50);
?>

<div style="max-width: 800px; margin: 0 auto; margin-bottom: 3rem; text-align: center;">
    <h1 style="font-size: 2.5rem; margin-bottom: 1rem; color: var(--text-primary);">ROI Calculation Methodology</h1>
    <p style="color: var(--text-secondary); font-size: 1.1rem; line-height: 1.8;">
        The database utilizes a normalized return-on-investment (ROI) algorithm bridging orbital mechanics and commodity economics.
    </p>
</div>

<div class="card" style="margin-bottom: 4rem;">
    <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-chart-line" style="color: var(--accent-blue);"></i> Cost vs. Value Matrix</h3>
    <div class="chart-container">
        <canvas id="roiChart" data-chart-data="<?php echo htmlspecialchars(json_encode($chartData), ENT_QUOTES, 'UTF-8'); ?>"></canvas>
    </div>
</div>

<div class="card" style="margin-bottom: 4rem;">
    <h3 style="margin-bottom: 1.5rem; color: var(--accent-blue);"><i class="fa-solid fa-calculator"></i> The ROI Mathematical Formula</h3>
    
    <div style="background: rgba(0,0,0,0.3); padding: 1.5rem; border-radius: 8px; font-family: 'JetBrains Mono', monospace; font-size: 1.1rem; text-align: center; margin-bottom: 1.5rem; border: 1px solid var(--glass-border);">
        <span style="color: var(--accent-purple);">ROI Score</span> = 
        <span style="color: var(--accent-green);">(Total Mineral Value)</span> / 
        <span style="color: var(--accent-red);">(Mission Cost Proxy)</span> × 10
    </div>

    <div class="grid" style="margin-top: 0;">
        <div style="padding: 1rem; border-left: 3px solid var(--accent-green);">
            <strong style="color: var(--accent-green); display: block; margin-bottom: 0.5rem;">1. Total Mineral Value ($)</strong>
            <p style="color: var(--text-secondary); font-size: 0.9rem;">
                Calculated by finding the asteroid's total mass (Volume × 2,000 kg/m³ density), multiplying by the % composition of each mineral (Iron, Platinum, etc.), and converting to USD based on current market rates.
            </p>
        </div>
        
        <div style="padding: 1rem; border-left: 3px solid var(--accent-red);">
            <strong style="color: var(--accent-red); display: block; margin-bottom: 0.5rem;">2. Mission Cost Proxy ($)</strong>
            <p style="color: var(--text-secondary); font-size: 0.9rem;">
                True Delta-V (Δv) requires complex physics solvers. As a proxy, we use Minimum Orbit Intersection Distance (MOID). We estimate baseline mission costs at roughly $500,000,000 per AU of orbital distance.
            </p>
        </div>
        
        <div style="padding: 1rem; border-left: 3px solid var(--accent-purple);">
            <strong style="color: var(--accent-purple); display: block; margin-bottom: 0.5rem;">3. Normalization (0-100)</strong>
            <p style="color: var(--text-secondary); font-size: 0.9rem;">
                The raw Value-to-Cost ratio is multiplied by 10 and capped at a maximum score of 100. Asteroids scoring above 75 are marked as <span style="color: var(--accent-green); font-weight: bold;">Excellent</span> mission candidates.
            </p>
        </div>
    </div>
</div>

<h2 style="margin-bottom: 1.5rem;"><i class="fa-solid fa-list-ol"></i> Current Mission Targets</h2>
<div style="overflow-x: auto;">
    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Asteroid Name</th>
                <th>Est. Resource Value</th>
                <th>Delta-V Proxy</th>
                <th>Tier</th>
                <th>ROI Score</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $rank = 1; foreach ($rankings as $row): ?>
            <tr>
                <td style="color: var(--text-secondary);">#<?php echo $rank++; ?></td>
                <td style="font-weight: 600; color: var(--text-primary);"><?php echo htmlspecialchars($row['name']); ?></td>
                <td style="color: var(--accent-green); font-weight: 600;">$<?php echo number_format($row['resource_value_usd']); ?></td>
                <td><?php echo number_format($row['delta_v_kms'], 3); ?> km/s</td>
                <td><span class="badge <?php echo $row['feasibility_tier']; ?>"><?php echo strtoupper($row['feasibility_tier']); ?></span></td>
                <td style="font-weight: 800; color: var(--accent-blue);"><?php echo $row['roi_score']; ?></td>
                <td><a href="asteroid_detail.php?id=<?php echo urlencode($row['id']); ?>" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Deep Dive</a></td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($rankings)): ?>
            <tr>
                <td colspan="7" style="text-align: center; padding: 2rem;">No rankings generated.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
