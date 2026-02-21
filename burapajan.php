
<?php include('header.php'); ?>

<?php
    // กำหนดชื่อสถานที่ 2 ภาษา
    $location_name_th = "วิหารบูรพาจารย์ (หลวงปู่มั่น ภูริทัตโต)"; 
    $location_name_en = "Vihara Burapajan (Luang Pu Mun Bhuridatto)";
    
    // ลิงก์รูปภาพ (บรรยากาศวิหารที่สงบ หรือรูปปั้นเกจิอาจารย์)
    $image_url = "https://ak-d.tripcdn.com/images/0HJ5r12000p1g8lfoEC3F_C_1200_800_Q70.jpg?proc=source%2ftrip"; 
?>

<style>
    /* --- CSS ส่วนหัว --- */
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
        font-size: 2.5rem; /* ลดขนาดลงนิดนึงเพราะชื่อยาว */
        color: var(--gold-main);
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

    /* กล่องความเชื่อ (ธีมสีเขียวป่า/น้ำตาล - สงบ เย็น) */
    .belief-box {
        background-color: #f7fff7; /* สีเขียวอ่อนจางๆ */
        border: 2px solid #556b2f; /* DarkOliveGreen */
        border-radius: 12px;
        padding: 30px;
        margin-top: 30px;
        box-shadow: 0 5px 15px rgba(85, 107, 47, 0.15);
    }
    .belief-header {
        color: #556b2f;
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
        border: 1px dashed #556b2f;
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
                <strong>วิหารบูรพาจารย์</strong> เป็นสถานที่ศักดิ์สิทธิ์ที่สร้างขึ้นเพื่อรำลึกถึงพระคุณของครูบาอาจารย์ผู้ปฏิบัติดีปฏิบัติชอบ โดยเฉพาะอย่างยิ่ง <strong>"หลวงปู่มั่น ภูริทัตโต"</strong> พระอาจารย์ใหญ่ฝ่ายวิปัสสนากรรมฐาน (สายวัดป่า)
            </p>
            <p>
                ในอดีต หลวงปู่มั่น ภูริทัตโต เคยดำรงตำแหน่งเจ้าอาวาสวัดเจดีย์หลวงวรวิหาร ในช่วงสั้นๆ (ประมาณ พ.ศ. 2471) ท่านเป็นผู้เคร่งครัดในพระธรรมวินัยและการปฏิบัติสมาธิภาวนา เป็นแม่ทัพธรรมผู้ยิ่งใหญ่ที่วางรากฐาน "กองทัพธรรมพระกรรมฐาน" ในภาคเหนือและภาคอีสาน
            </p>
            <p>
                ภายในวิหารประดิษฐานรูปเหมือนของหลวงปู่มั่น และอดีตเจ้าอาวาสองค์สำคัญ เพื่อให้พุทธศาสนิกชนได้เข้ามากราบไหว้ระลึกถึงคำสอน อันเน้นเรื่องความเรียบง่าย การละกิเลส และการเจริญสติปัญญา
            </p>
        </div>

        <div class="belief-box">
            <div class="belief-header"> การปฏิบัติบูชาและขอพร</div>
            <p style="text-align: center; margin-bottom: 20px;">
                หลวงปู่มั่น ยกย่องการ <strong>"ปฏิบัติบูชา"</strong> (การทำความดี/นั่งสมาธิ) สูงกว่าสิ่งอื่นใด <br>
                นิยมขอพรเรื่อง <strong>สติปัญญา ความอดทน และความสงบสุขทางใจ</strong>
            </p>

            <div style="text-align: center; margin-bottom: 15px;"><strong>สิ่งที่ควรปฏิบัติ:</strong></div>
            <ul class="offering-list">
                <li class="offering-item"> ดอกมะลิ / พวงมาลัย</li>
                <li class="offering-item"> นั่งสมาธิ (ดีที่สุด)</li>
                <li class="offering-item"> สวดมนต์ด้วยความสงบ</li>
                <li class="offering-item"> น้ำเปล่าสะอาด</li>
            </ul>
        </div>
    </div>

    <div id="content-en">
        <div class="history-section">
            <h2 style="color: var(--gold-hover);"> History & Significance</h2>
            <p>
                <strong>Vihara Burapajan</strong> is a hall dedicated to the "Great Teachers" of the past, specifically <strong>Luang Pu Mun Bhuridatto</strong>, the most renowned meditation master in modern Thai history and the founder of the Thai Forest Tradition.
            </p>
            <p>
                Luang Pu Mun once served as the Abbot of Wat Chedi Luang around 1928. He is highly respected for his strict adherence to the monastic code (Vinaya) and his rigorous meditation practice in the forests. He is considered an "Arahant" (enlightened being) by many Thai people.
            </p>
            <p>
                Inside the hall, you will find lifelike wax figures and statues of Luang Pu Mun and other former abbots. It is a place of deep respect, silence, and reflection on the Dhamma (Buddhist teachings).
            </p>
        </div>

        <div class="belief-box">
            <div class="belief-header"> Worship & Practice</div>
            <p style="text-align: center; margin-bottom: 20px;">
                The best way to honor Luang Pu Mun is through <strong>"Meditation"</strong> and good conduct. <br>
                People pray here for <strong>Wisdom, Mindfulness, and Inner Peace.</strong>
            </p>

            <div style="text-align: center; margin-bottom: 15px;"><strong>Recommended Offerings:</strong></div>
            <ul class="offering-list">
                <li class="offering-item"> Jasmine Garlands</li>
                <li class="offering-item"> Meditation (Highly Recommended)</li>
                <li class="offering-item"> Peaceful Chanting</li>
                <li class="offering-item">💧 Clean Water</li>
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