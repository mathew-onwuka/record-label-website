<?php 
$page_title = "Moving Train Records  | Home";
require("includes/header.php");
require('includes/db.inc.php');
require('includes/functions.inc.php');
?>
<div class="container">
  <div class="wrapper"> 


    <div class="banner">
    
      <div class="overlay">

      <video autoplay muted loop="infinity" played="inline" style="object-fit: cover; height: 600px; width: 100%;"> 
        <source src="video/train.mp4" type="video/MP4">
      </video>

<!-- main banner-->
<h1 class="text-center" style="font-size: 40px; text-shadow: 6px 6px 4px #000;"><span style="color: #BB832C;">Moving Train</span> Records Limited.</h1>
<!-- main banner-->


<!-- service -->
  <div class="service row text-center  wowload fadeInDownBig">
  <div class="col-sm-3 col-xs-6">
  <i class="fa fa-music fa-4x" aria-hidden="true"></i><h3>Music</h3>
  <p>Latest music release<br>from our artiste.</p>
  </div>
  <div class="col-sm-3 col-xs-6">
  <i class="fa fa-video-camera fa-4x" aria-hidden="true"></i><h3>Videos</h3>
  <p>Timeless, well crafted<br>and inspiring music videos.</p>
  </div>
  <div class="col-sm-3 col-xs-6">
  <i class="fa fa-plane  fa-4x" aria-hidden="true"></i><h3>Events/Tour Update</h3>
  <p>Updates on events,<br>club tours, shows &amp; radio tours</p>
  </div>
  <div class="col-sm-3 col-xs-6">
  <i class="fa fa-camera-retro fa-4x"></i><h3>Comedy</h3>
  <p>Moving train comedy<br>with exclusive contents</p>
  </div>
  </div>
<!-- service -->
</div>
</div>

<!-- about -->
<div id="about"  class="about">
  <div class="row">
  <div class="col-sm-7 wowload fadeInLeft">
    <div id="carousel-about" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner" role="listbox">
      <div class="item active"><img src="images/crowd.jpg" class="img-responsive"></div>
      <div class="item"><img src="images/crowd2.jpg" class="img-responsive"></div>
      <div class="item"><img src="images/microphone.jpg" class="img-responsive"></div>
    </div>    
    <!-- Controls -->
    <a class="left carousel-control" href="#carousel-about" role="button" data-slide="prev"><i class="fa fa-3x fa-angle-left"></i></a>
    <a class="right carousel-control" href="#carousel-about" role="button" data-slide="next"><i class="fa fa-3x fa-angle-right"></i></a>
    </div>
  </div>
  <div class="col-sm-5 wowload fadeInRight">
  <div class="spacer"><h2 style="text-align: center;"><i class="fa fa-flask"></i> About Moving Train Records</h2>
<h2 style="text-align: center;"><strong>CEO</strong>
</h2>
    <div class="about-image">
        <img src="images/anu.jpg" style="text-align: center;">
    </div>
    <hr>
    <p>Moving Train Records Limited founded by Nwobodo Ekene (El capon) and registered under <span><a href="about.php">Read More</a></span></p>
    <div class="social">
      <a href="#"><i class="fa fa-facebook fa-2x"></i></a>
      <a href="#"><i class="fa fa-twitter fa-2x"></i></a>
      <a href="#"><i class="fa fa-instagram fa-2x"></i  ></a>
    </div>
  </div>
  </div>
  </div>  
