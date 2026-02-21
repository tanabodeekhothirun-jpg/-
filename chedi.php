<?php include('header.php'); ?>

<?php
    // กำหนดชื่อสถานที่ 2 ภาษา
    $location_name_th = "พระธาตุเจดีย์หลวง"; 
    $location_name_en = "Phra That Chedi Luang (The Grand Pagoda)";
    
    // ลิงก์รูปภาพ (มุมมหาชนที่เห็นเจดีย์ใหญ่ๆ และพญานาค)
    $image_url = "https://images.pexels.com/photos/10548021/pexels-photo-10548021.jpeg"; 
?>

<style>
    /* --- CSS ส่วนหัว --- */
    .detail-header {
        position: relative;
        height: 500px; /* เพิ่มความสูงหน่อย เพราะเจดีย์ใหญ่ */
        overflow: hidden;
    }
    .detail-header img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }
    .header-overlay {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
        padding: 60px 20px 30px;
        text-align: center;
    }
    .page-title {
        font-family: 'Charm', cursive;
        font-size: 3rem;
        color: var(--gold-main);
        text-shadow: 2px 2px 5px #000;
        margin: 0;
    }
    .page-subtitle {
        color: #fff;
        opacity: 0.9;
        font-size: 1.2rem;
        margin-top: 5px;
        font-weight: 300;
    }
    
    .content-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 40px 20px;
        background: #fff;
    }

    /* ปุ่มสลับภาษา */
    .lang-switch {
        text-align: center;
        margin-bottom: 30px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }
    .lang-btn {
        border: 2px solid var(--gold-main);
        background: transparent;
        color: #555;
        padding: 8px 25px;
        border-radius: 30px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
        font-family: 'Sarabun', sans-serif;
    }
    .lang-btn.active {
        background: var(--gold-main);
        color: white;
        box-shadow: 0 4px 10px rgba(238, 207, 161, 0.4);
    }
    .lang-btn:hover {
        transform: translateY(-2px);
    }

    .history-section p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #444;
        text-align: justify;
        margin-bottom: 20px;
        text-indent: 40px;
    }

    /* กล่องความเชื่อ (ธีมสีอิฐโบราณ - เข้ากับเจดีย์) */
    .belief-box {
        background-color: #fff5ee; /* สีส้มอ่อนๆ (Seashell) */
        border: 2px solid #a0522d; /* สีน้ำตาลอิฐ (Sienna) */
        border-radius: 12px;
        padding: 30px;
        margin-top: 30px;
        box-shadow: 0 5px 15px rgba(160, 82, 45, 0.15);
    }
    .belief-header {
        color: #a0522d;
        font-weight: bold;
        font-size: 1.4rem;
        margin-bottom: 20px;
        text-align: center;
        font-family: 'Charm', cursive;
    }
    
    .offering-list {
        list-style: none;
        padding: 0;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }
    .offering-item {
        background: white;
        padding: 10px;
        border-radius: 8px;
        text-align: center;
        border: 1px dashed #a0522d;
        font-weight: bold;
        color: #555;
    }
    .detail-header {
        position: relative;
        height: 550px; /* เพิ่มจาก 450px เป็น 550px จะเห็นภาพส่วนบนกว้างขึ้น */
        overflow: hidden;
    }

    /* ซ่อนภาษาอังกฤษไว้ก่อน */
    #content-en { display: none; }
</style>

<div class="detail-header">
    <img src="<?php echo $image_url; ?>" alt="<?php echo $location_name_th; ?>">
    <div class="header-overlay">
        <h1 class="page-title"><?php echo $location_name_th; ?></h1>
        <div class="page-subtitle"><?php echo $location_name_en; ?></div>
    </div>
</div>

