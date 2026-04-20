<?php
require_once 'includes/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: catalog.php");
    exit;
}

// Handle form submission via OOP Repository
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['note_text'])) {
    $researcher_name = $_POST['researcher_name'] ?? 'Anonymous Scientist';
    $note_text = $_POST['note_text'];
    
    $repo->addResearcherNote($id, $researcher_name, $note_text);
    
    header("Location: asteroid_detail.php?id=" . urlencode($id));
    exit;
}

// Fetch Data via Repository
$asteroid = $repo->getAsteroidById($id);
if (!$asteroid) {
    die("Asteroid not found.");
}

$minerals = $repo->getMineralComposition($id);
$notes = $repo->getResearcherNotes($id);

require_once 'includes/header.php';
?>

<div style="margin-bottom: 2rem;">
    <a href="catalog.php" class="btn btn-outline" style="padding: 0.5rem 1rem; border-radius: 8px;"><i class="fa-solid fa-arrow-left"></i> Back to Catalog</a>
</div>

<div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="font-size: 3.5rem; margin-bottom: 0.5rem; background: linear-gradient(to right, var(--accent-blue), var(--accent-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            <?php echo htmlspecialchars($asteroid['name']); ?>
        </h1>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <span class="badge" style="background: rgba(255,255,255,0.05); color: var(--text-secondary); border: 1px solid var(--glass-border);"><i class="fa-solid fa-fingerprint"></i> <?php echo htmlspecialchars($asteroid['id']); ?></span>
            <span class="badge" style="background: rgba(255,255,255,0.05); color: var(--text-secondary); border: 1px solid var(--glass-border);"><i class="fa-solid fa-orbit"></i> Class: <?php echo htmlspecialchars($asteroid['class_name']); ?></span>
            <?php if($asteroid['is_potentially_hazardous']): ?>
                <span class="badge poor"><i class="fa-solid fa-triangle-exclamation"></i> HAZARDOUS</span>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if($asteroid['nasa_jpl_url']): ?>
        <a href="<?php echo htmlspecialchars($asteroid['nasa_jpl_url']); ?>" target="_blank" class="btn"><i class="fa-solid fa-external-link-alt"></i> View on NASA JPL</a>
    <?php endif; ?>
</div>

