
<?php include('header.php'); ?>

<?php
    // --- 1. กำหนดเนื้อหาภาษาไทย/อังกฤษ สำหรับส่วนประวัติ ---
    $text = [
        'history_title' => [
            'th' => 'ประวัติโดยย่อ',
            'en' => 'Brief History'
        ],
        'p1' => [
            'th' => '<strong>วัดเจดีย์หลวงวรวิหาร</strong> เป็นวัดเก่าแก่คู่บ้านคู่เมืองเชียงใหม่ สร้างขึ้นในสมัยพญาแสนเมืองมา (พ.ศ. 1928) กษัตริย์ราชวงศ์มังราย',
            'en' => '<strong>Wat Chedi Luang Varavihara</strong> is a historic temple invaluable to Chiang Mai. It was built during the reign of King Saen Muang Ma (1385 AD) of the Mangrai Dynasty.'
        ],
        'p2' => [
            'th' => 'สิ่งสำคัญที่สุดของวัดคือ <strong>"พระธาตุเจดีย์หลวง"</strong> ซึ่งในอดีตเคยเป็นเจดีย์ที่สูงที่สุดในภาคเหนือ แต่ได้พังทลายลงยอดหักหายไปจากเหตุแผ่นดินไหวครั้งใหญ่เมื่อปี พ.ศ. 2088',
            'en' => 'The most significant structure is the <strong>"Grand Pagoda" (Chedi Luang)</strong>. It was once the tallest structure in Northern Thailand before its peak collapsed due to a massive earthquake in 1545.'
        ],
        'p3' => [
            'th' => 'นอกจากนี้ วัดเจดีย์หลวงยังเคยเป็นที่ประดิษฐาน <strong>พระแก้วมรกต</strong> นานถึง 80 ปี ปัจจุบันเป็นที่ตั้งของ "เสาอินทขีล" หรือเสาหลักเมืองเชียงใหม่ ซึ่งเป็นศูนย์รวมจิตใจของชาวเมือง',
            'en' => 'Additionally, the temple once housed the <strong>Emerald Buddha</strong> for 80 years. Currently, it houses the "Inthakhin Pillar" (City Pillar), which is the spiritual heart of Chiang Mai people.'
        ]
    ]; 

    // --- 2. ฐานข้อมูลชื่อสถานที่ (เพิ่ม Ticket เข้าไปให้แล้ว) ---
    $locations = [
        'ticket'=> ['th' => 'จุดจำหน่ายตั๋ว', 'en' => 'Ticket Counter'],
        'l1' => ['th' => 'เสาหลักเมือง (อินทขิล)', 'en' => 'City Pillar (Inthakhin)'],
        'l2' => ['th' => 'ท้าวเวสสุวรรณ', 'en' => 'Wessuwan Statue'],
        'l3' => ['th' => 'หอพระอินทร์', 'en' => 'Indra Shrine'],
        'l4' => ['th' => 'วิหารหลวง', 'en' => 'Grand Vihara'],
        'l5' => ['th' => 'พระธาตุเจดีย์หลวง', 'en' => 'The Grand Chedi'],
        'l6' => ['th' => 'วิหารบูรพาจารย์', 'en' => 'Burapajan Vihara'],
        'l7' => ['th' => 'วิหารจตุรมุข', 'en' => 'Chaturamuk Vihara'],
        'l8' => ['th' => 'หลวงพ่อสมปรารถนา', 'en' => 'Luang Pho Somprathana'],
        'l9' => ['th' => 'พระพุทธไสยาสน์ (พระนอน)', 'en' => 'Reclining Buddha'],
    ];
?>

