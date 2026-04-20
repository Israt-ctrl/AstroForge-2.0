<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Pagination setup
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Filters
$typeFilter = $_GET['type'] ?? '';
$hazardousFilter = isset($_GET['hazardous']) && $_GET['hazardous'] === '1';

// Fetch data using OOP Repository
$total_rows = $repo->getCatalogCount($typeFilter, $hazardousFilter);
$total_pages = ceil($total_rows / $limit);
$asteroids = $repo->getCatalog($limit, $offset, $typeFilter, $hazardousFilter);
$types = $repo->getAllSpectralTypes();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <h1><i class="fa-solid fa-satellite" style="color: var(--accent-purple);"></i> Asteroid Catalog</h1>
    
    <form method="GET" style="display: flex; gap: 1rem; align-items: center; background: var(--glass-bg); padding: 0.5rem 1rem; border-radius: 12px; border: 1px solid var(--glass-border);">
        <select name="type" style="padding: 0.5rem; border-radius: 8px; background: rgba(0,0,0,0.3); color: white; border: 1px solid rgba(255,255,255,0.1); outline: none;">
            <option value="">All Spectral Types</option>
            <?php foreach ($types as $t): ?>
                <option value="<?php echo htmlspecialchars($t); ?>" <?php echo ($typeFilter === $t) ? 'selected' : ''; ?>>
                    Type <?php echo htmlspecialchars($t); ?>
                </option>
            <?php endforeach; ?>
        </select>
        
        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; color: var(--text-secondary);">
            <input type="checkbox" name="hazardous" value="1" <?php echo $hazardousFilter ? 'checked' : ''; ?>>
            Hazardous Only
        </label>
        
        <button type="submit" class="btn" style="padding: 0.5rem 1rem; border-radius: 8px;"><i class="fa-solid fa-filter"></i> Filter</button>
    </form>
</div>

<div style="overflow-x: auto;">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Class</th>
                <th>Type</th>
                <th>Max Diameter (km)</th>
                <th>Hazardous</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($asteroids as $ast): ?>
            <tr>
                <td style="font-weight: 600; color: var(--accent-blue);"><?php echo htmlspecialchars($ast['name']); ?></td>
                <td><?php echo htmlspecialchars($ast['class_name'] ?? 'Unknown'); ?></td>
                <td><span class="badge" style="background: rgba(255,255,255,0.1);"><?php echo htmlspecialchars($ast['type_code'] ?? 'Unknown'); ?></span></td>
                <td><?php echo number_format($ast['estimated_diameter_max_km'], 3); ?></td>
                <td>
                    <?php if($ast['is_potentially_hazardous']): ?>
                        <span class="badge poor"><i class="fa-solid fa-skull-crossbones"></i> YES</span>
                    <?php else: ?>
                        <span class="badge excellent"><i class="fa-solid fa-shield-check"></i> NO</span>
                    <?php endif; ?>
                </td>
                <td><a href="asteroid_detail.php?id=<?php echo urlencode($ast['id']); ?>" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">View Details &rarr;</a></td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($asteroids)): ?>
            <tr>
                <td colspan="6" style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                    <i class="fa-solid fa-satellite-dish" style="font-size: 2rem; margin-bottom: 1rem; opacity: 0.5; display: block;"></i>
                    No asteroids found matching your criteria.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): 
    $baseQuery = [];
    if ($typeFilter) $baseQuery['type'] = $typeFilter;
    if ($hazardousFilter) $baseQuery['hazardous'] = '1';
?>
<div style="margin-top: 2rem; display: flex; justify-content: center; gap: 0.5rem; align-items: center;">
    <?php if ($page > 1): 
        $baseQuery['page'] = $page - 1;
    ?>
        <a href="?<?php echo http_build_query($baseQuery); ?>" class="btn btn-outline" style="padding: 0.5rem 1rem;">&laquo; Prev</a>
    <?php endif; ?>
    
    <span style="padding: 0.5rem 1rem; background: var(--glass-bg); border-radius: 8px; border: 1px solid var(--glass-border);">Page <?php echo $page; ?> of <?php echo $total_pages; ?></span>
    
    <?php if ($page < $total_pages): 
        $baseQuery['page'] = $page + 1;
    ?>
        <a href="?<?php echo http_build_query($baseQuery); ?>" class="btn btn-outline" style="padding: 0.5rem 1rem;">Next &raquo;</a>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
