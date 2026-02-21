<?php include('header.php'); ?>

<?php
    // --- Logic จำลองการส่งข้อความ ---
    $success_msg = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // ในระบบจริงจะมีการส่งเมลหรือบันทึก DB ตรงนี้
        $success_msg = ($lang == 'th') ? "ส่งข้อความสำเร็จ! เราจะติดต่อกลับโดยเร็วที่สุด" : "Message sent! We will get back to you soon.";
    }
?>

<style>
    .contact-hero {
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1596501048658-002d08996b02?q=80&w=2000');
        background-size: cover; background-position: center;
        height: 200px; display: flex; align-items: center; justify-content: center; color: white;
    }
    .contact-hero h1 { font-family: 'Charm', cursive; font-size: 3rem; color: var(--gold-main); }

    .contact-container {
        max-width: 1100px; margin: -40px auto 60px;
        display: grid; grid-template-columns: 1fr 1.5fr; gap: 30px; padding: 0 20px;
    }

    /* ฝั่งซ้าย: ข้อมูลติดต่อ */
    .info-sidebar {
        background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .info-item { display: flex; align-items: center; gap: 15px; margin-bottom: 25px; }
    .info-icon-circle {
        width: 45px; height: 45px; background: var(--temple-gold); border-radius: 50%;
        display: flex; align-items: center; justify-content: center; padding: 10px; box-sizing: border-box;
    }
    .info-icon-img { width: 100%; height: 100%; object-fit: contain; filter: brightness(0) invert(1); }
    .info-text h4 { margin: 0; color: var(--accent-gold); font-size: 1rem; }
    .info-text p { margin: 3px 0 0; color: #666; font-size: 0.9rem; }

    /* ฝั่งขวา: ฟอร์ม */
    .form-card {
        background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; }
    .form-control {
        width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Sarabun';
    }
    .btn-submit {
        background: var(--temple-gold); color: white; border: none; padding: 12px 30px;
        border-radius: 8px; font-weight: bold; cursor: pointer; width: 100%; transition: 0.3s;
    }
    .btn-submit:hover { background: #333; }
    .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }

    @media (max-width: 850px) { .contact-container { grid-template-columns: 1fr; margin-top: 20px; } }
    .btn-submit {
        background: #b8860b; /* สีทองเข้ม (Temple Gold) - เห็นชัดแน่นอน */
        color: white; /* ตัวอักษรสีขาว */
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: bold;
        font-size: 1.1rem;
        cursor: pointer;
        width: 100%;
        transition: all 0.3s ease; /* ทำให้การเปลี่ยนสีดูนุ่มนวล */
        box-shadow: 0 4px 6px rgba(0,0,0,0.1); /* เพิ่มเงาให้ปุ่มดูลอยออกมา */
    }

    .btn-submit:hover {
        background: #333333; /* เปลี่ยนเป็นสีดำเมื่อเอาเมาส์ไปชี้ */
        transform: translateY(-2px); /* ปุ่มขยับขึ้นเล็กน้อยเวลาชี้ */
        box-shadow: 0 6px 12px rgba(0,0,0,0.2);
    }

    .btn-submit:active {
        transform: translateY(0); /* เมื่อกดปุ่มจะยุบลงไปเหมือนกดปุ่มจริง */
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        display: flex; /* จัดไอคอนกับข้อความให้อยู่บรรทัดเดียวกัน */
        align-items: center;
        gap: 15px;
        border-left: 6px solid #28a745;
        animation: slideIn 0.5s ease-out; /* เพิ่มลูกเล่นตอนข้อความปรากฏ */
    }

    /* ลูกเล่นเลื่อนขึ้นตอนแสดงผล */
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .alert-icon-img {
        width: 30px;
        height: 30px;
        object-fit: contain;
    }

    .alert-text {
        font-weight: 600;
        font-size: 1rem;
    }
</style>

<div class="contact-hero">
    <h1><?php echo ($lang == 'th' ? 'ติดต่อเรา' : 'Contact Us'); ?></h1>
</div>

<div class="contact-container">
    <aside class="info-sidebar">
        <div class="info-item">
            <div class="info-icon-circle">
                <img src="https://cdn-icons-png.flaticon.com/512/1216/1216895.png" class="info-icon-img">
            </div>
            <div class="info-text">
                <h4><?php echo ($lang == 'th' ? 'ที่ตั้ง' : 'Location'); ?></h4>
                <p>103 Prapokkloa Rd, Chiang Mai</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon-circle">
                <img src="https://cdn-icons-png.flaticon.com/512/3059/3059502.png" class="info-icon-img">
            </div>
            <div class="info-text">
                <h4><?php echo ($lang == 'th' ? 'โทรศัพท์' : 'Phone'); ?></h4>
                <p>053-276-140</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon-circle">
                <img src="https://cdn-icons-png.flaticon.com/512/2088/2088617.png" class="info-icon-img">
            </div>
            <div class="info-text">
                <h4><?php echo ($lang == 'th' ? 'เวลาเปิดทำการ' : 'Hours'); ?></h4>
                <p>Daily 06:00 - 18:00</p>
            </div>
        </div>

        <div style="border-radius: 10px; overflow: hidden; margin-top: 20px;">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3777.164803554157!2d98.98401307595333!3d18.787685661138884!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30da300705a815a1%3A0xc487a5538e1f0e21!2z4Lin4Lix4LiU4LmA4LiI4LiU4Li14Lii4Liy4Lil4Lin4Lix4LiH4Lin4Lix4Lij4Lin4Li04Lir4Liy4Lij!5e0!3m2!1sth!2sth!4v1700000000000" 
                width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </aside>

    <section class="form-card">
        <?php if ($success_msg): ?>
            <div class="alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label><?php echo ($lang == 'th' ? 'ชื่อของคุณ' : 'Your Name'); ?></label>
                <input type="text" name="name" class="form-control" placeholder="John Doe" required>
            </div>
            <div class="form-group">
                <label><?php echo ($lang == 'th' ? 'อีเมล' : 'Email Address'); ?></label>
                <input type="email" name="email" class="form-control" placeholder="example@email.com" required>
            </div>
            <div class="form-group">
                <label><?php echo ($lang == 'th' ? 'หัวข้อ' : 'Subject'); ?></label>
                <input type="text" name="subject" class="form-control" placeholder="Inquiry" required>
            </div>
            <div class="form-group">
                <label><?php echo ($lang == 'th' ? 'ข้อความ' : 'Message'); ?></label>
                <textarea name="message" class="form-control" rows="5" placeholder="..." required></textarea>
            </div>
            <section class="form-card">
    <?php if ($success_msg): ?>
        <div class="alert-success">
            <img src="https://cdn-icons-png.flaticon.com/512/190/190411.png" class="alert-icon-img" alt="Success">
            <div class="alert-text">
                <?php echo $success_msg; ?>
            </div>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <button type="submit" class="btn-submit">
            <?php echo ($lang == 'th' ? 'ส่งข้อความ' : 'Send Message'); ?>
        </button>
    </form>
</section>
        </form>
    </section>
</div>

<div style="height: 50px;"></div>
<?php include('footer.php'); ?>