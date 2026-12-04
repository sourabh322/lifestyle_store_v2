<?php require("includes/common.php"); ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact | Lifestyle Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script>(function(){ const t=localStorage.getItem('ls-theme'); if(t==='dark') document.documentElement.setAttribute('data-theme','dark'); })();</script>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container-xl">
        <h1>📞 Get in Touch</h1>
        <p>We're here to help. Reach out with any questions about products, orders, or delivery.</p>
    </div>
</div>

<div class="container-xl" style="padding-bottom:80px;">
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:48px; padding-top:16px;" class="contact-grid">

        <!-- Info Column -->
        <div class="animate-up">
            <h2 style="font-size:1.5rem; margin-bottom:24px;">Company Information</h2>
            <?php
            $info = [
                ['📍', 'Address',  'Bengaluru, India — 560011'],
                ['📞', 'Phone',    '+91 9302385479'],
                ['✉️', 'Email',    'support@lifestylestore.com'],
                ['⏰', 'Hours',    'Mon–Sat: 9:00 AM – 6:00 PM'],
            ];
            foreach ($info as $i):
            ?>
            <div style="display:flex; gap:16px; margin-bottom:20px; align-items:flex-start;">
                <div style="width:44px; height:44px; background:var(--primary-light); color:var(--primary); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0;"><?= $i[0] ?></div>
                <div>
                    <div style="font-weight:700; font-size:.85rem; margin-bottom:2px; color:var(--text-secondary); text-transform:uppercase; letter-spacing:.8px;"><?= $i[1] ?></div>
                    <div style="font-size:.95rem;"><?= $i[2] ?></div>
                </div>
            </div>
            <?php endforeach; ?>

            <div style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); padding:24px; margin-top:32px; box-shadow:var(--shadow-sm);">
                <div style="font-weight:700; margin-bottom:8px;">💬 Quick Response</div>
                <p style="color:var(--text-secondary); font-size:.88rem; line-height:1.7; margin:0;">
                    Fill out the form and our team will get back to you within 24 hours. For urgent queries, call us directly — we're available Mon–Sat, 9am to 6pm.
                </p>
            </div>
        </div>

        <!-- Contact Form -->
        <div style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); padding:36px; box-shadow:var(--shadow-sm);" class="animate-up animate-up-d1">
            <h3 style="font-size:1.2rem; margin-bottom:24px;">Send a Message</h3>
            <div id="contact-success" style="display:none;" class="alert-custom alert-success">
                ✅ Message sent! We'll be in touch within 24 hours.
            </div>
            <form id="contactForm">
                <div class="form-group-custom">
                    <label>Your Name</label>
                    <input type="text" class="form-control-custom" placeholder="Full name" required
                           pattern="^[A-Za-z\s]{1,}[\.]{0,1}[A-Za-z\s]{0,}$">
                </div>
                <div class="form-group-custom">
                    <label>Email Address</label>
                    <input type="email" class="form-control-custom" placeholder="you@example.com" required>
                </div>
                <div class="form-group-custom">
                    <label>Subject</label>
                    <input type="text" class="form-control-custom" placeholder="e.g. Order inquiry, Product question">
                </div>
                <div class="form-group-custom">
                    <label>Message</label>
                    <textarea class="form-control-custom" rows="5" placeholder="How can we help you?" required
                              style="resize:vertical;"></textarea>
                </div>
                <button type="submit" class="btn-auth" style="margin-top:4px;">Send Message →</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('contactForm').addEventListener('submit', function(e){
    e.preventDefault();
    document.getElementById('contact-success').style.display = 'flex';
    this.reset();
    showToast('Message Sent!', "We'll reply within 24 hours.", 'success');
    window.scrollTo({top:0, behavior:'smooth'});
});
</script>
<style>
@media(max-width:768px){ .contact-grid{grid-template-columns:1fr !important;} }
</style>
</body>
</html>
