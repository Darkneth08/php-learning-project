<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Function Explorer | User System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .container {
            max-width: 1300px;
            width: 100%;
        }
        
       
        .hero {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .hero h1 {
            font-size: 2.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #a5f3fc, #f0abfc);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.02em;
            margin-bottom: 0.5rem;
        }
        
        .hero p {
            color: #94a3b8;
            font-size: 1.2rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        
        .hero p i {
            color: #38bdf8;
        }
        
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.8rem;
            margin-bottom: 2rem;
        }
        
        .card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(56, 189, 248, 0.15);
            border-radius: 2rem;
            padding: 1.8rem 1.5rem;
            box-shadow: 0 20px 35px -8px rgba(0, 0, 0, 0.6);
            transition: all 0.2s ease;
            color: #e2e8f0;
        }
        
        .card:hover {
            border-color: #38bdf8;
            box-shadow: 0 25px 40px -10px #38bdf880;
            transform: translateY(-4px);
        }
        
        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1.5rem;
            border-bottom: 1px dashed #334155;
            padding-bottom: 0.8rem;
        }
        
        .card-header i {
            font-size: 2rem;
            color: #38bdf8;
            background: #1e293b;
            padding: 12px;
            border-radius: 18px;
        }
        
        .card-header h2 {
            font-size: 1.6rem;
            font-weight: 600;
            color: #f1f5f9;
        }
        
        .code-block {
            background: #0b1120;
            padding: 0.75rem 1rem;
            border-radius: 14px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            color: #a5f3fc;
            border-left: 4px solid #38bdf8;
            margin: 1rem 0;
            overflow-x: auto;
            white-space: nowrap;
        }
        
        .output {
            background: #1e293b;
            padding: 1rem 1.2rem;
            border-radius: 18px;
            margin-top: 1rem;
            border: 1px solid #334155;
            font-size: 1rem;
        }
        
        .output-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0.5rem 0;
        }
        
        .output-item i {
            width: 24px;
            color: #38bdf8;
        }
        
        .badge {
            background: #0f172a;
            padding: 0.3rem 0.8rem;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #a5f3fc;
            border: 1px solid #38bdf8;
        }
        
        .pill {
            background: #2d3b4f;
            color: #b0cdf4;
            padding: 0.2rem 0.8rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .username {
            font-weight: 700;
            color: #f0abfc;
        }
        
        .separator {
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #38bdf8, #c084fc, transparent);
            margin: 2.5rem 0 1.5rem;
        }
        
     
        .user-chip {
            background: #263445;
            border-radius: 40px;
            padding: 0.4rem 1rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0.3rem;
            border: 1px solid #38bdf8;
            white-space: nowrap;
        }
        
        .user-chip i {
            color: #38bdf8;
            font-size: 0.9rem;
        }
        
        .user-chip-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 10px 0;
        }
        
        .footer-note {
            text-align: center;
            margin-top: 3rem;
            color: #5f7a9e;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="hero">
        <h1>⚡ PHP FUNCTIONS</h1>
        <p><i class="fa-solid fa-crown"></i> System Simulation Using Built-In and User-Defined Functions <i class="fa-solid fa-code"></i></p>
    </div>

    <?php

    $fullName = "Kenneth Borja";
    $upperName = strtoupper($fullName);
    $nameLength = strlen($fullName);
    $todayDate = date('F j, Y (l)');  
    

    function greetUser($username) {
        echo '<div class="output-item"><i class="fa-regular fa-hand-peace"></i> <span>Hello, <span class="username">' . htmlspecialchars($username) . '</span>! Welcome back.</span></div>';
    }
    

    function checkLoginAttempts($attempts) {
        return $attempts < 3 ? "✅ Access allowed" : "⛔ Access blocked";
    }
    
 
    function displayUserRole($user) {
      
        $name = htmlspecialchars($user['name'] ?? 'unknown');
        $role = htmlspecialchars($user['role'] ?? 'guest');
        echo '<div class="output-item"><i class="fa-regular fa-id-card"></i> <span><b>' . $name . '</b> → role: <span class="badge">' . $role . '</span></span></div>';
    }
    

    $usernames = ["Rhea", "Lalay", "Jecil", "Missy", "Nur"];
    $totalUsers = count($usernames);
    $adminExists = in_array("admin", $usernames) ? "Yes (admin found)" : "No";
    

    function isUserActive($status) {
      
        return strtolower($status) === 'active';
    }
    
   
    $sampleStatus = 'active';
    $activeMessage = isUserActive($sampleStatus) 
        ? '<span class="pill" style="background:#14532d; color:#bbf7d0;"><i class="fa-regular fa-circle-check"></i> User is ACTIVE</span>' 
        : '<span class="pill" style="background:#7f1d1d; color:#fecaca;"><i class="fa-regular fa-circle-xmark"></i> User is INACTIVE</span>';
    ?>
    
   
    <div class="card-grid">
      
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                <h2>A · Built‑in functions</h2>
            </div>
            <div class="code-block">strtoupper(), strlen(), date()</div>
            <div class="output">
                <div class="output-item"><i class="fa-regular fa-user"></i> Original: <b><?= $fullName ?></b></div>
                <div class="output-item"><i class="fa-regular fa-arrow-up"></i> Uppercase: <?= $upperName ?></div>
                <div class="output-item"><i class="fa-regular fa-ruler"></i> Name length: <span class="badge"><?= $nameLength ?> chars</span></div>
                <div class="output-item"><i class="fa-regular fa-calendar"></i> Today: <?= $todayDate ?></div>
            </div>
        </div>
        
       
        <div class="card">
            <div class="card-header">
                <i class="fa-regular fa-message"></i>
                <h2>B · greetUser()</h2>
            </div>
            <div class="code-block">function greetUser($username)</div>
            <div class="output">
                <?php
                greetUser("Luffy");
                greetUser("Zoro");
                greetUser("Nami");
                ?>
            </div>
        </div>
    </div>
    
   
    <div class="card-grid">
       
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-shield-halved"></i>
                <h2>C · login attempts</h2>
            </div>
            <div class="code-block">checkLoginAttempts($attempts)</div>
            <div class="output">
                <?php
                $attempt1 = 2;
                $attempt2 = 5;
                ?>
                <div class="output-item"><i class="fa-regular fa-clock"></i> Attempts = 2 → <?= checkLoginAttempts(2) ?></div>
                <div class="output-item"><i class="fa-regular fa-clock"></i> Attempts = 5 → <?= checkLoginAttempts(5) ?></div>
                <div class="output-item" style="margin-top:8px;"><i class="fa-regular fa-face-smile"></i> dynamic: attempt 3 → <?= checkLoginAttempts(3) ?></div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-users-viewfinder"></i>
                <h2>D · user role</h2>
            </div>
            <div class="code-block">displayUserRole($userArray)</div>
            <div class="output">
                <?php
                $user1 = ["name" => "Kendrick", "role" => "editor"];
                $user2 = ["name" => "Joshua", "role" => "subscriber"];
                $user3 = ["name" => "Micco", "role" => "admin"];
                displayUserRole($user1);
                displayUserRole($user2);
                displayUserRole($user3);
                ?>
            </div>
        </div>
    </div>
    
  
    <div class="card-grid">
       
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-list-ul"></i>
                <h2>E · array built‑ins</h2>
            </div>
            <div class="code-block">count() · in_array()</div>
            <div class="output">
                <div class="output-item">
                    <i class="fa-regular fa-rectangle-list"></i>
                    <span>Users:</span>
                </div>
                <div class="user-chip-list">
                    <?php foreach($usernames as $u): ?>
                        <span class="user-chip">
                            <i class="fa-regular fa-user"></i><?= htmlspecialchars($u) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
                <div class="output-item"><i class="fa-regular fa-sort"></i> Total users: <span class="badge"><?= $totalUsers ?></span></div>
                <div class="output-item"><i class="fa-regular fa-magnifying-glass"></i> 'admin' exists? <span class="badge"><?= $adminExists ?></span></div>
            </div>
        </div>
        
    
        <div class="card">
            <div class="card-header">
                <i class="fa-regular fa-star"></i>
                <h2>⭐ bonus · active status</h2>
            </div>
            <div class="code-block">isUserActive($status) : bool</div>
            <div class="output">
                <div class="output-item">
                    <i class="fa-regular fa-circle"></i> 
                    <span>Status: "<?= $sampleStatus ?>" → <?= $activeMessage ?></span>
                </div>
                <?php 
                $otherStatus = 'inactive';
                $otherMsg = isUserActive($otherStatus) 
                    ? '<span class="pill" style="background:#14532d; color:#bbf7d0;"><i class="fa-regular fa-circle-check"></i> User is ACTIVE</span>' 
                    : '<span class="pill" style="background:#7f1d1d; color:#fecaca;"><i class="fa-regular fa-circle-xmark"></i> User is INACTIVE</span>';
                ?>
                <div class="output-item">
                    <i class="fa-regular fa-circle"></i> 
                    <span>Status: "inactive" → <?= $otherMsg ?></span>
                </div>
            </div>
        </div>
    </div>
    
   
    <div class="separator"></div>
    <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; margin: 30px 0;">
        <span class="pill" style="background:#1e1b4b; padding: 10px 22px;"><i class="fa-regular fa-circle-check" style="color:#a78bfa;"></i> built‑in = provided by PHP</span>
        <span class="pill" style="background:#1e1b4b; padding: 10px 22px;"><i class="fa-regular fa-pen-to-square" style="color:#7aa2f7;"></i> user‑defined = custom logic</span>
        <span class="pill" style="background:#1e1b4b; padding: 10px 22px;"><i class="fa-regular fa-arrow-rotate-left"></i> reusable & organized</span>
    </div>
    
    
    <div class="footer-note">
        ✨ functions.php • each card shows a mix of built‑in or custom functions • modify values and see changes • fully responsive
    </div>
</div>

</body>
</html>