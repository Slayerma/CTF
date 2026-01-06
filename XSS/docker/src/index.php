<?php
$CLASSIFIED_FLAG = "FLAG{r3fl3ct10n5_1n_br0k3n_m1rr0r5}";

function naiveSanitize($input) {
    $sanitized = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $input);
    $sanitized = preg_replace('/javascript:/i', '', $sanitized);
    return $sanitized;
}

$searchQuery = isset($_GET['q']) ? $_GET['q'] : '';
$sanitizedQuery = naiveSanitize($searchQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Neon Mirror</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background: linear-gradient(135deg, #0a0a0a, #1a0a2e, #0a0a0a);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0ff;
        }
        .container { text-align: center; max-width: 600px; padding: 2rem; }
        h1 { text-shadow: 0 0 20px #0ff; margin-bottom: 2rem; }
        input[type="text"] {
            padding: 15px; width: 300px;
            background: rgba(0,255,255,0.1);
            border: 2px solid #0ff; color: #0ff;
        }
        button {
            padding: 15px 25px;
            border: 2px solid #f0f; color: #f0f;
            background: transparent; cursor: pointer;
        }
        button:hover { background: #f0f; color: #000; }
        .results {
            margin-top: 2rem; padding: 20px;
            background: rgba(0,0,0,0.5); border: 1px solid #333;
        }
        .hint { color: #666; margin-top: 2rem; font-size: 0.8rem; }
    </style>
    <script>var CLASSIFIED_FLAG = "<?php echo $CLASSIFIED_FLAG; ?>";</script>
</head>
<body>
    <div class="container">
        <h1>// NEON MIRROR //</h1>
        <form method="GET">
            <input type="text" name="q" placeholder="Search the void...">
            <button type="submit">SEARCH</button>
        </form>
        <?php if ($searchQuery): ?>
        <div class="results">
            <p>Results for: <?php echo $sanitizedQuery; ?></p>
        </div>
        <?php endif; ?>
        <p class="hint">The sanitizer blocks &lt;script&gt; tags... but what else reflects?</p>
    </div>
</body>
</html>