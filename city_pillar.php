
<?php include('header.php'); ?>

<?php
    // กำหนดชื่อ 2 ภาษา
    $location_name_th = "เสาหลักเมือง (อินทขิล)"; 
    $location_name_en = "City Pillar Shrine (Sao Inthakhin)";
    
    // รูปภาพ
    $image_url = "https://scontent.fcnx3-1.fna.fbcdn.net/v/t39.30808-6/486716856_1067541488745148_5707250226797685365_n.jpg?_nc_cat=102&ccb=1-7&_nc_sid=13d280&_nc_ohc=ANccY0k5RdgQ7kNvwECa6lX&_nc_oc=Adk54cFuacDZgsUWR4M7tp2zI3XA0V1l3BTcLuODP5CPMBcAV4X7McM9mb2ffVvVlGWPegKYZP-ZrU7LU8z0_m7c&_nc_zt=23&_nc_ht=scontent.fcnx3-1.fna&_nc_gid=H47ccIvMzGfE0qPg13Jz7w&oh=00_Afut5B4HDl58RVQWtMeuhhuX3ENmXASiyvg9X33Z1aCRNw&oe=699F4034"; 
?>

<style>
    /* --- CSS ตกแต่ง --- */
    .detail-header {
        position: relative;
        height: 450px; /* ปรับความสูงให้รับกับ 2 บรรทัด */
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
        text-shadow: 2px 2px 4px #000;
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

    /* กล่องกิจกรรม/ทำบุญ */
    .merit-box {
        background-color: #fff9e6;
        border: 1px solid var(--gold-main);
        border-radius: 10px;
        padding: 25px;
        margin-top: 30px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .merit-header {
        color: #8B4513;
        font-weight: bold;
        font-size: 1.3rem;
        margin-bottom: 15px;
        border-bottom: 2px solid var(--gold-main);
        display: inline-block;
        padding-bottom: 5px;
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
            <h2 style="color: var(--gold-hover);"> ประวัติความเป็นมา</h2>
            <p>
                <strong>เสาอินทขิล</strong> หรือ เสาหลักเมืองเชียงใหม่ เป็นสิ่งศักดิ์สิทธิ์คู่บ้านคู่เมือง สร้างขึ้นเมื่อครั้งพ่อขุนเม็งรายมหาราชสร้างเมืองเชียงใหม่ เมื่อปี พ.ศ. 1839 เพื่อเป็นศูนย์รวมจิตใจและสร้างความมั่นคงให้กับบ้านเมือง
            </p>
            <p>
                เดิมทีเสาอินทขิลประดิษฐานอยู่ที่วัดสะดือเมือง (กลางเวียงเชียงใหม่) ต่อมาในสมัยพระเจ้ากาวิละ ได้มีการบูรณะเมืองเชียงใหม่และได้อัญเชิญเสาหลักเมืองมาประดิษฐาน ณ วัดเจดีย์หลวงวรวิหารแห่งนี้ จวบจนปัจจุบัน
            </p>
            <p>
                ทุกปีจะมีงานประเพณี <strong>"ใส่ขันดอกอินทขิล"</strong> เพื่อบูชาเสาหลักเมือง ซึ่งชาวเชียงใหม่เชื่อว่าการบูชาจะทำให้บ้านเมืองร่มเย็นเป็นสุข ฝนตกต้องตามฤดูกาล และพืชผลอุดมสมบูรณ์
            </p>
        </div>

        <div class="merit-box">
            <div class="merit-header"> การสักการะบูชา</div>
            <ul>
                <li><strong>สิ่งที่ต้องเตรียม:</strong> ดอกไม้ ธูป เทียน (ทางวัดมีจัดเตรียมไว้ให้ใส่ขันดอก)</li>
                <li><strong>คำแนะนำ:</strong> นิยมมากราบไหว้ขอพรเพื่อให้ชีวิตมีความมั่นคง หนักแน่น ดั่งเสาหลักเมือง หน้าที่การงานก้าวหน้า</li>
                <li><strong style="color: #d9534f;">ข้อห้ามสำคัญ:</strong> ห้ามสุภาพสตรีเข้าภายในวิหารเสาอินทขิล (ตามความเชื่อล้านนา) แต่สามารถยืนไหว้และวางดอกไม้ด้านหน้าวิหารได้</li>
            </ul>
        </div>
    </div>

    <div id="content-en">
        <div class="history-section">
            <h2 style="color: var(--gold-hover);"> History & Significance</h2>
            <p>
                The <strong>City Pillar</strong>, locally known as <strong>"Sao Inthakhin"</strong>, is the spiritual heart of Chiang Mai. It was originally established by King Mangrai the Great when he founded the city in 1296, symbolizing the stability and prosperity of the kingdom.
            </p>
            <p>
                Originally located at the center of the city, the pillar was moved to Wat Chedi Luang by King Kawila during the restoration of Chiang Mai in the early 19th century. It is housed in a beautiful Lanna-style vihara (temple hall).
            </p>
            <p>
                Every year, the <strong>Inthakhin Festival</strong> is held, where locals offer flowers to the pillar to ask for rain, fertility, and peace for the city.
            </p>
        </div>

        <div class="merit-box">
            <div class="merit-header"> Worship & Etiquette</div>
            <ul>
                <li style="margin-bottom: 10px;"><strong>Blessing:</strong> People worship the City Pillar to pray for <strong>stability in life</strong>, career success, and strength to overcome obstacles.</li>
                <li style="margin-bottom: 10px;"><strong>Offerings:</strong> Flowers, candles, and incense sticks are commonly used. During the festival, people place flowers in bowls around the temple.</li>
                <li style="background: #fff; border: 1px dashed #d9534f; padding: 10px; border-radius: 5px;">
                    <strong style="color: #d9534f;">⚠️ Important Rule:</strong> <br>
                    <strong>Women are strictly prohibited</strong> from entering the inner sanctuary where the City Pillar is housed. This is an ancient Lanna tradition regarding male energy and sanctity. Women can pay respect and place offerings at the entrance area.
                </li>
            </ul>
        </div>
    </div>

    <div style="text-align:center; margin-top:40px;">
        <a href="index.php" style="background:var(--text-dark); color:var(--gold-main); padding:10px 25px; border-radius:30px; text-decoration:none; transition:0.3s;">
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