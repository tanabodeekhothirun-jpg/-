
<?php include('header.php'); ?>

<?php
    // กำหนดชื่อสถานที่ 2 ภาษา
    $location_name_th = "พระวิหารหลวง & พระอัฏฐารส"; 
    $location_name_en = "Grand Vihara & Phra Attharot Buddha";
    
    // ลิงก์รูปภาพ (เน้นรูปภายในวิหารที่เห็นพระยืนองค์ใหญ่ หรือหน้าวิหารสวยๆ)
    $image_url = "https://i.pinimg.com/1200x/62/6f/e6/626fe65fadb7615f98186e0988347c3f.jpg"; 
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

    /* กล่องความเชื่อ (ธีมสีทองอำพัน - สง่างาม) */
    .belief-box {
        background-color: #fffcf2; /* สีครีมทอง */
        border: 2px solid #daa520; /* สีทอง GoldenRod */
        border-radius: 12px;
        padding: 30px;
        margin-top: 30px;
        box-shadow: 0 5px 15px rgba(218, 165, 32, 0.15);
    }
    .belief-header {
        color: #b8860b; /* Dark GoldenRod */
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
        border: 1px dashed #b8860b;
        font-weight: bold;
        color: #555;
    }
    .detail-header {
        position: relative;
        height: 550px; /* เพิ่มจาก 450px เป็น 550px จะเห็นภาพส่วนบนกว้างขึ้น */
        overflow: hidden;
    }
    .detail-header img {
        width: 100%;
        height: 120%;
        object-fit: cover;
        /* ปรับเป็น top เพื่อให้เลื่อนลงมาเน้นเห็นส่วนบนของภาพ */
        object-position: center; 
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
                <strong>พระวิหารหลวง</strong> เป็นอาคารสถาปัตยกรรมล้านนาขนาดใหญ่ที่มีความงดงามวิจิตรตระการตา สร้างขึ้นใหม่ทับหลังเดิมโดยครูบาศรีวิชัย (นักบุญแห่งล้านนา) ในปี พ.ศ. 2471 หน้าบันประดับด้วยลวดลายแกะสลักไม้รูปนกยูงพันและพรรณพฤกษา ซึ่งเป็นสัญลักษณ์ของความสูงส่ง
            </p>
            <p>
                ภายในวิหารเป็นที่ประดิษฐานของ <strong>"พระอัฏฐารส"</strong> พระพุทธรูปยืนปางห้ามญาติที่มีความสูงถึง 18 ศอก (ประมาณ 9 เมตร) หล่อด้วยทองสัมฤทธิ์ สร้างขึ้นตั้งแต่สมัยพระเจ้าติโลกราช (พ.ศ. 1954) ถือเป็นพระพุทธรูปที่มีความเก่าแก่และศักดิ์สิทธิ์คู่เมืองเชียงใหม่มาช้านาน
            </p>
            <p>
                นอกจากพระอัฏฐารสแล้ว ยังมีพระอัครสาวกยืนอยู่เบื้องซ้ายและขวา คือ พระโมคคัลลานะและพระสารีบุตร ซึ่งมีความงดงามอ่อนช้อยตามแบบฉบับศิลปะล้านนาผสมสุโขทัย
            </p>
        </div>

        <div class="belief-box">
            <div class="belief-header"> การสักการะบูชา</div>
            <p style="text-align: center; margin-bottom: 20px;">
                พระอัฏฐารส เป็นพระพุทธรูปปาง <strong>"ห้ามญาติ"</strong> เชื่อกันว่ามีพุทธคุณในด้าน <br>
                <strong>การยุติข้อขัดแย้ง สร้างความปรองดอง</strong> และนำความสงบสุขมาสู่ครอบครัว
            </p>

            <div style="text-align: center; margin-bottom: 15px;"><strong>นิยมขอพรเรื่อง</strong></div>
            <ul class="offering-list">
                <li class="offering-item"> ความสงบสุขร่มเย็น</li>
                <li class="offering-item"> ความรักในครอบครัว</li>
                <li class="offering-item"> ขจัดความขัดแย้ง</li>
                <li class="offering-item"> สมาธิและปัญญา</li>
            </ul>
        </div>
    </div>

    <div id="content-en">
        <div class="history-section">
            <h2 style="color: var(--gold-hover);"> History & Significance</h2>
            <p>
                The <strong>Grand Vihara (Vihara Luang)</strong> is a magnificent Lanna-style assembly hall. The current structure was renovated in 1928 by Kruba Srivichai, the patron saint of Lanna. The entrance features beautiful wood carvings of peacocks, symbolizing nobility and royalty.
            </p>
            <p>
                Inside the hall stands the majestic <strong>"Phra Attharot"</strong>, an 18-cubit (approx. 9 meters) tall standing Buddha image made of bronze. It dates back to the reign of King Tilokaraj (1411 AD) and is considered one of the most significant Buddha images in Chiang Mai.
            </p>
            <p>
                The Buddha is in the <strong>"Pacifying Relatives"</strong> posture (Pang Ham Yat), with the right hand raised. Flanking the main image are statues of the two chief disciples, Moggallana and Sariputta.
            </p>
        </div>

        <div class="belief-box">
            <div class="belief-header"> Worship & Blessings</div>
            <p style="text-align: center; margin-bottom: 20px;">
                Since the Buddha is in the posture of "Stopping the Relatives from Fighting," <br>
                it is believed to bestow <strong>Harmony, Peace, and Unity.</strong>
            </p>

            <div style="text-align: center; margin-bottom: 15px;"><strong>Prayers For:</strong></div>
            <ul class="offering-list">
                <li class="offering-item"> Inner Peace</li>
                <li class="offering-item"> Family Harmony</li>
                <li class="offering-item"> Ending Conflicts</li>
                <li class="offering-item"> Wisdom</li>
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