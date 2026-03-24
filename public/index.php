<?php
echo "<h1>🚀 Docker Image Test: SUCCESS</h1>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "<p><strong>Server Software:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</p>";

// Test if your .env variables are reaching PHP
echo "<p><strong>Database Host (from .env):</strong> " . (getenv('DB_HOST') ?: 'Not Found') . "</p>";

// Test if your custom .ini is working
echo "<p><strong>Display Errors (from .ini):</strong> " . ini_get('display_errors') . "</p>";

