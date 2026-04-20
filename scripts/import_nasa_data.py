import requests
import mysql.connector
import math
import random
import sys
import os
import logging

try:
    from dotenv import load_dotenv
    load_dotenv()
except ImportError:
    pass # dotenv is optional, we will fallback to OS env or defaults

# Setup Professional Logging
logging.basicConfig(
    level=logging.INFO,
    format='%(asctime)s - %(levelname)s - %(message)s',
    handlers=[logging.StreamHandler(sys.stdout)]
)
logger = logging.getLogger(__name__)
NASA_API_KEY = os.getenv("NASA_API_KEY", "DEMO_KEY")
NASA_API_URL = f"https://api.nasa.gov/neo/rest/v1/neo/browse?api_key={NASA_API_KEY}"

DB_CONFIG = {
    'host': os.getenv("DB_HOST", "localhost"),
    'user': os.getenv("DB_USER", "root"),
    'password': os.getenv("DB_PASS", ""),
    'database': os.getenv("DB_NAME", "asteroid_mining")
}

def get_db_connection():
    try:
        return mysql.connector.connect(**DB_CONFIG)
    except mysql.connector.Error as err:
        logger.error(f"Error connecting to MySQL: {err}")
        sys.exit(1)

def fetch_nasa_data(pages=2):
    asteroids = []
    url = NASA_API_URL
    for page in range(pages):
        logger.info(f"Fetching NASA API data (Page {page + 1}/{pages})...")
        try:
            response = requests.get(url, timeout=10)
            response.raise_for_status()
            data = response.json()
            asteroids.extend(data.get('near_earth_objects', []))
            url = data.get('links', {}).get('next')
            if not url:
                break
        except requests.exceptions.RequestException as e:
            logger.error(f"Failed to fetch data: {e}")
            break
    return asteroids

def estimate_mass(diameter_min, diameter_max):
    avg_diameter_km = (diameter_min + diameter_max) / 2
    radius_m = (avg_diameter_km * 1000) / 2
    volume_m3 = (4/3) * math.pi * (radius_m ** 3)
    return volume_m3 * 2000

def assign_spectral_type():
    rand = random.random()
    if rand < 0.75: return 1 # C
    elif rand < 0.92: return 2 # S
    else: return 3 # M

def import_data():
    conn = get_db_connection()
    cursor = conn.cursor()

    neos = fetch_nasa_data(pages=3)
    if not neos:
        logger.warning("No asteroids fetched. Exiting.")
        return

    logger.info(f"Preparing to batch insert {len(neos)} asteroids...")
    
    mineral_prices = {'Water Ice': 500, 'Iron': 80, 'Nickel': 18000, 'Platinum': 30000000}
    
    # Pre-fetch classes and types to avoid N+1 queries during import
    cursor.execute("SELECT class_name, id FROM asteroid_classes")
    class_map = {row[0]: row[1] for row in cursor.fetchall()}
    
    cursor.execute("SELECT id, base_water_ice_pct, base_iron_pct, base_nickel_pct, base_platinum_pct FROM spectral_types")
    type_map = {row[0]: row[1:] for row in cursor.fetchall()}

    # Data batching arrays
    asteroids_data = []
    orbital_data_batch = []
    mineral_data_batch = []

    for neo in neos:
        neo_id = neo['id']
        name = neo['name']
        h_mag = neo.get('absolute_magnitude_h')
        est_dia = neo['estimated_diameter']['kilometers']
        d_min = est_dia['estimated_diameter_min']
        d_max = est_dia['estimated_diameter_max']
        is_hazard = neo['is_potentially_hazardous_asteroid']
        jpl_url = neo['nasa_jpl_url']
        
        orb_data = neo.get('orbital_data', {})
        if not orb_data:
            continue
            
        class_name = orb_data.get('orbit_class', {}).get('orbit_class_type', 'Apollo')
        class_id = class_map.get(class_name, 1)

        mass_kg = estimate_mass(d_min, d_max)
        spectral_type_id = assign_spectral_type()

        asteroids_data.append((neo_id, name, h_mag, d_min, d_max, is_hazard, mass_kg, spectral_type_id, class_id, jpl_url))
        
        orbital_data_batch.append((
            neo_id, 
            orb_data.get('minimum_orbit_intersection'),
            orb_data.get('semi_major_axis'),
            orb_data.get('eccentricity'),
            orb_data.get('inclination'),
            orb_data.get('orbital_period'),
            orb_data.get('perihelion_distance'),
            orb_data.get('aphelion_distance')
        ))
        
        # Generate Minerals
        bases = type_map[spectral_type_id]
        minerals = [
            ('Water Ice', bases[0] * random.uniform(0.8, 1.2)),
            ('Iron', bases[1] * random.uniform(0.8, 1.2)),
            ('Nickel', bases[2] * random.uniform(0.8, 1.2)),
            ('Platinum', bases[3] * random.uniform(0.8, 1.2))
        ]
        
        for mineral_name, est_pct in minerals:
            if est_pct > 0:
                mineral_data_batch.append((neo_id, mineral_name, est_pct, mineral_prices[mineral_name]))

    try:
        # Use transactions for speed and safety
        conn.start_transaction()
        
        logger.info("Executing batch insert for asteroids...")
        cursor.executemany("""
            INSERT IGNORE INTO asteroids 
            (id, name, absolute_magnitude_h, estimated_diameter_min_km, estimated_diameter_max_km, 
            is_potentially_hazardous, mass_kg, spectral_type_id, class_id, nasa_jpl_url)
            VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s)
        """, asteroids_data)

        logger.info("Executing batch insert for orbital data...")
        cursor.executemany("""
            INSERT IGNORE INTO orbital_data 
            (asteroid_id, min_orbit_dist_au, semi_major_axis_au, eccentricity, inclination_deg, 
            orbital_period_days, perihelion_dist_au, aphelion_dist_au)
            VALUES (%s, %s, %s, %s, %s, %s, %s, %s)
        """, orbital_data_batch)

        logger.info("Executing batch insert for mineral compositions...")
        cursor.executemany("""
            INSERT IGNORE INTO mineral_composition 
            (asteroid_id, mineral_name, estimated_pct, value_per_tonne_usd)
            VALUES (%s, %s, %s, %s)
        """, mineral_data_batch)

        logger.info("Calculating advanced ROI scores...")
        cursor.execute("CALL CalculateROI()")
        
        conn.commit()
        logger.info("Pipeline executed successfully. Database synced.")

    except mysql.connector.Error as err:
        conn.rollback()
        logger.error(f"Database transaction failed: {err}")

    finally:
        cursor.close()
        conn.close()

if __name__ == "__main__":
    import_data()
