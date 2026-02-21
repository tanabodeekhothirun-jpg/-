<?php include('header.php'); ?>

<?php
    $location_name_th = "ท้าวเวสสุวรรณ (เหนือ/ใต้)";
    $location_name_en = "Thao Wessuwan (Giant Guardian)";
    $image_url = "https://cdn.chiangmainews.co.th/wp-content/uploads/2022/01/11161338/2.jpg.jpg"; 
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
        object-position: top;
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
        font-size: 1.1rem;
        margin-top: 5px;
    }
    
    .content-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 40px 20px;
        background: #fff;
    }

    /* --- ปุ่มสลับภาษา --- */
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

    /* --- เนื้อหา --- */
    .history-section p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #444;
        text-align: justify;
        margin-bottom: 20px;
        text-indent: 40px;
    }

    /* กล่องความเชื่อ (สีแดงเลือดหมู) */
    .belief-box {
        background-color: #fff0f0;
        border: 2px solid #8B0000;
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
    /* ปรับขนาดรูปภาพของไหว้ให้ใหญ่ขึ้น */
    .offering-img {
        width: 100px; /* เพิ่มขนาดจาก 50px เป็น 100px */
        height: 100px;
        object-fit: cover;
        border-radius: 15px; /* เปลี่ยนจากวงกลมเป็นสี่เหลี่ยมมุมมนให้ดูทันสมัย */
        margin-bottom: 12px;
        border: 2px solid #8B0000;
        display: block;
        margin-left: auto;
        margin-right: auto;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1); /* เพิ่มเงาให้รูปดูเด่น */
        transition: transform 0.3s ease;
    }
    
    .offering-item {
        background: white;
        padding: 20px 10px; /* เพิ่มพื้นที่ว่างด้านบน-ล่าง */
        border-radius: 12px;
        text-align: center;
        border: 1px solid #eee; /* เปลี่ยนจากเส้นประเป็นเส้นบางๆ ให้ดูพรีเมียม */
        font-weight: bold;
        color: #8B0000; /* เปลี่ยนสีตัวอักษรให้เข้ากับธีม */
        transition: 0.3s;
    }

    .offering-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(139, 0, 0, 0.15);
    }
    
    .offering-item:hover .offering-img {
        transform: scale(1.05); /* รูปขยายเล็กน้อยเวลาเอาเมาส์วาง */
    }
    .detail-header img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* ยึดการแสดงผลไว้ที่จุดกึ่งกลางของรูปภาพ */
        object-position: center; 
    }
    /* ซ่อนเนื้อหาภาษาอังกฤษไว้ก่อน */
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
                <strong>ท้าวเวสสุวรรณ</strong> (หรือท้าวกุเวร) ณ วัดเจดีย์หลวงวรวิหาร เป็นสิ่งศักดิ์สิทธิ์ที่ประดิษฐานอยู่บริเวณหน้าวัด ใกล้กับหออินทขิล ท่านเป็นหนึ่งใน "ท้าวจตุโลกบาล" ผู้ดูแลรักษาโลกมนุษย์สถิตอยู่บนสวรรค์ชั้นจตุมหาราชิกา ทำหน้าที่ปกครองเหล่ายักษ์ ภูตผีปีศาจ และคุ้มครองพระพุทธศาสนา
            </p>
            <p>
                ภายในวัดเจดีย์หลวง จะมีรูปปั้นยักษ์ทวารบาลยืนตระหง่านอยู่ 2 ตน ทั้งทางทิศเหนือและทิศใต้ เชื่อกันว่าเป็นบริวารของท้าวเวสสุวรรณที่ทำหน้าที่พิทักษ์รักษาเสาหลักเมือง (อินทขิล) และองค์พระธาตุเจดีย์หลวง ไม่ให้สิ่งชั่วร้ายย่างกรายเข้ามาในเขตพุทธาวาส
            </p>
            <p>
                ตามความเชื่อโบราณ ท้าวเวสสุวรรณยังถือเป็น <strong>"เทพเจ้าแห่งขุมทรัพย์"</strong> ผู้บันดาลโชคลาภและความร่ำรวยอีกด้วย จึงเป็นที่นิยมอย่างมากสำหรับผู้ที่ทำมาค้าขาย หรือต้องการขอพรเรื่องการเงิน
            </p>
        </div>

        <div class="belief-box">
            <div class="belief-header"> เคล็ดลับการบูชาขอพร</div>
            <p style="text-align: center; margin-bottom: 20px;">
                นิยมกราบไหว้เพื่อขอพรเรื่อง <strong>โชคลาภ การเงิน การงาน</strong> และปัดเป่าสิ่งอัปมงคล
            </p>
            <ul class="offering-list">
    <li class="offering-item">
        <img src="https://appbit-storage.s3.ap-southeast-1.amazonaws.com/local/2023/12/QjNbu5UqsIybqzB5dNoeKHpNaoDTUDec4u3wuCHc.webp" alt="Rose" class="offering-img">
        ดอกกุหลาบแดง 9 ดอก
    </li>
    <li class="offering-item">
        <img src="https://o77site.s3.ap-southeast-1.amazonaws.com/webcontenthub-source/content-390/sansiri-content-hand-holding-incense-sticks.webp" alt="Incense" class="offering-img">
        ธูป 9 ดอก
    </li>
    <li class="offering-item">
        <img src="https://www.lemon8-app.com/seo/image?item_id=7356163669761229329&index=0&sign=65fc6fad98f95bac4fe7797b553a7212" alt="Red Drink" class="offering-img">
        น้ำแดง
    </li>
    <li class="offering-item">
        <img src="https://www.nationaldaycalendar.com/.image/ar_16:9%2Cc_fill%2Ccs_srgb%2Cg_faces:center%2Cq_auto:eco%2Cw_768/MjAyNTM4MjcxNTMwNTU4NDc2/website-feature---national-eat-a-red-apple-day--december-1.png" alt="Apple" class="offering-img">
        ผลไม้มงคล (สีแดง)
    </li>