<style>
    /* =========================================
       1. CSS ส่วนหัวข้อและแผนที่
       ========================================= */
    .hero-section {
        text-align: center;
        padding: 40px 20px 20px;
        background: linear-gradient(to bottom, #fff, #f4f4f4);
    }
    .hero-title {
        font-family: 'Charm', cursive;
        font-size: 3rem;
        color: var(--text-dark);
        margin: 0;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
    .hero-subtitle {
        color: #666;
        font-size: 1.1rem;
        margin-top: 10px;
    }

    /* =======================================================
       CSS ส่วนแผนที่อัจฉริยะ (Smart Interactive Map Design)
       ======================================================= */
    
    .map-wrapper {
        position: relative;
        width: 100%;
        max-width: 950px; 
        margin: 30px auto; 
        padding: 10px;
        background-color: #fff; 
        border: 2px solid #d4af37; 
        outline: 6px solid #d4af37; 
        border-radius: 15px; 
        box-shadow: 0 20px 50px rgba(0,0,0,0.3); 
        overflow: hidden;
    }

    .map-image {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 8px; 
        transition: transform 0.5s; 
    }

    /* หมุด (Pin) */
    .pin {
        position: absolute;
        transform: translate(-50%, -100%);
        cursor: pointer;
        z-index: 10;
        text-decoration: none;
    }

    /* ไอคอนในหมุด */
    /* --- สไตล์รูปภาพวงกลม (Thumbnail Pins) --- */
    .pin-img {
        width: 60px;       /* ความกว้างรูป */
        height: 60px;      /* ความสูงรูป (ต้องเท่ากันถึงจะกลม) */
        object-fit: cover; /* บังคับรูปให้เต็มกรอบโดยไม่เบี้ยว */
        border-radius: 50%;/* ทำเป็นวงกลม */
        border: 3px solid #fff; /* ขอบขาวตัดกับแผนที่ */
        box-shadow: 0 4px 8px rgba(0,0,0,0.4); /* เงา */
        transition: all 0.3s ease;
        background-color: #fff; /* สีพื้นหลังกันรููปโหลดไม่ทัน */
    }

    /* เอฟเฟกต์ตอนเอาเมาส์ชี้ที่รูป */
    .pin:hover .pin-img {
        width: 80px;  /* ขยายใหญ่ขึ้น */
        height: 80px;
        border-color: #d4af37; /* เปลี่ยนขอบเป็นสีทอง */
        transform: translateY(-10px); /* ลอยขึ้นนิดนึง */
        box-shadow: 0 10px 20px rgba(0,0,0,0.5); /* เงาชัดขึ้น */
        z-index: 50;
    }

    /* ปรับตำแหน่ง Tooltip ให้สูงขึ้นหนีรูปที่ขยาย */
    .pin:hover .pin-tooltip {
        transform: translateX(-50%) translateY(-15px); 
    }
    /* ป้ายชื่อ (Tooltip) */
    .pin-tooltip {
        position: absolute;
        bottom: 110%; 
        left: 50%;
        transform: translateX(-50%) translateY(10px);
        background: linear-gradient(135deg, #2b2b2b, #000); 
        color: #d4af37; 
        padding: 8px 16px;
        border-radius: 5px;
        font-size: 0.95rem;
        font-weight: 500;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55); 
        border-bottom: 3px solid #d4af37; 
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .pin-tooltip::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -6px;
        border-width: 6px;
        border-style: solid;
        border-color: #d4af37 transparent transparent transparent;
    }

    /* --- Hover Effects --- */
    .pin:hover .pin-icon { 
        transform: scale(1.3); 
        color: #ffcc00; 
        animation: none; 
    }

    .pin:hover .pin-tooltip {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) translateY(-5px); 
        z-index: 100;
    }

    @keyframes pulse-animation {
        0% { transform: scale(1); }
        50% { transform: scale(1.15); } 
        100% { transform: scale(1); }
    }

    /* =========================================
       2. CSS ส่วนรายการสถานที่ (List View)
       ========================================= */
    .location-list {
        max-width: 1000px;
        margin: 30px auto 50px; 
        padding: 0 20px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 15px;
    }
    .location-card {
        background: white;
        padding: 15px;
        border-radius: 8px;
        border-left: 4px solid var(--gold-main);
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        text-decoration: none;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        transition: 0.3s;
    }
    .location-card:hover {
        background: var(--gold-main);
        color: white;
        transform: translateX(5px);
    }

    /* =========================================
       3. CSS ส่วน Google Maps & History
       ========================================= */
    .info-container {
        max-width: 1200px;
        margin: 0 auto 60px;
        padding: 0 20px;
        display: grid;
        grid-template-columns: 1fr 1fr; 
        gap: 30px;
        align-items: start;
    }

    .box {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    .box:hover { transform: translateY(-5px); }

    .google-map-box {
        height: 400px;
        border: 2px solid var(--gold-main);
    }
    .google-map-box iframe {
        width: 100%;
        height: 100%;
        border: 0;
    }

    .history-box {
        padding: 30px;
        border-top: 5px solid var(--gold-main);
    }
    .history-title {
        font-family: 'Charm', cursive;
        color: var(--gold-hover);
        font-size: 2rem;
        margin-top: 0;
        margin-bottom: 20px;
        border-bottom: 1px dashed #ddd;
        padding-bottom: 10px;
    }
    .history-content p {
        line-height: 1.8;
        color: #555;
        margin-bottom: 15px;
        text-align: justify;
        font-size: 1.05rem;
    }
    .history-content strong { color: var(--text-dark); }

    @media (max-width: 900px) {
        .info-container { grid-template-columns: 1fr; }
        .google-map-box { height: 300px; }
        .hero-title { font-size: 2rem; }
    }
</style>

<div class="hero-section">
    <h1 class="hero-title"><?php echo ($lang == 'th') ? 'แผนที่ท่องเที่ยววัดเจดีย์หลวง' : 'Map of Wat Chedi Luang'; ?></h1>
    <p class="hero-subtitle">Interactive Map of Wat Chedi Luang Varavihara</p>
    <p style="font-size: 0.9rem; color: #888;">
        <?php echo ($lang == 'th') ? 'คลิกที่จุดต่างๆ บนแผนที่เพื่อดูประวัติ' : 'Click on the pins to view details'; ?>
    </p>
</div>

<div class="map-wrapper">
    
    <img src="images/map_bg.jpg.jpg" alt="Map" class="map-image">

    <a href="ticket.php" class="pin" style="top: 71.8%; left: 95.3%;"> 
        <img src="images/thumb_ticket.jpg" class="pin-img" alt="Ticket">
        <div class="pin-tooltip">1. <?php echo $locations['ticket'][$lang]; ?></div>
    </a>

    <a href="city_pillar.php" class="pin" style="top: 72.7%; left: 86.8%;"> 
        <img src="images/thumb_pillar.jpg" class="pin-img" alt="Pillar">
        <div class="pin-tooltip">2. <?php echo $locations['l1'][$lang]; ?></div>
    </a>

    <a href="wessuwan.php" class="pin" style="top: 32.1%; left: 88.4%;">
        <img src="images/thumb_wessuwan1.jpg" class="pin-img" alt="Wessuwan N">
        <div class="pin-tooltip">
            3.1 <?php echo $locations['l2'][$lang]; ?> 
            (<?php echo ($lang=='th') ? 'เหนือ' : 'North'; ?>)
        </div>
    </a>

    <a href="wessuwan.php" class="pin" style="top: 82.4%; left: 90.1%;">
        <img src="images/thumb_wessuwan2.jpg" class="pin-img" alt="Wessuwan S">
        <div class="pin-tooltip">
            3.2 <?php echo $locations['l2'][$lang]; ?> 
            (<?php echo ($lang=='th') ? 'ใต้' : 'South'; ?>)
        </div>
    </a>

    <a href="indra.php" class="pin" style="top: 83.5%; left: 82.5%;">
        <img src="images/thumb_indra.jpg" class="pin-img" alt="Indra">
        <div class="pin-tooltip">4. <?php echo $locations['l3'][$lang]; ?></div>
    </a>

    <a href="main_vihara.php" class="pin" style="top: 57.6%; left: 71.7%;">
        <img src="images/thumb_main.jpg" class="pin-img" alt="Main Vihara">
        <div class="pin-tooltip">5. <?php echo $locations['l4'][$lang]; ?></div>
    </a>

    <a href="chedi.php" class="pin" style="top: 58.8%; left: 40.9%;">
        <img src="images/thumb_chedi.jpg" class="pin-img" style="width: 80px; height: 80px; border-color: #d4af37;" alt="Chedi">
        <div class="pin-tooltip" style="font-size: 1.2em;">6. <?php echo $locations['l5'][$lang]; ?></div>
    </a>


    <a href="reclining_buddha.php" class="pin" style="top: 58.4%; left: 20.7%;">
        <img src="images/thumb_sleep.jpg" class="pin-img" alt="Reclining Buddha">
        <div class="pin-tooltip">10. <?php echo $locations['l9'][$lang]; ?></div>
    </a>
    <a href="somprathana.php" class="pin" style="top: 61.0%; left: 13.4%;">
        <img src="images/thumb_somprathana.jpg" class="pin-img" alt="Somprathana">
        <div class="pin-tooltip">9. <?php echo $locations['l8'][$lang]; ?></div>
    </a>
     <a href="chaturamuk.php" class="pin" style="top: 72.0%; left: 12.9%;">
        <img src="images/thumb_chaturamuk.jpg" class="pin-img" alt="Chaturamuk">
        <div class="pin-tooltip">8. <?php echo $locations['l7'][$lang]; ?></div>
    </a>
     <a href="burapajan.php" class="pin" style="top: 78.2%; left: 20.0%;">
        <img src="images/thumb_burapajan.jpg" class="pin-img" alt="Burapajan">
        <div class="pin-tooltip">7. <?php echo $locations['l6'][$lang]; ?></div>
    </a>

</div>

<div class="location-list">
    <a href="city_pillar.php" class="location-card">1. <?php echo $locations['l1'][$lang]; ?></a>
    <a href="wessuwan.php" class="location-card">2. <?php echo $locations['l2'][$lang]; ?></a>
    <a href="indra.php" class="location-card">3. <?php echo $locations['l3'][$lang]; ?></a>
    <a href="main_vihara.php" class="location-card">4. <?php echo $locations['l4'][$lang]; ?></a>
    <a href="chedi.php" class="location-card">5. <?php echo $locations['l5'][$lang]; ?></a>
    <a href="burapajan.php" class="location-card">6. <?php echo $locations['l6'][$lang]; ?></a>
    <a href="chaturamuk.php" class="location-card">7. <?php echo $locations['l7'][$lang]; ?></a>
    <a href="somprathana.php" class="location-card">8. <?php echo $locations['l8'][$lang]; ?></a>
    <a href="reclining_buddha.php" class="location-card">9. <?php echo $locations['l9'][$lang]; ?></a>
</div>

<main class="info-container">
    
    <div class="box google-map-box">
        <iframe 
            src="https://maps.google.com/maps?q=Wat%20Chedi%20Luang&t=&z=17&ie=UTF8&iwloc=&output=embed"
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>

    <div class="box history-box">
        <h2 class="history-title"><?php echo $text['history_title'][$lang]; ?></h2>
        <div class="history-content">
            <p><?php echo $text['p1'][$lang]; ?></p>
            <p><?php echo $text['p2'][$lang]; ?></p>
            <p><?php echo $text['p3'][$lang]; ?></p>
        </div>
    </div>

</main>

<div style="height: 50px;"></div> <?php include('footer.php'); ?>