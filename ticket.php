<?php include('header.php'); ?>

<style>
    :root {
        --gold-main: #D4AF37;
        --gold-hover: #B8860B;
        --text-dark: #333;
        --safe-color: #28a745;
        --danger-color: #dc3545;
    }

    /* --- Hero Section --- */
    .visitor-hero {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1596501048658-002d08996b02?q=80&w=2000');
        background-size: cover; background-position: center;
        height: 200px; display: flex; align-items: center; justify-content: center; color: white;
        text-align: center; margin-bottom: 40px;
    }
    .visitor-hero h1 { font-family: 'Charm', cursive; font-size: 3rem; color: var(--gold-main); margin: 0; }

    /* --- Top Highlight Grid --- */
    .info-highlight-grid {
        max-width: 1200px; margin: -60px auto 40px;
        display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;
        padding: 0 20px; position: relative; z-index: 10;
    }

    .info-card {
        background: white; padding: 25px 20px; border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center;
        border-top: 5px solid var(--gold-main); transition: transform 0.3s ease;
        display: flex; flex-direction: column; justify-content: space-between;
    }
    .info-card:hover { transform: translateY(-5px); }
    .info-card i { font-size: 2.2rem; color: var(--gold-main); margin-bottom: 10px; }
    .info-card h3 { font-size: 1.3rem; margin-bottom: 15px; color: var(--text-dark); border-bottom: 1px solid #eee; padding-bottom: 10px; }

    /* --- Price Layout Adjustment --- */
    .price-wrapper { display: flex; flex-direction: column; gap: 10px; }
    .price-row {
        padding: 10px; border-radius: 10px; border: 1px solid #f0f0f0;
    }
    .price-thai { background: #f6fff8; border-color: #c3e6cb; }
    .price-foreign { background: #fffcf0; border-color: #ffeeba; }
    
    .price-label { font-size: 0.85rem; font-weight: bold; display: block; margin-bottom: 2px; color: #666; }
    .price-value { font-size: 1.15rem; font-weight: bold; color: var(--text-dark); }
    .price-thai .price-value { color: var(--safe-color); }
    .price-foreign .price-value { color: var(--gold-hover); }

    /* --- Dress Code Section --- */
    .dress-code-container {
        max-width: 1200px; margin: 0 auto 60px; padding: 0 20px;
    }
    .section-title {
        text-align: center; font-family: 'Charm', cursive; font-size: 2.5rem;
        color: var(--text-dark); margin-bottom: 40px;
    }

    .dress-comparison {
        display: grid; grid-template-columns: 1fr 1fr; gap: 30px;
    }

    .dress-visual-card {
        background: white; border-radius: 20px; overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .visual-header {
        padding: 15px; color: white; text-align: center; font-weight: bold; font-size: 1.2rem;
    }
    .header-do { background: var(--safe-color); }
    .header-dont { background: var(--danger-color); }

    .visual-body {
        display: grid; grid-template-columns: 1fr 1fr; gap: 15px; padding: 20px;
    }
    .img-box { text-align: center; }
    .img-box img { 
        width: 100%; max-width: 180px; height: 240px; 
        object-fit: cover; border-radius: 10px; margin-bottom: 10px;
        border: 3px solid #f0f0f0;
    }
    .img-label { font-size: 0.9rem; font-weight: bold; }

    .rules-list {
        margin-top: 20px; padding: 20px; background: #fdfbf7; border-radius: 10px;
    }
    .rules-list ul { list-style: none; padding: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .rules-list li { display: flex; align-items: center; gap: 10px; font-size: 0.95rem; }
    .rules-list i.fa-check { color: var(--safe-color); }
    .rules-list i.fa-times { color: var(--danger-color); }

    @media (max-width: 992px) {
        .info-highlight-grid { grid-template-columns: 1fr; }
        .dress-comparison { grid-template-columns: 1fr; }
    }
</style>

<div class="visitor-hero">
    <h1><?php echo ($lang == 'th' ? 'ข้อมูลการเข้าชม' : 'Visitor Information'); ?></h1>
</div>

<div class="info-highlight-grid">
    <div class="info-card">
        <div>
            <i class="far fa-clock"></i>
            <h3><?php echo ($lang == 'th' ? 'เวลาทำการ' : 'Opening Hours'); ?></h3>
            <p style="margin-bottom: 5px;"><strong><?php echo ($lang == 'th' ? 'เปิดทุกวัน' : 'Open Daily'); ?></strong></p>
            <p style="font-size: 1.5rem; font-weight: bold; color: var(--gold-hover); margin: 0;">05:00 - 22:00</p>
        </div>
        <small class="text-muted" style="margin-top: 15px;"><?php echo ($lang == 'th' ? '*จำหน่ายตั๋วถึง 17:00 น.' : '*Ticket booth until 5:00 PM'); ?></small>
    </div>

    <div class="info-card">
        <div>
            <i class="fas fa-ticket-alt"></i>
            <h3><?php echo ($lang == 'th' ? 'ค่าเข้าชม' : 'Entrance Fee'); ?></h3>
            <div class="price-wrapper">
                <div class="price-row price-thai">
                    <span class="price-label"><?php echo ($lang == 'th' ? 'ชาวไทย' : 'Thai Nationals'); ?></span>
                    <span class="price-value"><?php echo ($lang == 'th' ? 'เข้าชมฟรี' : 'Free Entry'); ?></span>
                </div>
                <div class="price-row price-foreign">
                    <span class="price-label"><?php echo ($lang == 'th' ? 'ชาวต่างชาติ' : 'Foreigners'); ?></span>
                    <div class="price-value">
                        <?php echo ($lang == 'th' ? 'ผู้ใหญ่ 50.- / เด็ก 20.-' : 'Adult 50 / Child 20'); ?> 
                        <small style="font-size: 0.7rem;">THB</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="info-card">
        <div>
            <i class="fas fa-tshirt"></i>
            <h3><?php echo ($lang == 'th' ? 'ระเบียบแต่งกาย' : 'Dress Code'); ?></h3>
            <p style="color: var(--danger-color); font-weight: bold; margin-bottom: 5px;"><?php echo ($lang == 'th' ? 'โปรดแต่งกายสุภาพ' : 'Modest Dress Required'); ?></p>
            <p style="font-size: 0.9rem; line-height: 1.4; color: #666;">
                <?php echo ($lang == 'th' ? 'งดเสื้อแขนกุด กางเกงขาสั้นเหนือเข่า' : 'No sleeveless tops or short pants'); ?>
            </p>
        </div>
        <a href="#dress-detail" style="color: var(--gold-main); font-weight: bold; text-decoration: none; margin-top: 15px; display: inline-block;">
            <?php echo ($lang == 'th' ? 'อ่านระเบียบอย่างละเอียด' : 'Read Full Policy'); ?> <i class="fas fa-arrow-right" style="font-size: 0.8rem;"></i>
        </a>
    </div>
</div>

<div class="dress-code-container" id="dress-detail">
    <h2 class="section-title"><?php echo ($lang == 'th' ? 'แนวทางการแต่งกายที่เหมาะสม' : 'Dress Code Guidelines'); ?></h2>
    
    <div class="dress-comparison">
        <div class="dress-visual-card">
            <div class="visual-header header-do">
                <i class="fas fa-check-circle"></i> <?php echo ($lang == 'th' ? 'สิ่งที่ควรปฏิบัติ (DO)' : 'Recommended (DO)'); ?>
            </div>
            <div class="visual-body">
                <div class="img-box">
                    <img src="images/man1.jpg" alt="Proper Male">
                    <div class="img-label"><?php echo ($lang == 'th' ? 'สุภาพบุรุษ' : 'Gentlemen'); ?></div>
                </div>
                <div class="img-box">
                    <img src="images/girl.jpg" alt="Proper Female">
                    <div class="img-label"><?php echo ($lang == 'th' ? 'สุภาพสตรี' : 'Ladies'); ?></div>
                </div>
            </div>
            <div class="rules-list">
                <ul>
                    <li><i class="fas fa-check"></i> <?php echo ($lang == 'th' ? 'เสื้อมีแขน' : 'Sleeved shirts'); ?></li>
                    <li><i class="fas fa-check"></i> <?php echo ($lang == 'th' ? 'กางเกงขายาว' : 'Long pants'); ?></li>
                    <li><i class="fas fa-check"></i> <?php echo ($lang == 'th' ? 'กระโปรงยาวคลุมเข่า' : 'Skirts below knee'); ?></li>
                    <li><i class="fas fa-check"></i> <?php echo ($lang == 'th' ? 'ชุดสุภาพ' : 'Polite attire'); ?></li>
                </ul>
            </div>
        </div>

        <div class="dress-visual-card">
            <div class="visual-header header-dont">
                <i class="fas fa-times-circle"></i> <?php echo ($lang == 'th' ? 'สิ่งที่ไม่ควรปฏิบัติ (DON\'T)' : 'Prohibited (DON\'T)'); ?>
            </div>
            <div class="visual-body">
                <div class="img-box">
                    <img src="images/dont1.jpg" alt="Shorts" style="filter: grayscale(1);">
                    <div class="img-label"><?php echo ($lang == 'th' ? 'กางเกงขาสั้น' : 'Shorts'); ?></div>
                </div>
                <div class="img-box">
                    <img src="images/dont3.jpg" alt="Sleeveless" style="filter: grayscale(1);">
                    <div class="img-label"><?php echo ($lang == 'th' ? 'เสื้อแขนกุด' : 'Sleeveless'); ?></div>
                </div>
            </div>
            <div class="rules-list">
                <ul>
                    <li><i class="fas fa-times"></i> <?php echo ($lang == 'th' ? 'สายเดี่ยว/เอวลอย' : 'Tank tops / Crop tops'); ?></li>
                    <li><i class="fas fa-times"></i> <?php echo ($lang == 'th' ? 'กางเกงขาสั้นมาก' : 'Short shorts'); ?></li>
                    <li><i class="fas fa-times"></i> <?php echo ($lang == 'th' ? 'ชุดซีทรู' : 'See-through clothes'); ?></li>
                    <li><i class="fas fa-times"></i> <?php echo ($lang == 'th' ? 'ชุดรัดรูปเกินไป' : 'Tight leggings'); ?></li>
                </ul>
            </div>
        </div>
    </div>

    <div style="margin-top: 30px; text-align: center; background: #fff3cd; padding: 20px; border-radius: 15px;">
        <i class="fas fa-info-circle" style="color: #856404; font-size: 1.5rem;"></i>
        <p style="margin: 10px 0 0; color: #856404;">
            <?php echo ($lang == 'th' 
                ? 'มีบริการเช่าผ้าถุง/ผ้าคลุม บริเวณทางเข้าสำหรับผู้แต่งกายไม่เรียบร้อย (ค่าธรรมเนียมเล็กน้อย)' 
                : 'Sarongs/Wraps are available for rent at the entrance for a small fee.'); ?>
        </p>
    </div>
</div>

<?php include('footer.php'); ?>