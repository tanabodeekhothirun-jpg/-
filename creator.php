<?php 
// นำเข้า Header (สมมติว่าคุณแยก Header ไว้ หรือถ้าไม่ได้แยก ให้ Copy ส่วนบนของไฟล์เดิมมาวางที่นี่)
// หมายเหตุ: ในทางปฏิบัติควรแยกส่วนบนเป็น header.php แล้วใช้ include 'header.php';
// แต่ถ้าคุณใช้ไฟล์เดียว ให้ Copy โค้ดส่วนบนทั้งหมดมาวางไว้ก่อนบรรทัดนี้ครับ
include 'header.php'; // หรือ Copy โค้ดส่วนบนมาวางแทนบรรทัดนี้
?>

<style>
    /* CSS เฉพาะหน้านี้ */
    .creator-section {
        padding: 50px 20px;
        max-width: 1200px;
        margin: 0 auto;
        text-align: center;
    }
    .page-title {
        font-family: 'Charm', cursive;
        font-size: 2.5rem;
        color: var(--gold-hover);
        margin-bottom: 40px;
    }
    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        justify-content: center;
    }
    .team-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
        border: 1px solid #eee;
    }
    .team-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    .profile-img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        background-color: #ddd; /* สีเทารองพื้น */
    }
    .card-info {
        padding: 20px;
    }
    .name {
        font-size: 1.2rem;
        font-weight: bold;
        color: var(--text-dark);
        margin: 0 0 5px;
    }
    .role {
        color: var(--gold-hover);
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 10px;
        text-transform: uppercase;
    }
    .desc {
        font-size: 0.9rem;
        color: #666;
        line-height: 1.5;
    }
</style>

<div class="creator-section">
    <h1 class="page-title">
        <?php echo ($lang == 'en') ? 'Our Team & Creators' : 'คณะผู้จัดทำ'; ?>
    </h1>

    <div class="team-grid">
        
        <div class="team-card">
            <img src="images/tan.jpg" alt="Member 1" class="profile-img">
            <div class="card-info">
                <h3 class="name"><?php echo ($lang == 'en') ? 'Mr. Thepparit Silalai' : 'นาย เทพฤทธิ์ ศิลาใหล'; ?></h3>
                <div class="role"><?php echo ($lang == 'en') ? 'Content Creator and system architecture ' : 'วางระบบเว๊ปไซต์และรวบรวมข้อมูล'; ?></div>
        
            </div>
        </div>

        <div class="team-card">
            <img src="images/mai.jpg" alt="Member 2" class="profile-img">
            <div class="card-info">
                <h3 class="name"><?php echo ($lang == 'en') ? 'Mr. Tanabadee Khothiran' : 'นาย ธนบดี คชหิรีญ'; ?></h3>
                <div class="role"><?php echo ($lang == 'en') ? 'Programmer' : 'โปรแกรมเมอร์'; ?></div>
                
            </div>
        </div>

        <div class="team-card">
            <img src="images/ta.jpg" alt="Member 3" class="profile-img">
            <div class="card-info">
                <h3 class="name"><?php echo ($lang == 'en') ? 'Mr. jittapad siwalee ' : 'นาย จิตรพัฒน์ สีวลี '; ?></h3>
                <div class="role"><?php echo ($lang == 'en') ? 'Programmer' : 'โปรแกรมเมอร์'; ?></div>
                 
            </div>
        </div>
        <div class="team-card">
            <img src="images/golf.jpg" alt="Member 3" class="profile-img">
            <div class="card-info">
                <h3 class="name"><?php echo ($lang == 'en') ? 'Mr. sahapan janthapoon' : 'นาย สหพันธ์ จันทาพูน'; ?></h3>
                <div class="role"><?php echo ($lang == 'en') ? 'Programmer' : 'โปรแกรมเมอร์'; ?></div>
               
            </div>
        </div>
        <div class="team-card">
            <img src="images/rada.jpg" alt="Member 3" class="profile-img">
            <div class="card-info">
                <h3 class="name"><?php echo ($lang == 'en') ? 'Ms. rada nojajai' : 'นางสาว รดา โนจาใจ'; ?></h3>
                <div class="role"><?php echo ($lang == 'en') ? 'Graphic Design' : 'กราฟิกดีไซน์'; ?></div>
                
            </div>
        </div>
        <div class="team-card">
            <img src="images/ja.jpg" alt="Member 3" class="profile-img">
            <div class="card-info">
                <h3 class="name"><?php echo ($lang == 'en') ? 'Ms. sunantha sukjan' : 'นาง สุนันทา สุขจันทร์'; ?></h3>
                <div class="role"><?php echo ($lang == 'en') ? 'Graphic Design' : 'กราฟิกดีไซน์'; ?></div>
                
            </div>
        </div>
        <div class="team-card">
            <img src="images/name.jpg" alt="Member 3" class="profile-img">
            <div class="card-info">
                <h3 class="name"><?php echo ($lang == 'en') ? 'Ms.Nalinnipa Sawas' : 'นางสาว นลินนิภา ศรีสวัสดิ์'; ?></h3>
                <div class="role"><?php echo ($lang == 'en') ? 'Graphic Design' : 'กราฟิกดีไซน์'; ?></div>
                 
            </div>
        </div>
        <div class="team-card">
            <img src="images/noi.jpg" alt="Member 3" class="profile-img">
            <div class="card-info">
                <h3 class="name"><?php echo ($lang == 'en') ? 'Ms. Sujitra Prayoonsawat' : 'นางสาว สุจิตรา ประยูรสวัสด'; ?></h3>
                <div class="role"><?php echo ($lang == 'en') ? 'Graphic Design' : 'กราฟิกดีไซน์'; ?></div>
                 
            </div>
        </div>

    </div>
</div>

</body>
</html>

<div style="height: 50px;"></div> <?php include('footer.php'); ?>