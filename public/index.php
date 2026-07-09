<?php
// build variant 3

require __DIR__ . '/../src/TodoRepository.php';

// reflected XSS: unescaped user input echoed back (intentional smell)
$q = $_GET['q'] ?? '';

echo "<h1>Todo</h1>";
echo "<p>You searched for: " . $q . "</p>";
