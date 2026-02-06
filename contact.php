<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us | Wow Residency</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
/* ===== LANDING PAGE THEME ===== */
body {
    margin: 0;
    font-family: system-ui, Arial, sans-serif;
    background: #f6f7fb;
    color: #0f172a;
}

/* Wrapper */
.container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 40px 16px 24px;
}

/* Header */
.contact-hero {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 36px;
}

.contact-hero h1 {
    margin: 0;
    font-size: 32px;
    font-weight: 900;
}

.contact-hero p {
    margin-top: 8px;
    color: #64748b;
    font-weight: 600;
    max-width: 600px;
}

.back-btn {
    background: #2563eb;
    color: #fff;
    padding: 14px 26px;
    border-radius: 16px;
    font-weight: 900;
    text-decoration: none;
}

.back-btn:hover {
    background: #1d4ed8;
}

/* Cards */
.contact-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.card {
    background: #ffffff;
    border: 1px solid #eaeef7;
    border-radius: 20px;
    padding: 26px;
    box-shadow: 0 10px 22px rgba(0,0,0,.06);
}

.card h3 {
    margin-top: 0;
    font-size: 18px;
    font-weight: 900;
}

.card p {
    margin: 8px 0 0;
    font-weight: 600;
    color: #334155;
}

/* Location */
.location {
    background: #ffffff;
    border-radius: 22px;
    border: 1px solid #eaeef7;
    padding: 26px;
    box-shadow: 0 12px 28px rgba(0,0,0,.08);
}

.location h2 {
    margin-top: 0;
    font-size: 24px;
    font-weight: 900;
    margin-bottom: 16px;
}

.location iframe {
    width: 100%;
    height: 420px;
    border: 0;
    border-radius: 16px;
}

/* Responsive */
@media(max-width:768px) {
    .contact-hero h1 {
        font-size: 26px;
    }

    .location iframe {
        height: 300px;
    }
}
</style>
</head>

<body>

<div class="container">

    <!-- Header -->
    <div class="contact-hero">
        <div>
            <h1>Contact Wow Residency</h1>
            <p>Questions about rooms, admission, or availability? Reach out to us anytime.</p>
        </div>
        <a href="index.php" class="back-btn">← Back to Home</a>
    </div>

    <!-- Contact Cards -->
    <div class="contact-cards">
        <div class="card">
            <h3>📍 Address</h3>
            <p>Koteswor, Baneshwor, Thapatali, Sadobato</p>
        </div>

        <div class="card">
            <h3>📞 Phone</h3>
            <p>+977 9844567168</p>
        </div>

        <div class="card">
            <h3>📧 Email</h3>
            <p>info@wowresidency.com</p>
        </div>

        <div class="card">
            <h3>🕒 Office Hours</h3>
            <p>9:00 AM – 6:00 PM</p>
        </div>
    </div>

    <!-- Location -->
    <div class="location">
        <h2>Our Location</h2>
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3533.2275914574116!2d85.34395307492204!3d27.67935982672635!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb190053935d6d%3A0xafdde2f3fcda2883!2sWow%20Residency-%20Koteswor%20Branch!5e0!3m2!1sen!2snp!4v1767199676543!5m2!1sen!2snp"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>

</div>

</body>
</html>






