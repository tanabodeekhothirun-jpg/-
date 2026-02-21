<?php
// ==========================================
// ส่วนที่ 1: PHP LOGIC (การทำงานฝั่ง Server)
// ==========================================

// 1.1 ตรวจสอบภาษา
$lang = isset($_GET['lang']) && $_GET['lang'] == 'en' ? 'en' : 'th';

// 1.2 ฟังก์ชันช่วยสร้างลิงก์ (เพื่อให้ภาษาติดไปด้วยตลอด)
function linkTo($page) {
    global $lang;
    return $page . (strpos($page, '?') !== false ? '&' : '?') . "lang=" . $lang;
}

// 1.3 ฐานข้อมูลคำศัพท์เมนูหลัก
$m = [
    'brand' => ['th' => 'วัดเจดีย์หลวง', 'en' => 'Wat Chedi Luang'],
    'home'  => ['th' => 'หน้าหลัก', 'en' => 'Home'],
    'ticket'=> ['th' => 'ตั๋วเข้าชม', 'en' => 'Tickets'],
    'places'=> ['th' => 'สถานที่ภายในวัด ▾', 'en' => 'Locations ▾'],
    'contact'=>['th' => 'ติดต่อเรา', 'en' => 'Contact Us'],
    // --- ส่วนที่เพิ่มใหม่ 1: เพิ่มคำศัพท์สำหรับเมนูผู้จัดทำ ---
    'creator'=>['th' => 'ผู้จัดทำ', 'en' => 'Creators'] 
];

// 1.4 ฐานข้อมูลเมนูย่อย (สถานที่)
$sub_m = [
    'city_pillar.php'      => ['th' => 'เสาหลักเมือง (อินทขิล)', 'en' => 'City Pillar (Inthakhin)'],
    'wessuwan.php'         => ['th' => 'ท้าวเวสสุวรรณ', 'en' => 'Thao Wessuwan'],
    'indra.php'           => ['th' => 'หอพระอินทร์', 'en' => 'Indra Hall'],
    'main_vihara.php'     => ['th' => 'วิหารหลวง & พระประธาน', 'en' => 'Main Vihara & Buddha'],
    'chedi.php'           => ['th' => 'พระธาตุเจดีย์หลวง', 'en' => 'The Grand Chedi'],
    'burapajan.php'       => ['th' => 'วิหารหลวงปู่มั่น', 'en' => 'Luang Pu Mun Vihara'],
    'chaturamuk.php'      => ['th' => 'วิหารจตุรมุขบูรพาจารย์', 'en' => 'Chaturamuk Vihara'],
    'somprathana.php'     => ['th' => 'หลวงพ่อสมปรารถนา', 'en' => 'Buddha of Fulfillment'],
    'reclining_buddha.php'=> ['th' => 'พระนอน (พระพุทธไสยาสน์)', 'en' => 'Reclining Buddha'],
];
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $m['brand'][$lang]; ?> - Chiang Mai</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Charm:wght@400;700&family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --gold-main: #eecfa1;
            --gold-hover: #d4af37;
            --text-dark: #333333;
            --nav-bg: rgba(0, 0, 0, 0.95);
            --bg-light: #f4f4f4;
        }

        body {
            margin: 0; padding: 0;
            font-family: 'Sarabun', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        header {
            background-color: var(--nav-bg);
            padding: 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(238, 207, 161, 0.3);
            height: 70px;
            display: flex;
            align-items: center;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-img {
            height: 50px;
            width: auto;
            object-fit: contain;
        }

        .brand-text {
            font-family: 'Charm', cursive;
            font-size: 1.5rem;
            color: var(--gold-main);
            white-space: nowrap;
        }

        .nav-links {
            display: flex;
            gap: 5px;
            height: 100%;
            align-items: center;
        }

        .nav-item {
            text-decoration: none;
            color: var(--gold-main);
            font-size: 1rem;
            padding: 10px 15px;
            transition: 0.3s;
            border-radius: 4px;
        }

        .nav-item:hover {
            color: #fff;
            background-color: rgba(255,255,255,0.1);
        }

        .dropdown { position: relative; display: inline-block; }
        
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: rgba(0, 0, 0, 0.95);
            min-width: 240px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            border-top: 2px solid var(--gold-main);
            top: 100%; left: 0;
            padding: 10px 0;
        }

        .dropdown-content a {
            color: var(--gold-main);
            padding: 10px 16px;
            text-decoration: none;
            display: block;
            font-size: 0.95rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .dropdown:hover .dropdown-content { display: block; }

        .lang-switch {
            margin-left: 15px;
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--gold-main);
            font-size: 0.9rem;
            border-left: 1px solid rgba(255,255,255,0.3);
            padding-left: 15px;
        }
        .lang-link {
            text-decoration: none;
            color: #888;
            font-weight: bold;
            transition: 0.3s;
        }
        .lang-link.active {
            color: var(--gold-main);
            text-shadow: 0 0 5px rgba(238, 207, 161, 0.5);
            text-decoration: underline;
        }
        .lang-link:hover { color: #fff; }

        @media (max-width: 900px) {
            header { height: auto; padding: 10px 0; }
            .nav-container { flex-direction: column; gap: 15px; }
            .nav-links { flex-direction: column; width: 100%; align-items: center;}
            .dropdown { width: 100%; text-align: center; }
            .dropdown-content { position: relative; width: 100%; border-top: none; }
            .lang-switch { border-left: none; padding-left: 0; margin-top: 10px; margin-left: 0; }
        }
    </style>
</head>
<body>

    <header>
        <div class="nav-container">
            <a href="<?php echo linkTo('index.php'); ?>" class="nav-brand">
                <img src="143975-removebg-preview.png" alt="Logo" class="logo-img" onerror="this.src='https://via.placeholder.com/50x50?text=No+Image'"> 
                <span class="brand-text"><?php echo $m['brand'][$lang]; ?></span>
            </a>
            
            <nav class="nav-links">
                <a href="<?php echo linkTo('index.php'); ?>" class="nav-item"><?php echo $m['home'][$lang]; ?></a>

                <a href="<?php echo linkTo('ticket.php'); ?>" class="nav-item"><?php echo $m['ticket'][$lang]; ?></a>

                <div class="dropdown">
                    <a href="#" class="nav-item"><?php echo $m['places'][$lang]; ?></a>
                    <div class="dropdown-content">
                        <?php foreach($sub_m as $link => $text): ?>
                            <a href="<?php echo linkTo($link); ?>">
                                <?php echo $text[$lang]; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <a href="<?php echo linkTo('contact.php'); ?>" class="nav-item"><?php echo $m['contact'][$lang]; ?></a>

                <a href="<?php echo linkTo('creator.php'); ?>" class="nav-item"><?php echo $m['creator'][$lang]; ?></a>

                <div class="lang-switch">
                    <a href="?lang=th" class="lang-link <?php echo $lang=='th'?'active':''; ?>">TH</a>
                    <span>|</span>
                    <a href="?lang=en" class="lang-link <?php echo $lang=='en'?'active':''; ?>">EN</a>
                </div>
            </nav>
        </div>
    </header>
    
    <main style="flex: 1;">