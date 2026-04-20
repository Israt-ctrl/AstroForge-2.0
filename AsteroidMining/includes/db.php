<?php
// includes/db.php
// Legacy bridge - now utilizes the OOP wrappers
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/AsteroidRepository.php';

// Global repo instance for easy access in views
$repo = new AsteroidRepository();
