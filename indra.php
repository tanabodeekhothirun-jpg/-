
<?php include('header.php'); ?>

<?php
    // กำหนดชื่อสถานที่ 2 ภาษา
    $location_name_th = "หอพระอินทร์"; 
    $location_name_en = "Shrine of Indra (Phra Indra)";
    
    // ลิงก์รูปภาพ (หอเล็กๆ ใกล้เสาอินทขิล หรือรูปพระอินทร์)
    // รูปสมมติจาก Unsplash ที่ให้ความรู้สึกขลังและศักดิ์สิทธิ์
    $image_url = "https://chiangmai.prd.go.th/th/file/get/file/202211186f4922f45568161a8cdf4ad2299f6d23162247.jpg"; 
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

    /* กล่องความเชื่อ (ธีมสีเขียว - พระอินทร์) */
    .belief-box {
        background-color: #f0fff4; /* สีเขียวอ่อน */
        border: 2px solid #2e8b57; /* สีเขียวเข้ม (Sea Green) */
        border-radius: 12px;
        padding: 30px;
        margin-top: 30px;
        box-shadow: 0 5px 15px rgba(46, 139, 87, 0.15);
    }
    .belief-header {
        color: #2e8b57;
        font-weight: bold;
        font-size: 1.4rem;
        margin-bottom: 20px;
        text-align: center;
        font-family: 'Charm', cursive;
    }
    
    /* รายการของไหว้ */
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
        border: 1px dashed #2e8b57;
        font-weight: bold;
        color: #555;
    }
    .offering-img {
        width: 100px; 
        height: 100px;
        object-fit: cover;
        border-radius: 15px; 
        margin-bottom: 12px;
        border: 2px solid #2e8b57; /* สีเขียวพระอินทร์ */
        display: block;
        margin-left: auto;
        margin-right: auto;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    
    .offering-item {
        background: white;
        padding: 20px 10px;
        border-radius: 12px;
        text-align: center;
        border: 1px solid #e0f2f1;
        font-weight: bold;
        color: #2e8b57;
        transition: 0.3s;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .offering-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(46, 139, 87, 0.2);
        background: #fafffa;
    }
    
    .offering-item:hover .offering-img {
        transform: scale(1.05);
    }
    .detail-header {
        position: relative;
        height: 550px; /* เพิ่มจาก 450px เป็น 550px จะเห็นภาพส่วนบนกว้างขึ้น */
        overflow: hidden;
    }
    .detail-header img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* ปรับเป็น top เพื่อให้เลื่อนลงมาเน้นเห็นส่วนบนของภาพ */
        object-position: top; 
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
                <strong>หอพระอินทร์</strong> ตั้งอยู่บริเวณหน้าวัด ใกล้กับหออินทขิล เป็นที่ประดิษฐานของ "พระอินทร์" จอมเทพแห่งสวรรค์ชั้นดาวดึงส์ ตามคติความเชื่อของชาวล้านนา พระอินทร์มีความสำคัญอย่างมากในฐานะผู้ปกปักรักษาพระพุทธศาสนาและบ้านเมือง
            </p>
            <p>
                ตำนานเล่าว่า ในอดีตพระอินทร์เป็นผู้ประทาน "เสาอินทขิล" (เสาหลักเมือง) ลงมาให้ชาวเชียงใหม่บูชา เพื่อให้บ้านเมืองร่มเย็นเป็นสุข พ้นจากภัยสงครามและโรคระบาด ดังนั้นการสร้างหอพระอินทร์ไว้คู่กับเสาหลักเมือง จึงเป็นการระลึกถึงพระคุณของท่านและเพื่อให้ท่านคอยดูแลรักษาเสาหลักเมืองให้มั่นคงสืบไป
            </p>
            <p>
                ลักษณะทางสถาปัตยกรรมเป็นวิหารทรงไทยล้านนาขนาดเล็ก ที่มีความวิจิตรบรรจง ภายในประดิษฐานรูปปั้นพระอินทร์ในลักษณะยืน พระหัตถ์ถือวชิระ (สายฟ้า) เป็นอาวุธ สื่อถึงอำนาจในการขจัดปัดเป่าสิ่งชั่วร้าย
            </p>
        </div>

        <div class="belief-box">
            <div class="belief-header"> การขอพรบูชาพระอินทร์</div>
            <p style="text-align: center; margin-bottom: 20px;">
                นิยมขอพรเรื่อง <strong>ความสำเร็จในหน้าที่การงาน</strong> การเลื่อนยศเลื่อนตำแหน่ง <br>
                และการ <strong>ขจัดอุปสรรคปัญหา</strong> ให้ผ่านพ้นไปได้ด้วยดี
            </p>

            <div style="text-align: center; margin-bottom: 15px;"><strong>ของไหว้มงคล (เน้นสีขาว/เขียว)</strong></div>
            <ul class="offering-list">
    <li class="offering-item">
        <img src="https://i.pinimg.com/originals/ab/d9/08/abd908fb704bc745dc320f0fb19362d6.jpg" alt="Jasmine" class="offering-img">
        <span>พวงมาลัยดอกมะลิ</span>
    </li>
    <li class="offering-item">
        <img src="https://i.pinimg.com/originals/c8/3b/8e/c83b8ee43cc4095595fe5a075c02578f.jpg" alt="Coconut" class="offering-img">
        <span>มะพร้าวอ่อน</span>
    </li>
    <li class="offering-item">
        <img src="https://i.pinimg.com/736x/7d/ff/f4/7dfff4477904ba67b77e5aa25617c6ce.jpg" alt="Banana" class="offering-img">
        <span>กล้วยน้ำว้า</span>
    </li>
    <li class="offering-item">
        <img src="https://th-test-11.slatic.net/p/66aa1d3dbb68197ad5fbd5b58950c398.jpg" alt="Candle" class="offering-img">
        <span>เทียนสีเหลือง/ขาว</span>
    </li>
</ul>
        </div>
    </div>

    <div id="content-en">
        <div class="history-section">
            <h2 style="color: var(--gold-hover);"> History & Significance</h2>
            <p>
                The <strong>Shrine of Indra</strong> is located near the City Pillar Shrine. It houses the statue of <strong>Lord Indra</strong> (Phra Indra), the King of Gods (Devas) in Tavatimsa Heaven according to Buddhist cosmology.
            </p>
            <p>
                According to Lanna legends, Lord Indra was the one who gifted the <strong>"Inthakhin Pillar"</strong> (City Pillar) to the people of Chiang Mai to protect the city from war and disaster. Therefore, this shrine was built to honor him as the divine guardian of the city and Buddhism.
            </p>
            <p>
                Inside the shrine stands the statue of Lord Indra, often depicted with green skin, holding a <strong>Vajra</strong> (Thunderbolt) weapon. He is believed to watch over the city's well-being and ensure justice and peace.
            </p>
        </div>

        <div class="belief-box">
            <div class="belief-header"> Worship & Blessings</div>
            <p style="text-align: center; margin-bottom: 20px;">
                Devotees pray to Lord Indra for <strong>Career Success, Promotion,</strong> <br>
                and to <strong>Overcome Obstacles</strong> in life.
            </p>

            <div style="text-align: center; margin-bottom: 15px;"><strong>Common Offerings</strong></div>
            <ul class="offering-list">
    <li class="offering-item">
        <img src="https://i.pinimg.com/originals/ab/d9/08/abd908fb704bc745dc320f0fb19362d6.jpg" alt="Jasmine" class="offering-img">
        <span>Jasmine Garlands</span>
    </li>
    <li class="offering-item">
        <img src="https://i.pinimg.com/originals/c8/3b/8e/c83b8ee43cc4095595fe5a075c02578f.jpg" alt="Coconut" class="offering-img">
        <span>Young Coconuts</span>
    </li>
    <li class="offering-item">
        <img src="https://i.pinimg.com/736x/7d/ff/f4/7dfff4477904ba67b77e5aa25617c6ce.jpg" alt="Banana" class="offering-img">
        <span>Auspicious Bananas</span>
    </li>
    <li class="offering-item">
        <img src="https://th-test-11.slatic.net/p/66aa1d3dbb68197ad5fbd5b58950c398.jpg" alt="Candle" class="offering-img">
        <span>Yellow/White Candles</span>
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