</ul>
        </div>
    </div>

    <div id="content-en">
        <div class="history-section">
            <h2 style="color: var(--gold-hover);"> History & Significance</h2>
            <p>
                <strong>Thao Wessuwan</strong> (or Lord Kuvera) is one of the Four Heavenly Kings (Chatumaharajika) in Buddhist cosmology. He is the guardian of the North and the ruler of demons and giants. His statue stands prominently near the city pillar shrine to protect the temple grounds.
            </p>
            <p>
                At Wat Chedi Luang, two large Yaksha (Giant) statues guard the entrances to the north and south. They serve as protectors of the City Pillar (Inthakhin) and the great Pagoda, warding off evil spirits and bad energy from entering the sacred area.
            </p>
            <p>
                Besides being a protector, Thao Wessuwan is also worshipped as the <strong>"God of Wealth"</strong>. It is believed that he possesses immense treasures. Therefore, business owners and people seeking financial success often come to pay respect and pray for prosperity.
            </p>
        </div>

        <div class="belief-box">
            <div class="belief-header"> Worship & Blessings</div>
            <p style="text-align: center; margin-bottom: 20px;">
                People pray for <strong>Wealth, Business Success,</strong> and <strong>Protection from Evil.</strong>
            </p>
            <div style="text-align: center; margin-bottom: 15px;"><strong>Common Offerings (Red Items)</strong></div>
            <ul class="offering-list">
    <li class="offering-item">
        <img src="https://appbit-storage.s3.ap-southeast-1.amazonaws.com/local/2023/12/QjNbu5UqsIybqzB5dNoeKHpNaoDTUDec4u3wuCHc.webp" alt="Rose" class="offering-img">
        9 Red Roses
    </li>
    <li class="offering-item">
        <img src="https://o77site.s3.ap-southeast-1.amazonaws.com/webcontenthub-source/content-390/sansiri-content-hand-holding-incense-sticks.webp" alt="Incense" class="offering-img">
        9 Incense Sticks
    </li>
    <li class="offering-item">
        <img src="https://www.lemon8-app.com/seo/image?item_id=7356163669761229329&index=0&sign=65fc6fad98f95bac4fe7797b553a7212" alt="Red Drink" class="offering-img">
        Red Soda / Water
    </li>
    <li class="offering-item">
        <img src="https://www.nationaldaycalendar.com/.image/ar_16:9%2Cc_fill%2Ccs_srgb%2Cg_faces:center%2Cq_auto:eco%2Cw_768/MjAyNTM4MjcxNTMwNTU4NDc2/website-feature---national-eat-a-red-apple-day--december-1.png" alt="Apple" class="offering-img">
        Red Fruits 
    </li>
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
        // อ้างอิง Element
        const contentTh = document.getElementById('content-th');
        const contentEn = document.getElementById('content-en');
        const btnTh = document.getElementById('btn-th');
        const btnEn = document.getElementById('btn-en');

        if (lang === 'th') {
            // แสดงไทย ซ่อนอังกฤษ
            contentTh.style.display = 'block';
            contentEn.style.display = 'none';
            // ปรับปุ่ม Active
            btnTh.classList.add('active');
            btnEn.classList.remove('active');
        } else {
            // แสดงอังกฤษ ซ่อนไทย
            contentTh.style.display = 'none';
            contentEn.style.display = 'block';
            // ปรับปุ่ม Active
            btnEn.classList.add('active');
            btnTh.classList.remove('active');
        }
    }
</script>

<?php include('footer.php'); ?>