<div class="grid" style="grid-template-columns: 2fr 1fr; align-items: start;">
    <!-- Left Column -->
    <div style="display: flex; flex-direction: column; gap: 2rem;">
        
        <!-- Orbital & Physical Stats -->
        <div class="card">
            <h3><i class="fa-solid fa-earth-americas" style="color: var(--accent-blue);"></i> Orbital & Physical Characteristics</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-top: 1.5rem;">
                <div style="background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 12px; border: 1px solid var(--glass-border);">
                    <span style="color: var(--text-secondary); display: block; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Estimated Mass</span>
                    <strong style="font-size: 1.25rem; color: var(--text-primary);"><?php echo number_format($asteroid['mass_kg'] / 1e9, 2); ?> B kg</strong>
                </div>
                <div style="background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 12px; border: 1px solid var(--glass-border);">
                    <span style="color: var(--text-secondary); display: block; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Min Orbit Intersect</span>
                    <strong style="font-size: 1.25rem; color: var(--text-primary);"><?php echo number_format($asteroid['min_orbit_dist_au'], 4); ?> AU</strong>
                </div>
                <div style="background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 12px; border: 1px solid var(--glass-border);">
                    <span style="color: var(--text-secondary); display: block; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Est. Max Diameter</span>
                    <strong style="font-size: 1.25rem; color: var(--text-primary);"><?php echo number_format($asteroid['estimated_diameter_max_km'], 3); ?> km</strong>
                </div>
                <div style="background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 12px; border: 1px solid var(--glass-border);">
                    <span style="color: var(--text-secondary); display: block; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Orbital Period</span>
                    <strong style="font-size: 1.25rem; color: var(--text-primary);"><?php echo number_format($asteroid['orbital_period_days'], 2); ?> days</strong>
                </div>
            </div>
        </div>

        <!-- Mineral Composition -->
        <div class="card">
            <h3><i class="fa-solid fa-gem" style="color: var(--accent-purple);"></i> Estimated Mineral Composition</h3>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem; font-size: 0.95rem;">Based on Spectral Type: <strong style="color: var(--text-primary);"><?php echo htmlspecialchars($asteroid['type_code']); ?></strong> (<?php echo htmlspecialchars($asteroid['type_desc']); ?>)</p>
            
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Mineral</th>
                            <th>Est. Percentage</th>
                            <th>Market Value / Tonne</th>
                            <th>Total Value Contrib.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($minerals as $min): 
                            $contribution = ($min['estimated_pct'] / 100) * $asteroid['mass_kg'] * ($min['value_per_tonne_usd'] / 1000);
                        ?>
                        <tr>
                            <td><i class="fa-solid fa-cubes" style="color: var(--text-secondary); margin-right: 0.5rem;"></i> <?php echo htmlspecialchars($min['mineral_name']); ?></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <span style="width: 3rem;"><?php echo number_format($min['estimated_pct'], 1); ?>%</span>
                                    <div style="flex-grow: 1; height: 6px; background: rgba(255,255,255,0.1); border-radius: 3px; overflow: hidden;">
                                        <div style="height: 100%; width: <?php echo $min['estimated_pct']; ?>%; background: var(--accent-purple);"></div>
                                    </div>
                                </div>
                            </td>
                            <td>$<?php echo number_format($min['value_per_tonne_usd']); ?></td>
                            <td style="color: var(--accent-green); font-weight: 600;">$<?php echo number_format($contribution); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Researcher Notes -->
        <div class="card">
            <h3><i class="fa-solid fa-microscope" style="color: var(--accent-green);"></i> Researcher Annotations</h3>
            
            <div style="margin-top: 1.5rem; margin-bottom: 2.5rem; display: flex; flex-direction: column; gap: 1rem;">
                <?php if (empty($notes)): ?>
                    <div style="text-align: center; padding: 2rem; border: 1px dashed var(--glass-border); border-radius: 12px; opacity: 0.7;">
                        <i class="fa-regular fa-comment-dots" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
                        <p style="color: var(--text-secondary); font-style: italic;">No scientific annotations logged yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($notes as $note): ?>
                        <div style="background: rgba(0,0,0,0.3); padding: 1.25rem; border-radius: 12px; border-left: 4px solid var(--accent-purple); border-top: 1px solid var(--glass-border); border-right: 1px solid var(--glass-border); border-bottom: 1px solid var(--glass-border);">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                                <strong style="color: var(--accent-blue); font-size: 0.95rem;"><i class="fa-solid fa-user-astronaut"></i> <?php echo htmlspecialchars($note['researcher_name']); ?></strong>
                                <span style="font-size: 0.8rem; color: var(--text-secondary); background: rgba(255,255,255,0.05); padding: 0.2rem 0.5rem; border-radius: 4px;"><i class="fa-regular fa-clock"></i> <?php echo date('M d, Y H:i', strtotime($note['created_at'])); ?></span>
                            </div>
                            <p style="line-height: 1.5; font-size: 0.95rem; color: #cbd5e1;"><?php echo nl2br(htmlspecialchars($note['note_text'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <form method="POST" style="background: rgba(0,0,0,0.2); padding: 1.5rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                <h4 style="margin-bottom: 1.5rem; color: var(--text-primary);"><i class="fa-solid fa-pen-nib"></i> Add New Log</h4>
                <div class="form-group">
                    <label>Scientist Name / Department</label>
                    <input type="text" name="researcher_name" required placeholder="e.g. Dr. Miller / Resource Extraction">
                </div>
                <div class="form-group">
                    <label>Observation Notes</label>
                    <textarea name="note_text" rows="4" required placeholder="Log feasibility concerns, spectral anomalies, or mission viability notes..."></textarea>
                </div>
                <button type="submit" class="btn"><i class="fa-solid fa-paper-plane"></i> Submit Log</button>
            </form>
        </div>
    </div>

    <!-- Right Column (ROI) -->
    <div>
        <div class="card" style="position: sticky; top: 6rem; border-top: 4px solid var(--accent-blue);">
            <h3 style="margin-bottom: 1.5rem; text-align: center;">Mission Feasibility</h3>
            
            <?php if ($asteroid['roi_score'] !== null): ?>
            
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="font-size: 5rem; font-weight: 800; line-height: 1; background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-shadow: 0 4px 20px rgba(59,130,246,0.3);">
                    <?php echo $asteroid['roi_score']; ?>
                </div>
                <div style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.1em; margin-top: 0.5rem; margin-bottom: 1rem;">Total ROI Score</div>
                
                <span class="badge <?php echo $asteroid['feasibility_tier']; ?>" style="font-size: 1rem; padding: 0.6rem 1.2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                    <i class="fa-solid fa-crosshairs"></i> <?php echo strtoupper($asteroid['feasibility_tier']); ?> TARGET
                </span>
            </div>

            <div style="background: rgba(0,0,0,0.3); border-radius: 12px; padding: 1.5rem; border: 1px solid var(--glass-border); margin-bottom: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <span style="color: var(--text-secondary);"><i class="fa-solid fa-sack-dollar"></i> Est. Value</span>
                    <strong style="color: var(--accent-green); font-size: 1.2rem;">$<?php echo number_format($asteroid['resource_value_usd']); ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: var(--text-secondary);"><i class="fa-solid fa-rocket"></i> Delta-V Proxy</span>
                    <strong style="font-size: 1.1rem;">~<?php echo number_format($asteroid['delta_v_kms'], 2); ?> km/s</strong>
                </div>
            </div>
            
            <div style="background: rgba(59, 130, 246, 0.1); border-radius: 8px; padding: 1rem; border-left: 3px solid var(--accent-blue);">
                <p style="font-size: 0.8rem; color: var(--text-secondary); line-height: 1.5;">
                    <i class="fa-solid fa-circle-info" style="color: var(--accent-blue);"></i> ROI is normalized (0-100) based on estimated mineral value divided by approximated mission cost derived from orbital mechanics.
                </p>
            </div>
            
            <?php else: ?>
                <div style="text-align: center; padding: 2rem 0;">
                    <i class="fa-solid fa-hourglass-half" style="font-size: 3rem; color: var(--text-secondary); margin-bottom: 1rem; opacity: 0.5;"></i>
                    <p style="color: var(--text-secondary);">Feasibility score not calculated today. Run the background processor.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
