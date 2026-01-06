<?php
// Include the config file (The target for LOAD_FILE)
require_once 'config.php';

$result_html = "";
$display_style = "hidden"; // Hidden by default until search

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $display_style = "block"; // Show results area

    // --- THE WAF (Web Application Firewall) ---
    // Expert Check: Blocks spaces and dashes.
    // Bypass: Users must use inline comments /**/ or tabs/newlines
    if (preg_match('/[ -]/', $id)) {
        die("<div style='color:red; font-family:monospace; background:black; padding:20px;'>[CRITICAL SECURITY ALERT] MALICIOUS PATTERN DETECTED: SPACES/DASHES NOT ALLOWED.</div>");
    }

    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

    if ($conn->connect_error) {
        die("Connection failed");
    }

    // --- THE VULNERABILITY ---
    // No prepared statements. Direct concatenation.
    // Try-Catch block suppresses SQL errors (Blind SQLi).
    try {
        $sql = "SELECT * FROM archived_staff_2023 WHERE shipment_id = " . $id;
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $result_html = "
                <div class='text-green-400 font-mono'>
                    <p><span class='text-slate-500'>ID:</span> {$row['shipment_id']}</p>
                    <p><span class='text-slate-500'>HANDLER:</span> {$row['handler_name']}</p>
                    <p><span class='text-slate-500'>SECTOR:</span> {$row['sector_code']}</p>
                    <p><span class='text-slate-500'>STATUS:</span> <span class='animate-pulse'>{$row['status']}</span></p>
                </div>";
        } else {
            // Generic Error for Blind SQLi
            $result_html = "<p class='text-red-500 font-mono'>[ERROR] SHIPMENT_ID NOT FOUND IN ARCHIVE.</p>";
        }
    } catch (Exception $e) {
        // Suppress actual SQL error to force inference or UNION attacks
        $result_html = "<p class='text-red-500 font-mono'>[ERROR] SYSTEM EXCEPTION. LOGGED.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Protocol: Glass Echo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f172a; }
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .scan-line {
            width: 100%;
            height: 2px;
            background: rgba(74, 222, 128, 0.5);
            animation: scan 2s linear infinite;
        }
        @keyframes scan {
            0% { transform: translateY(0); opacity: 0; }
            50% { opacity: 1; }
            100% { transform: translateY(300px); opacity: 0; }
        }
    </style>
</head>
<body class="text-slate-300 h-screen flex items-center justify-center overflow-hidden relative">

    <!-- Background Elements -->
    <div class="absolute top-0 left-0 w-full h-full pointer-events-none opacity-20" 
         style="background-image: radial-gradient(#334155 1px, transparent 1px); background-size: 30px 30px;">
    </div>

    <!-- Main Container -->
    <div class="glass rounded-xl p-8 max-w-lg w-full relative overflow-hidden shadow-2xl z-10">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-6 border-b border-slate-700 pb-4">
            <div>
                <h1 class="text-2xl font-bold text-white tracking-widest">GLASS ECHO</h1>
                <p class="text-xs text-slate-500 font-mono">LEGACY LOGISTICS // ARCHIVE_V.2.0</p>
            </div>
            <div class="h-3 w-3 bg-green-500 rounded-full shadow-[0_0_10px_#22c55e]"></div>
        </div>

        <!-- Search Form -->
        <form method="GET" action="" class="mb-6 relative" onsubmit="return startLoader()">
            <label class="text-xs font-mono text-slate-400 mb-2 block">ENTER SHIPMENT ID</label>
            <div class="flex gap-2">
                <input type="text" name="id" autocomplete="off" placeholder="e.g. 101" 
                       class="w-full bg-slate-900/50 border border-slate-700 rounded p-3 font-mono focus:outline-none focus:border-green-500 transition text-white">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 rounded font-bold transition">
                    &rarr;
                </button>
            </div>
            <p class="text-[10px] text-slate-600 mt-2 font-mono">DEBUG: WAF ENABLED (NO SPACES/DASHES)</p>
        </form>

        <!-- Loader (Hidden by default) -->
        <div id="loader" class="hidden py-8 text-center">
            <p class="font-mono text-green-400 text-sm animate-pulse">QUERYING MAINFRAME...</p>
            <div class="w-full h-1 bg-slate-800 mt-2 overflow-hidden">
                <div class="h-full bg-green-500 w-1/3 animate-[spin_1s_linear_infinite]" style="animation: bounce 1s infinite;"></div>
            </div>
        </div>

        <!-- Results Display -->
        <?php if ($display_style === "block"): ?>
        <div id="results" class="bg-slate-900/80 rounded border border-slate-700 p-4 relative min-h-[100px] flex items-center justify-center">
            <div class="scan-line absolute top-0 left-0 w-full"></div>
            <?php echo $result_html; ?>
        </div>
        <?php endif; ?>

    </div>

    <script>
        function startLoader() {
            // Fake database latency effect
            document.getElementById('results')?.remove();
            const loader = document.getElementById('loader');
            loader.classList.remove('hidden');
            
            // Allow form submission after visual delay? 
            // For a CTF we usually submit immediately, but let's just show loader briefly 
            // if we were using AJAX. Since this is strict PHP reload, 
            // the browser loader handles it, but this adds flavor before submit.
            return true; 
        }
    </script>
</body>
</html>