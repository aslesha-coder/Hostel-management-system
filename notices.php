<?php
// testimonials.php - Testimonials section for landing page

$testimonials = [
    [
        "name" => "Anita Sharma",
        "review" => "Staying at Wow Residency has been amazing! The rooms are clean, and the staff is always helpful."
    ],
    [
        "name" => "Ramesh Thapa",
        "review" => "I love the community here. The study-friendly environment helped me focus and do well in my exams."
    ],
    [
        "name" => "Sita Gurung",
        "review" => "Affordable, comfortable, and safe. Highly recommend Wow Residency to new students."
    ],
    [
        "name" => "Prakash KC",
        "review" => "The facilities are great and everything is well-maintained. I feel at home here."
    ],
    [
        "name" => "Maya Rai",
        "review" => "The environment is perfect for studying and making new friends. I’m very happy with my stay."
    ],
    [
        "name" => "Sanjay Adhikari",
        "review" => "Friendly staff and excellent support. Living here is convenient and stress-free."
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Testimonials | Wow Residency</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:system-ui,Arial,sans-serif; background:#f6f7fb; margin:0; color:#0f172a;}
        .wrap{max-width:1100px; margin:32px auto; padding:0 16px;}
        .top {display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; margin-bottom:16px;}
        h2{font-size:28px; font-weight:900; margin:0; color:#0f172a;}
        .sub{color:#64748b; font-weight:600; margin-bottom:24px;}
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #2563eb;
            color: #fff;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 900;
            transition: background .2s;
        }
        .btn:hover {background: #1d4ed8;}
        .grid {display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:24px;}
        .card {
            background:#fff; 
            border:1px solid #eaeef7; 
            border-radius:18px; 
            padding:28px 20px 36px 20px; 
            box-shadow:0 10px 22px rgba(0,0,0,.06); 
            transition:.2s; 
            text-align:center;
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            min-height:180px; 
        }
        .card:hover {transform:translateY(-3px); box-shadow:0 14px 28px rgba(0,0,0,.08);}
        .name {font-size:16px; font-weight:900; margin:12px 0 0; color:#2563eb;}
        .review {font-size:15px; color:#334155; line-height:1.7; font-style: italic;}
        @media(max-width:600px){.wrap{padding:0 12px;}}
    </style>
</head>
<body>
<div class="wrap">

    <div class="top">
        <h2>What Our Students Say</h2>
        <a class="btn" href="index.php">← Back to Home</a>
    </div>
    
    <div class="sub">Hear from our residents about their experience at Wow Residency.</div>

    <div class="grid">
        <?php foreach($testimonials as $t): ?>
            <div class="card">
                <p class="review">"<?= htmlspecialchars($t['review']) ?>"</p>
                <p class="name">- <?= htmlspecialchars($t['name']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>