<div class="content-container">

    <div class="lang-switch">
        <button class="lang-btn active" onclick="switchLang('th')" id="btn-th">🇹🇭 ภาษาไทย</button>
        <button class="lang-btn" onclick="switchLang('en')" id="btn-en">EN English</button>
    </div>

    <div id="content-th">
        <div class="history-section">
            <h2 style="color: var(--gold-hover);"> ประวัติและความสำคัญ</h2>
            <p>
                <strong>พระธาตุเจดีย์หลวง</strong> คือเจดีย์ที่มีขนาดใหญ่ที่สุดในเชียงใหม่ เริ่มสร้างในสมัยพญาแสนเมืองมา (พ.ศ. 1934) และมาเสร็จสมบูรณ์ในสมัยพญาติโลกราช ซึ่งมีความสูงถึง 80 เมตร ถือเป็นตึกระฟ้าแห่งอาณาจักรล้านนาในสมัยนั้น
            </p>
            <p>
                ความสำคัญทางประวัติศาสตร์ที่ยิ่งใหญ่คือ <strong>"พระแก้วมรกต"</strong> เคยถูกอัญเชิญมาประดิษฐาน ณ ซุ้มจระนำด้านทิศตะวันออกของเจดีย์องค์นี้เป็นเวลานานถึง 80 ปี ก่อนจะถูกอัญเชิญไปยังหลวงพระบางและกรุงเทพมหานครในเวลาต่อมา
            </p>
            <p>
                ในปี พ.ศ. 2088 ได้เกิดเหตุการณ์แผ่นดินไหวครั้งใหญ่ ทำให้ยอดเจดีย์พังทลายลงมา เหลือเพียงครึ่งองค์ดังที่เห็นในปัจจุบัน แต่ก็ยังคงความยิ่งใหญ่และน่าเกรงขาม รอบฐานเจดีย์มีช้างปูนปั้นประดับอยู่โดยรอบ จำนวน 28 เชือก คอยค้ำจุนพระพุทธศาสนา
            </p>
        </div>

        <div class="belief-box">
            <div class="belief-header"> ความเชื่อและการสักการะ</div>
            <p style="text-align: center; margin-bottom: 20px;">
                เจดีย์หลวง เป็นสัญลักษณ์ของ <strong>"ความยิ่งใหญ่และความมั่นคง"</strong> <br>
                ชาวเชียงใหม่เชื่อว่าเป็นเจดีย์ที่บรรจุพระเกศาธาตุของพระพุทธเจ้า
            </p>

            <div style="text-align: center; margin-bottom: 15px;"><strong>จุดขอพรสำคัญ:</strong></div>
            <ul class="offering-list">
                <li class="offering-item"> ช้างมงคล (ความแข็งแกร่ง)</li>
                <li class="offering-item"> พญานาค (ความอุดมสมบูรณ์)</li>
                <li class="offering-item"> พระพุทธรูปในซุ้ม (สมาธิ)</li>
                <li class="offering-item"> เวียนเทียนรอบเจดีย์</li>
            </ul>
        </div>
    </div>

    <div id="content-en">
        <div class="history-section">
            <h2 style="color: var(--gold-hover);"> History & Significance</h2>
            <p>
                The <strong>Chedi Luang</strong> (Grand Pagoda) is the most iconic structure of the temple. Construction began in the 14th century under King Saen Muang Ma. It was completed in the mid-15th century by King Tilokaraj, reaching a height of over 80 meters, making it the tallest structure in ancient Lanna.
            </p>
            <p>
                Historically, this pagoda was once the home of the <strong>Emerald Buddha</strong> (Thailand's most sacred image) for 80 years, before it was moved to Luang Prabang and eventually to the Grand Palace in Bangkok.
            </p>
            <p>
                In 1545, a massive <strong>earthquake</strong> struck Chiang Mai, causing the top of the pagoda to collapse. Today, the structure stands at about 60 meters, yet it remains a majestic symbol of the city's resilience. The base is surrounded by 28 elephant statues, symbolizing guardians of Buddhism.
            </p>
        </div>

        <div class="belief-box">
            <div class="belief-header"> Worship & Beliefs</div>
            <p style="text-align: center; margin-bottom: 20px;">
                The pagoda symbolizes <strong>Stability, Grandeur, and Resilience.</strong> <br>
                It is believed to house the hair relics of the Lord Buddha.
            </p>

            <div style="text-align: center; margin-bottom: 15px;"><strong>Highlights to See:</strong></div>
            <ul class="offering-list">
                <li class="offering-item">Elephant Statues</li>
                <li class="offering-item">Naga Staircases</li>
                <li class="offering-item">Buddha in Niches</li>
                <li class="offering-item"> Ancient Brickwork</li>
            </ul>
        </div>
    </div>

    <div style="text-align:center; margin-top:50px;">
        <a href="index.php" style="background:var(--text-dark); color:var(--gold-main); padding:12px 30px; border-radius:50px; text-decoration:none; transition:0.3s;">
            ← Back to Map / กลับหน้าแผนที่
        </a>
    </div>

</div>

<script>
    function switchLang(lang) {
        const contentTh = document.getElementById('content-th');
        const contentEn = document.getElementById('content-en');
        const btnTh = document.getElementById('btn-th');
        const btnEn = document.getElementById('btn-en');

        if (lang === 'th') {
            contentTh.style.display = 'block';
            contentEn.style.display = 'none';
            btnTh.classList.add('active');
            btnEn.classList.remove('active');
        } else {
            contentTh.style.display = 'none';
            contentEn.style.display = 'block';
            btnEn.classList.add('active');
            btnTh.classList.remove('active');
        }
    }
</script>

<?php include('footer.php'); ?>