</div>  
<!-- inserts -->
  <div class="profile-body ">
    <h3>Artiste Profile (Click on any to read full bio.)</h3>
    <!-- Artiste fetched from database -->
      <?php 
      $sql = "SELECT * FROM artiste";
      $result = mysqli_query($link, $sql);
       ?>

      <?php while ($rows = mysqli_fetch_array($result)) {
      $img_path = $rows['image_path'];
      $artiste_name = $rows['artiste_name'];
      $artiste_profession = $rows['artiste_profession'];
      $artiste_id = $rows['artiste_id'];
     ?>
    <!-- Transfer each page through the url -->
    <a href="view_artiste.php?artiste_id=<?php echo urldecode($artiste_id) . '&artiste_name=' . urldecode($artiste_name); ?>">

      <div class="artiste-profile col-sm-4">
        <img src="<?php echo $img_path; ?>">
        <center><span><?php echo $artiste_name; ?></span></center>
        <center><i><?php echo $artiste_profession; ?></i></center>
      </div>
    </a>
    <?php } ?>
    <!-- Insertion ends here -->

  </div>

  <div class="media-body col-sm-12">
    <h3>Music &amp; Videos</h3>
    <div class="media-content">
      <h5 class="sub-head">Music Section (for more music <a href="music.php">Click Here</a>)</h5>
      <!-- Artiste fetched from database -->
      <?php 
      $sql1 = "SELECT * FROM music ORDER BY music_date DESC LIMIT 6";
      $result1 = mysqli_query($link, $sql1);
       ?>

       <?php while ($rows = mysqli_fetch_array($result1)) {
      $music_id = $rows['music_id'];
      $music_title = $rows['music_title'];
      $artiste_name = $rows['artiste_name'];
     ?>

        <!-- Transfer each page through the url -->
    <a href="view_music.php?music_id=<?php echo urldecode($music_id) . '&music_title=' . urldecode($music_title); ?>">    
      <div class="music">
          <p class="heading">VIEW MUSIC <img src="images/play.png" width="30"></p>
          <p class="heading2">Title : <?php echo $music_title; ?></p>
          <p class="heading2">Artiste : <?php echo $artiste_name; ?></p>
      </div>
      </a>
    <?php } ?>
      <center><h4>Latest Released Songs...</h4></center>
    </div>


    <div class="media-content">
      <h5 class="sub-head">Video Section (for more videos <a href="video.php">Click Here</a>)</h5>
          <!-- Artiste fetched from database -->
      <?php 
      $sql2 = "SELECT * FROM video ORDER BY video_date DESC LIMIT 6";
      $result2 = mysqli_query($link, $sql2);
       ?>

       <?php while ($rows = mysqli_fetch_array($result2)) {
      $img_path = $rows['image_path'];
      $video_id = $rows['video_id'];
      $video_title = $rows['video_title'];
      $artiste_name = $rows['artiste_name'];
     ?>
       <!-- Transfer each page through the url -->
    <a href="view_video.php?video_id=<?php echo urldecode($video_id) . '&video_title=' . urldecode($video_title); ?>">    

      <div class="music">
          <p class="heading">WATCH VIDEO <img src="images/play.png" width="30"></p>
          <div class="image">
            <img src="<?php echo $img_path; ?>">
          </div>
          <span>Artiste : <?php echo $artiste_name; ?></span>
          <span>Title : <?php echo $video_title; ?></span>
      </div>
       </a>
    <?php } ?>
    </div>
  </div>
  <hr>
  <div class="news-body col-sm-12">
    <div class="overlay">
      <h3>Upcoming Events / News / Tours / Press Release</h3>
      <?php 
      $sql3 = "SELECT * FROM events ORDER BY event_date DESC LIMIT 4";
      $result3 = mysqli_query($link, $sql3);
       ?>

       <?php while ($rows = mysqli_fetch_array($result3)) {
      $img_path = $rows['image_path'];
      $event_id = $rows['event_id'];
      $event_title = $rows['event_title'];
      $event_body = substr($rows['event_body'], 0, 200);
      $event_body = nl2br($event_body);
     ?>
       <!-- Transfer each page through the url -->
    <a href="view_events.php?event_id=<?php echo urldecode($event_id) . '&event_title=' . urldecode($event_title); ?>">   
        <div class="widget">
          <center><img src="<?php echo $img_path; ?>"></center>
          <u><h5>Headline: <?php echo $event_title; ?></h5></u>
          <p><?php echo $event_body; ?></p>
        </div>
     </a>
    <?php } ?>     
        </div>
    </div> 
  </div>

<!-- Inserts end -->
<div id="contact"  class="contact">
  <div class="row">
  <div class="col-sm-7 wowload fadeInLeft">
    <img src="images/recording.jpg" class="img-responsive">
  </div>
  <div class="col-sm-5 wowload fadeInRight">
  <div class="spacer">  
    <h2>Contact Us:</h2>
    <div class="wowload fadeInRightBig"> 
      <form action="index.php" method="post">     
        <div class="form-group"><input type="text" placeholder="Name" name="name" class="form-control"></div>
        <div class="form-group"><input type="email" placeholder="Email" name="email" class="form-control"></div>
        <div class="form-group"><textarea rows="5" placeholder="Message" name="message" class="form-control"></textarea></div>
        <div class="form-group"><button class="btn btn-danger" name="submit"><i class="fa fa-paper-plane"></i> Send</button></div>
      </form>
      <p>
        You can also reach us via <strong><a href= "mailto:info@movingtrainrecords.com">EMAIL</a></strong> <br>
        <strong>Management:</strong> info@movingtrainrecords.com <br>
            <div class="social">  
                <a href="#"><i class="fa fa-facebook fa-2x"></i></a>
                <a href="#"><i class="fa fa-twitter fa-2x"></i></a>
                <a href="#"><i class="fa fa-instagram fa-2x"></i></a>
            </div>
      </p>
    </div>  
    </div>  
    </div>
  </div>
</div>
<?php require("includes/footer.php"); ?>






