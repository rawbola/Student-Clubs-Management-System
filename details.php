<?php
include "includes/session.php";
include "includes/db.php";
$club=null;
$error="";
if(!isset($_GET['id'])||!ctype_digit($_GET['id'])||(int)$_GET['id']<1){
 $error="Invalid Id";   
}else{
    $club_id=(int)$_GET['id'];
    $query="SELECT club_id, club_name, description, activities FROM clubs WHERE club_id=?";
    $stmt=mysqli_prepare($connection,$query);
    if($stmt){
       mysqli_stmt_bind_param($stmt,"i",$club_id);
       if(mysqli_stmt_execute($stmt)){
        $result=mysqli_stmt_get_result($stmt);
        if($result && mysqli_num_rows($result)>0){
            $club=mysqli_fetch_assoc($result);
        }else{
            $error="Not Found";
        }
       }else{
        $error="Unable To Load The Details";
       }
       mysqli_stmt_close($stmt);
    }else{
      $error="Unable To perpare The Query";  
    }
    }
    
include "includes/header.php";
?>
<?php if($error!==""):?>
    <div class="massage"><?php echo htmlspecialchars($error);?></div>
    <div style="text-align:center;"><a href="clubs.php" class="btn back-btn">Back To Clubs</a></div>
     <?php else:?>
        <div class="details">
            <h2><?php echo htmlspecialchars($club['club_name']);?></h2>
            <h3>Description</h3>
            <p><?php echo nl2br(htmlspecialchars($club['description']??''));?></p>
            <h3>Activities</h3>
            <p><?php echo nl2br(htmlspecialchars($club['activities']??''));?></p>
            <a href="clubs.php" class="btn back-btn">Back To Clubs</a>
            <?php if(isset($_SESSION['user_id'])&&($_SESSION['role']??'')=='student'):?>
            <a href="apply.php?club_id=<?php echo(int)$club['club_id'];?>" class="btn">Apply To Join</a>
            <?php elseif(!isset($_SESSION['user_id'])):?>
                <a href="login.php" class="btn back-btn">Login To Apply</a>
            <?php endif;?>
        </div>
        <?php endif;?>
        <?php include "includes/footer.php";?>