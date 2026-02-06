<?php
// Public rooms page

$roomTypes = [
    "single" => [
        "name" => "Single Room",
        "price" => 12000,
        "tag" => "Best for privacy",
        "short" => "Ideal for students who want a quiet, personal space.",
        "highlights" => ["1 Person", "High Privacy", "Study-friendly"]
    ],
    "double" => [
        "name" => "Double Room",
        "price" => 9000,
        "tag" => "Balanced choice",
        "short" => "Comfortable shared room for two students.",
        "highlights" => ["2 Persons", "Good Value", "Comfortable"]
    ],
    "dorm" => [
        "name" => "Dorm Room",
        "price" => 6500,
        "tag" => "Most affordable",
        "short" => "Budget-friendly shared room with a social environment.",
        "highlights" => ["4–6 Persons", "Low Cost", "Social"]
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Rooms | Wow Residency</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:system-ui,Arial; background:#f6f7fb; margin:0; color:#0f172a;}
        .wrap{max-width:1100px; margin:32px auto; padding:0 16px;}
        .top{display:flex; justify-content:space-between; align-items:flex-end; gap:12px; flex-wrap:wrap;}
        h1{margin:0; font-size:28px; font-weight:900; color:#0f172a;}
        .sub{margin-top:6px; color:#64748b; font-weight:600;}
        .grid {
    margin-top:16px; 
    display:grid; 
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); 
    gap:16px;
    align-items: stretch; /* ensures all cards same height */
}

.card {
    background:#fff; 
    border:1px solid #eaeef7; 
    border-radius:18px; 
    padding:18px;
    box-shadow:0 10px 22px rgba(0,0,0,.06); 
    transition:.2s; 
    position:relative;

    display: flex;            /* stack content vertically */
    flex-direction: column;   /* vertical layout */
    justify-content: space-between; /* push button to bottom */
    height: 100%;             /* ensure card fills grid row */
}
.btn {
    display: block;                 
    margin: 14px auto 0;           
    padding: 12px 24px;             
    background: #2563eb;
    color: #fff;
    border-radius: 14px;
    text-align: center;
    text-decoration: none;
    font-weight: 900;
    width: fit-content;             /* button only as wide as content */
}


        /* .card:hover{transform:translateY(-2px); box-shadow:0 16px 30px rgba(0,0,0,.08);} */
        .pill{position:absolute; top:14px; right:14px; background:#eef2ff; color:#2563eb;
              font-weight:800; font-size:12px; padding:7px 10px; border-radius:999px;}
        .name{font-size:18px; font-weight:900; color:#0f172a; margin:0 0 6px;}
        .price{font-size:22px; font-weight:950; margin:10px 0 2px; color:#0f172a;}
        .price small{font-size:12px; color:#64748b; font-weight:800;}
        .desc{color:#334155; margin:10px 0 0; line-height:1.6; font-weight:600;}
        .list{margin:12px 0 0; padding:0; list-style:none; display:flex; gap:8px; flex-wrap:wrap;}
        .chip{background:#f1f5f9; border:1px solid #e2e8f0; color:#0f172a; font-weight:800;
              font-size:12px; padding:7px 10px; border-radius:999px;}
        /* .btn{display:inline-block; margin-top:14px; width:100%; text-align:center;
             padding:12px 14px; background:#2563eb; color:#fff; border-radius:14px;
             text-decoration:none; font-weight:900;} */
        /* Optional: Responsive tweaks */
        @media(max-width:600px){
            .top{flex-direction:column; align-items:flex-start;}
        }
    </style>
</head>
<body>
<div class="wrap">

    <div class="top">
        <div>
            <h1>Our Rooms</h1>
            <div class="sub">Explore the room types we offer. Prices are monthly and include basic facilities.</div>
        </div>
        <a class="btn" href="index.php">← Back to Home</a>
    </div>

    <div class="grid">
        <?php foreach($roomTypes as $key => $rt) { ?>
            <div class="card">
                <div class="pill"><?= htmlspecialchars($rt['tag']) ?></div>
                <p class="name"><?= htmlspecialchars($rt['name']) ?></p>
                <p class="price">NPR <?= number_format((int)$rt['price']) ?> <small>/ month</small></p>
                <p class="desc"><?= htmlspecialchars($rt['short']) ?></p>

                <ul class="list">
                    <?php foreach($rt['highlights'] as $h) { ?>
                        <li class="chip"><?= htmlspecialchars($h) ?></li>
                    <?php } ?>
                </ul>

                <!-- Public page: optional, can remove room_details link -->
                <a class="btn" href="room_details.php?type=<?= urlencode($key) ?>">View Details</a>
            </div>
        <?php } ?>
    </div>

</div>
</body>
</html>
