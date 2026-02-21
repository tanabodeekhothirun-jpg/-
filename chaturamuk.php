<?php include('header.php'); ?>

<?php
    // กำหนดชื่อสถานที่ 2 ภาษา
    $location_name_th = "วิหารจตุรมุขบูรพาจารย์"; 
    $location_name_en = "Vihara Chaturamuk Buraphanchan";
    
    // ลิงก์รูปภาพ (ใช้รูปแนวสถาปัตยกรรมไทยวิจิตร หรือวิหารที่มี 4 ทิศ)
    $image_url = "https://gerryganttphotography.com/images/chiangmai/DTHCM0061WatChediLuangWorawihan.jpg"; 
?>

<style>
    /* --- CSS ส่วนหัว (ตามต้นฉบับ) --- */
    .detail-header {
        position: relative;
        height: 450px;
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
        font-size: 2.5rem;
        color: var(--gold-main); /* ตรวจสอบว่ามีตัวแปรนี้ใน header.php หรือ css หลัก */
        text-shadow: 2px 2px 5px #000;
        margin: 0;
        line-height: 1.2;
    }
    .page-subtitle {
        color: #fff;
        opacity: 0.9;
        font-size: 1.1rem;
        margin-top: 10px;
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
        border: 2px solid var(--gold-main); /* หรือใช้สี #d4af37 แทนถ้าไม่มีตัวแปร */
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
        box-shadow: 0 4px 10px rgba(212, 175, 55, 0.4);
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

    /* กล่องความเชื่อ (ธีมสีแดงเลือดหมู/ทอง - ขลังและศักดิ์สิทธิ์) */
    .belief-box {
        background-color: #fffbf0; /* สีครีมทองอ่อนๆ */
        border: 2px solid #8B0000; /* DarkRed */
        border-radius: 12px;
        padding: 30px;
        margin-top: 30px;
        box-shadow: 0 5px 15px rgba(139, 0, 0, 0.1);
    }
    .belief-header {
        color: #8B0000;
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
        border: 1px dashed #8B0000;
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
            <h2 style="color: #8B0000;"> สถาปัตยกรรมและความสำคัญ</h2>
            <p>
                <strong>วิหารจตุรมุขบูรพาจารย์</strong> เป็นสถาปัตยกรรมที่โดดเด่นด้วยรูปทรง <strong>"จตุรมุข"</strong> คือมีหน้าบันหันออกไปทั้ง 4 ทิศ (เหนือ, ใต้, ออก, ตก) ยอดมณฑปประดับลวดลายศิลปะไทยผสมผสานล้านนาอย่างวิจิตรบรรจง สร้างขึ้นเพื่อเป็นอนุสรณ์สถานรำลึกถึงพระคุณของบูรพาจารย์ (อดีตเจ้าอาวาสและครูบาอาจารย์)
            </p>
            <p>
                ภายในวิหารเป็นที่ประดิษฐานรูปหล่อของพระมหาเถระผู้ทรงคุณธรรม และอดีตบูรพาจารย์ผู้มีคุณูปการต่อวัด รูปทรงสี่ทิศนี้ยังแฝงคติธรรมเรื่อง <strong>"พรหมวิหาร 4"</strong> (เมตตา กรุณา มุทิตา อุเบกขา) ซึ่งเป็นธรรมะของผู้เป็นใหญ่และผู้ปกครองที่ต้องแผ่ไปให้ไพศาลในทุกทิศทาง
            </p>
            <p>
                บรรยากาศโดยรอบวิหารมีความเงียบสงบ เหมาะแก่การเดินจงกรมและเจริญสติ เพื่อระลึกถึงคำสอนของครูบาอาจารย์ที่ท่านได้วางแนวทางไว้ให้
            </p>
        </div>

        <div class="belief-box">
            <div class="belief-header"> การกราบไหว้บูชาครูบาอาจารย์</div>
            <p style="text-align: center; margin-bottom: 20px;">
                การบูชาบูรพาจารย์ เชื่อว่าจะส่งผลให้เกิด <strong>"ความเจริญก้าวหน้าในชีวิต"</strong> <br>
                เป็นสิริมงคลแก่ตนเองในฐานะศิษย์ที่มีความกตัญญู (กตัญญูกตเวที)
            </p>

            <div style="text-align: center; margin-bottom: 15px;"><strong>เครื่องสักการะแนะนำ:</strong></div>
            <ul class="offering-list">
                <li class="offering-item"> จุดธูปเทียนบูชา</li>
                <li class="offering-item"> พวงมาลัยดอกมะลิสด</li>
                <li class="offering-item"> การสวดมนต์ระลึกคุณ</li>
                <li class="offering-item"> นั่งสมาธิถวายเป็นพุทธบูชา</li>
            </ul>
        </div>
    </div>

    <div id="content-en">
        <div class="history-section">
            <h2 style="color: #8B0000;"> Architecture & Significance</h2>
            <p>
                The <strong>Vihara Chaturamuk Buraphanchan</strong> is a magnificent hall characterized by its <strong>"Chaturamuk"</strong> style architecture, meaning a tetrahedral structure with four gable ends facing the four cardinal directions (North, South, East, West). It is adorned with exquisite applied Thai and Lanna art.
            </p>
            <p>
                This Vihara was constructed as a memorial to honor the <strong>"Buraphanchan"</strong> (Past Masters and former Abbots). Inside, statues of revered monks are enshrined, allowing disciples to pay homage.
            </p>
            <p>
                The four-faced design symbolically represents the <strong>"Four Sublime States of Mind" (Brahma-vihara)</strong>: Loving-kindness (Metta), Compassion (Karuna), Sympathetic Joy (Mudita), and Equanimity (Upekkha), which should be spread boundlessly in all directions.
            </p>
        </div>

        <div class="belief-box">
            <div class="belief-header"> Worship & Blessings</div>
            <p style="text-align: center; margin-bottom: 20px;">
                Paying respect to the Great Masters is believed to bring <strong>"Prosperity and Wisdom"</strong> <br>
                through the virtue of Gratitude (Katanyu).
            </p>

            <div style="text-align: center; margin-bottom: 15px;"><strong>Recommended Offerings:</strong></div>
            <ul class="offering-list">
                <li class="offering-item"> Incense & Candles</li>
                <li class="offering-item"> Fresh Jasmine Garlands</li>
                <li class="offering-item"> Chanting</li>
                <li class="offering-item"> Meditation (Highest Offering)</li>
            </ul>
        </div>
    </div>

    <div style="text-align:center; margin-top:50px;">
        <a href="index.php" style="background:var(--text-dark, #333); color:var(--gold-main, #d4af37); padding:12px 30px; border-radius:50px; text-decoration:none; transition:0.3s;">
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