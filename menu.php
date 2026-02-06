<?php
include("db/config.php"); // Adjust path if needed

// Fetch weekly menu in correct day order
$menus = mysqli_query($conn, "
    SELECT * FROM menu
    ORDER BY FIELD(day,'Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday')
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hostel Weekly Menu | Wow Residency</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        /* Body + General */
        body {font-family: system-ui, Arial; background: #f6f7fb; margin: 0; color: #0f172a;}
        .wrap {max-width: 1100px; margin: 30px auto; padding: 0 16px;}

        /* Header */
        .top {display: flex; justify-content: space-between; align-items: flex-end; gap: 12px; flex-wrap: wrap;}
        h1 {margin: 0; font-size: 28px; font-weight: 950; color: #0f172a;}
        .sub {margin-top: 6px; color: #64748b; font-weight: 650; font-size: 14px;}

        /* Grid layout for days */
        .grid {margin-top: 16px; display: grid; grid-template-columns: repeat(auto-fit, minmax(260px,1fr)); gap: 16px;}

        /* Card style */
        .card {background: #ffffff; border: 1px solid #eaeef7; border-radius: 18px; padding: 16px;
               box-shadow: 0 10px 22px rgba(0,0,0,.06);}
        .day {font-size: 16px; font-weight: 950; color: #0f172a; margin-bottom: 10px;}

        /* Meal block */
        .meal {background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 12px; margin-top: 10px;}
        .meal h3 {margin: 0; font-size: 14px; font-weight: 950; color: #2563eb; letter-spacing: .2px;} /* Blue headings */
        .meal p {margin: 6px 0 0; font-size: 14px; font-weight: 650; color: #0f172a; line-height: 1.5;}

        .note {margin-top: 14px; font-size: 12px; color: #64748b; font-weight: 650;}
        .back {display: inline-block; text-decoration: none; font-weight: 900; color: #2563eb;}

        /* Responsive tweak */
        @media (max-width: 600px) {
            .top {flex-direction: column; align-items: flex-start;}
        }
    </style>
</head>
<body>
<div class="wrap">

    <div class="top">
        <div>
            <h1>Hostel Weekly Menu</h1>
            <div class="sub">Breakfast, Lunch, and Dinner schedule for each day.</div>
        </div>
        <!-- Optional back button to landing page -->
        <a class="back" href="index.php">← Back to Home</a>
    </div>

    <div class="grid">
        <?php if (mysqli_num_rows($menus) == 0) { ?>
            <div class="card">
                <div class="day">Menu not available</div>
                <p class="sub">Admin has not added the weekly menu yet.</p>
            </div>
        <?php } ?>

        <?php while($row = mysqli_fetch_assoc($menus)) { ?>
            <div class="card">
                <div class="day"><?= htmlspecialchars($row['day']) ?></div>

                <div class="meal">
                    <h3>Breakfast</h3>
                    <p><?= nl2br(htmlspecialchars($row['breakfast'])) ?></p>
                </div>

                <div class="meal">
                    <h3>Lunch</h3>
                    <p><?= nl2br(htmlspecialchars($row['lunch'])) ?></p>
                </div>

                <div class="meal">
                    <h3>Dinner</h3>
                    <p><?= nl2br(htmlspecialchars($row['dinner'])) ?></p>
                </div>

                <div class="note">Note: Menu may change based on availability.</div>
            </div>
        <?php } ?>
    </div>

</div>
</body>
</html>
