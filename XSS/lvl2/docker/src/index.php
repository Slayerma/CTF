<?php
/**
 * Protocol: Neon Mirror - Vulnerable Application
 * FIXED: Function name no longer contains trap keywords
 */

$FLAG = getenv('FLAG') ?: "FLAG{env_not_configured}";
$DIFFICULTY = getenv('DIFFICULTY') ?: "medium";

$RICKROLL = "https://www.youtube.com/watch?v=dQw4w9WgXcQ";

// Trap keywords - triggers Rick Roll
$trapKeywords = [
    'flag', 'admin', 'password', 'secret', 'hint', 'help',
    'answer', 'solution', 'cheat', 'hack', 'root', 'sudo',
    'cat flag', 'ls', 'dir', 'pwd', 'whoami', 'id',
    'select', 'union', 'drop', 'insert', 'database'
];

// Fake search results
$fakeResults = [
    [
        'title' => 'System Configuration Manual v2.3',
        'desc' => 'Documentation for internal system parameters and configurations...',
        'date' => '2024-01-15'
    ],
    [
        'title' => 'Employee Directory - Restricted',
        'desc' => 'Access denied. Please contact system administrator for permissions.',
        'date' => '2024-02-20'
    ],
    [
        'title' => 'Network Topology Map',
        'desc' => 'Internal network structure documentation. Requires Level 3 clearance.',
        'date' => '2023-11-08'
    ],
    [
        'title' => 'Maintenance Log #4471',
        'desc' => 'Routine system maintenance performed. All systems nominal.',
        'date' => '2024-03-01'
    ],
    [
        'title' => 'Security Protocol Updates',
        'desc' => 'New sanitization filters deployed. Script injection mitigated.',
        'date' => '2024-02-28'
    ],
    [
        'title' => 'Backup Recovery Procedures',
        'desc' => 'Instructions for system recovery in case of critical failure.',
        'date' => '2023-12-12'
    ],
    [
        'title' => 'Access Control List - Updated',
        'desc' => 'User permissions matrix. See HR for access requests.',
        'date' => '2024-01-30'
    ],
    [
        'title' => 'Deprecated API Endpoints',
        'desc' => 'List of retired API routes. Do not use in production.',
        'date' => '2023-09-15'
    ]
];

function encryptFlag($flag, $key = "n30n_m1rr0r_k3y") {
    $keyRepeated = str_repeat($key, ceil(strlen($flag) / strlen($key)));
    $encrypted = $flag ^ $keyRepeated;
    return base64_encode($encrypted);
}

function naiveSanitize($input, $difficulty) {
    $sanitized = $input;
    $sanitized = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $sanitized);
    
    if ($difficulty === "medium" || $difficulty === "hard") {
        $sanitized = preg_replace('/javascript:/i', '', $sanitized);
    }
    
    if ($difficulty === "hard") {
        $sanitized = preg_replace('/[()]/','', $sanitized);
    }
    
    return $sanitized;
}

function shouldRickRoll($query, $trapKeywords) {
    $lowerQuery = strtolower(trim($query));
    foreach ($trapKeywords as $trap) {
        if (strpos($lowerQuery, strtolower($trap)) !== false) {
            return true;
        }
    }
    return false;
}

function getRandomResults($fakeResults, $count = 3) {
    $shuffled = $fakeResults;
    shuffle($shuffled);
    return array_slice($shuffled, 0, $count);
}

function generateFakeStats() {
    return [
        'results' => rand(847, 12453),
        'time' => number_format(rand(10, 99) / 1000, 3)
    ];
}

$searchQuery = isset($_GET['q']) ? $_GET['q'] : '';
$sanitizedQuery = naiveSanitize($searchQuery, $DIFFICULTY);
$encryptedFlag = encryptFlag($FLAG);

if ($searchQuery && shouldRickRoll($searchQuery, $trapKeywords)) {
    header("Location: $RICKROLL");
    exit;
}

$difficultyColors = [
    'easy' => '#0f0',
    'medium' => '#ff0', 
    'hard' => '#f00'
];
$diffColor = $difficultyColors[$DIFFICULTY] ?? '#fff';

