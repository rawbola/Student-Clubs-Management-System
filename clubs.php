<?php
include "includes/session.php";
include "includes/db.php";
$query = "SELECT * FROM clubs ORDER BY club_id DESC";
$result = mysqli_query($connection, $query);
include "includes/header.php";
?>
<h1 class="title">Explore The Clubs</h1>
<p class="description">Explore the clubs to find what suits your interests.</p>
<?php if (!$result) { ?>
    <div class="massage">Unable To Load. Please Try Again Later</div>
<?php } elseif (mysqli_num_rows($result) > 0) { ?>
    <div class="grid">
        <?php while ($club = mysqli_fetch_assoc($result)) { ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($club['club_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
            <p><?php
            $description = $club['description'];
            if (strlen($description) > 100) {
                $description = substr($description, 0, 100) . "...";
            }
            echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8');
            ?></p>
            <p class="activities"><strong>Activities:</strong>
            <?php echo htmlspecialchars($club['activities'], ENT_QUOTES, 'UTF-8'); ?></p>
            <a href="details.php?id=<?php echo (int)$club['club_id']; ?>" class="btn">Details</a>
        </div>
        <?php } ?>
    </div>
<?php } else { ?>
    <div class="massage">No Clubs Are Available At This Time</div>
<?php } ?>
<?php include "includes/footer.php"; ?>