$displayResults = [];
$fakeStats = null;
if ($searchQuery && !shouldRickRoll($searchQuery, $trapKeywords)) {
    $displayResults = getRandomResults($fakeResults, rand(2, 4));
    $fakeStats = generateFakeStats();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neon Mirror // Terminal v2.0</title>
    <style>
        * { box-sizing: border-box; }
        
        body {
            font-family: 'Courier New', 'Lucida Console', monospace;
            background: #0a0a0a;
            color: #0f0;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }
        
        .terminal {
            width: 100%;
            max-width: 800px;
            background: linear-gradient(180deg, #0d1117 0%, #010409 100%);
            border: 1px solid #30363d;
            border-radius: 8px;
            box-shadow: 0 0 40px rgba(0, 255, 0, 0.1);
            overflow: hidden;
        }
        
        .terminal-header {
            background: #161b22;
            padding: 12px 16px;
            border-bottom: 1px solid #30363d;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .terminal-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        .dot-red { background: #ff5f56; }
        .dot-yellow { background: #ffbd2e; }
        .dot-green { background: #27ca40; }
        
        .terminal-title {
            color: #8b949e;
            font-size: 14px;
            margin-left: 10px;
        }
        
        .terminal-body {
            padding: 20px;
        }
        
        .system-info {
            color: #58a6ff;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #30363d;
        }
        
        .difficulty-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            background: <?php echo $diffColor; ?>22;
            color: <?php echo $diffColor; ?>;
            border: 1px solid <?php echo $diffColor; ?>;
        }
        
        .prompt-line {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
        }
        
        .prompt {
            color: #f78166;
            white-space: nowrap;
        }
        
        .search-input {
            flex: 1;
            background: transparent;
            border: none;
            border-bottom: 1px solid #30363d;
            color: #0f0;
            font-family: inherit;
            font-size: 16px;
            padding: 8px 0;
            outline: none;
        }
        
        .search-input:focus {
            border-color: #0f0;
        }
        
        .execute-btn {
            background: #238636;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-family: inherit;
            font-weight: bold;
            transition: background 0.2s;
        }
        
        .execute-btn:hover {
            background: #2ea043;
        }
        
        .output-section {
            margin-top: 20px;
            padding: 15px;
            background: #0d1117;
            border: 1px solid #30363d;
            border-radius: 4px;
        }
        
        .output-label {
            color: #8b949e;
            font-size: 12px;
            margin-bottom: 10px;
        }
        
        .output-content {
            color: #c9d1d9;
            word-break: break-all;
        }
        
        .search-stats {
            color: #8b949e;
            font-size: 12px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #30363d;
        }
        
        .result-item {
            padding: 15px;
            margin: 10px 0;
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 4px;
            transition: border-color 0.2s;
            cursor: pointer;
        }
        
        .result-item:hover {
            border-color: #58a6ff;
        }
        
        .result-title {
            color: #58a6ff;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .result-title:hover {
            text-decoration: underline;
        }
        
        .result-desc {
            color: #8b949e;
            font-size: 13px;
            margin-bottom: 5px;
        }
        
        .result-meta {
            color: #484f58;
            font-size: 11px;
        }
        
        .no-results {
            color: #f85149;
            padding: 20px;
            text-align: center;
        }
        
        #debug-console {
            margin-top: 20px;
        }
        
        .flag-reveal {
            background: linear-gradient(90deg, #0ff, #f0f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 18px;
            font-weight: bold;
            padding: 15px;
            border: 2px solid #0ff;
            border-radius: 4px;
            text-align: center;
            animation: glow 1.5s ease-in-out infinite alternate;
        }
        
        @keyframes glow {
            from { box-shadow: 0 0 10px #0ff; }
            to { box-shadow: 0 0 30px #0ff, 0 0 50px #f0f; }
        }
        
        .hint-section {
            margin-top: 30px;
            padding: 15px;
            background: #1c1c1c;
            border-left: 3px solid #f78166;
            font-size: 13px;
            color: #8b949e;
        }
        
        .hint-section code {
            background: #2d2d2d;
            padding: 2px 6px;
            border-radius: 3px;
            color: #f78166;
        }
        
        .hidden-data { display: none; }
    </style>
</head>
<body>
    <div class="terminal">
        <div class="terminal-header">
            <div class="terminal-dot dot-red"></div>
            <div class="terminal-dot dot-yellow"></div>
            <div class="terminal-dot dot-green"></div>
            <span class="terminal-title">neon-mirror@ctf:~</span>
        </div>
        
        <div class="terminal-body">
            <div class="system-info">
                <div>╔══════════════════════════════════════════╗</div>
                <div>║  NEON MIRROR SEARCH ENGINE v2.0          ║</div>
                <div>║  Status: MAINTENANCE MODE                ║</div>
                <div>║  Difficulty: <span class="difficulty-badge"><?php echo strtoupper($DIFFICULTY); ?></span></div>
                <div>╚══════════════════════════════════════════╝</div>
            </div>
            
            <!-- ENCRYPTED FLAG STORAGE -->
            <div id="secure-store" 
                 class="hidden-data" 
                 data-enc="<?php echo htmlspecialchars($encryptedFlag); ?>"
                 data-key="n30n_m1rr0r_k3y">
            </div>
            
            <form method="GET" autocomplete="off">
                <div class="prompt-line">
                    <span class="prompt">search@neon:~$</span>
                    <input type="text" 
                           name="q" 
                           class="search-input" 
                           placeholder="Search the archive..."
                           value="<?php echo htmlspecialchars($searchQuery); ?>">
                    <button type="submit" class="execute-btn">SEARCH</button>
                </div>
            </form>
            
            <?php if ($searchQuery): ?>
            <div class="output-section">
                <div class="output-label">[SEARCH OUTPUT]</div>
                <div class="output-content">
                    Query: <?php echo $sanitizedQuery; ?>
                </div>
                
                <?php if ($fakeStats): ?>
                <div class="search-stats">
                    Found <?php echo $fakeStats['results']; ?> results (<?php echo $fakeStats['time']; ?> seconds)
                </div>
                <?php endif; ?>
                
                <?php if (!empty($displayResults)): ?>
                    <?php foreach ($displayResults as $result): ?>
                    <div class="result-item" onclick="window.location.href='https://www.youtube.com/watch?v=dQw4w9WgXcQ'">
                        <div class="result-title"><?php echo htmlspecialchars($result['title']); ?></div>
                        <div class="result-desc"><?php echo htmlspecialchars($result['desc']); ?></div>
                        <div class="result-meta">Last modified: <?php echo $result['date']; ?> | Size: <?php echo rand(12, 847); ?>KB</div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-results">
                        No documents match your query. Try different search terms.
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <div id="debug-console"></div>
            
            <div class="hint-section">
                <strong>// SYSTEM NOTICE:</strong><br>
                Sanitizer active. Blocked patterns: 
                <?php if ($DIFFICULTY === 'easy'): ?>
                    <code>&lt;script&gt;</code>
                <?php elseif ($DIFFICULTY === 'medium'): ?>
                    <code>&lt;script&gt;</code> <code>javascript:</code>
                <?php else: ?>
                    <code>&lt;script&gt;</code> <code>javascript:</code> <code>()</code>
                <?php endif; ?>
                <br><br>
                <em>Tip: Open DevTools console (F12) to see available debug functions...</em>
            </div>
        </div>
    </div>

    <script>
        /**
         * RENAMED FUNCTION: neon_unlock()
         * No longer contains trap keywords!
         */
        function neon_unlock() {
            const store = document.getElementById('secure-store');
            const encryptedData = store.getAttribute('data-enc');
            const key = store.getAttribute('data-key');
            
            try {
                const encrypted = atob(encryptedData);
                let decrypted = "";
                for (let i = 0; i < encrypted.length; i++) {
                    decrypted += String.fromCharCode(
                        encrypted.charCodeAt(i) ^ key.charCodeAt(i % key.length)
                    );
                }
                
                const consoleDiv = document.getElementById('debug-console');
                consoleDiv.innerHTML = `
                    <div class="flag-reveal">
                        🎯 ACCESS GRANTED 🎯<br>
                        ${decrypted}
                    </div>
                `;
                
                console.log('%c FLAG CAPTURED! ', 'background: #0ff; color: #000; font-size: 20px;');
                console.log(decrypted);
                
            } catch (e) {
                console.error('Decryption failed:', e);
            }
        }
        
        console.log('%c╔═══════════════════════════════════════╗', 'color: #0f0');
        console.log('%c║      NEON MIRROR DEBUG CONSOLE        ║', 'color: #0f0');
        console.log('%c╚═══════════════════════════════════════╝', 'color: #0f0');
        console.log('%c Available function: neon_unlock() ', 'color: #0ff; font-size: 14px;');
        console.log('%c How can you execute it? 🤔 ', 'color: #f0f;');
    </script>
</body>
</html>