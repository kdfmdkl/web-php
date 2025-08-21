<?php include_once('Controller/Controller_category.php');?>
<?php include_once('Controller/Controller_post.php'); ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>SimpleMagazine 01</title>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link rel="stylesheet" media="screen,projection" type="text/css" href="css/main.css" />
<link rel="stylesheet" media="screen,projection" type="text/css" href="css/skin.css" />
<script type="text/javascript" src="javascript/cufon-yui.js"></script>
<script type="text/javascript" src="javascript/font.font.js"></script>
<script type="text/javascript">
Cufon.replace('h1, h2, h3, h4, h5, h6', {
    hover: true
});
</script>
</head>
<body>
<!-- START PAGE SOURCE -->
 
<div class="main">
  <div id="header" class="box">
    <h1 id="logo">Nguyen<span>Van</span>Khan</h1>
    <ul id="nav">
      <li class="current"><a href="index.php">Trang chủ</a></li>
      <?php
      if ($select) {
          while ($row = mysqli_fetch_assoc($select)) {
              echo '<li><a href="index.php?id=' . $row['ID_category'] . '">' . htmlspecialchars($row['Name']) . '</a></li>';

          }
      } else {
          echo '<li>Không có chuyên mục</li>';
      }
      ?>

    </ul>

  </div>
  <div id="section" class="box">
    <div id="content">
      <ul class="articles box">
  <?php
        if (isset($_GET['id'])) {
            // Khi có chuyên mục -> Hiển thị bài viết theo chuyên mục
            if ($posts && $posts->num_rows > 0) {
                while ($row = $posts->fetch_assoc()) {
                    echo '<li>';
                    echo '<h2><a href="#">' . htmlspecialchars($row["Title"]) . '</a></h2>';
                    echo '<div class="article-info box">';
                    echo '<p class="f-left">Tác giả: ' . htmlspecialchars($row["Author"]) . ' | Ngày đăng: ' . $row["Created_at"] . '</p>';
                    echo '</div>';
                    if (!empty($row["Image"])) {
                      echo '<p><img src="../ThuNghiem/Controller/img/' . htmlspecialchars($row["Image"]) . '" alt="Ảnh bài viết" style="width: 100%;height: auto;display: block;margin-bottom: 15px;border-radius: 8px;"></p>';
                    } else {
                    echo '<p><em>Không có ảnh</em></p>';
                    }
                    echo '<p>' . nl2br(htmlspecialchars($row["Summary"])) . '</p>';
                    echo '<p>' . nl2br(htmlspecialchars($row["Content"])) . '</p>';
                    echo '</li>';
                }
            } else {
                echo '<li>Không có bài viết nào trong chuyên mục này.</li>';
            }
        } else {
        
      ?>
        <li>
          <h2><a href="#">Template License</a></h2>
          <div class="article-info box">
            <p class="f-right"><a href="#" class="comment">Comments (15)</a></p>
            <p class="f-left">October 27, 2011 | Posted by <a href="#">John Doe</a> | Filed under <a href="#">templates</a>, <a href="#">webdesign</a>, <a href="#">internet</a></p>
          </div>
          <p>This is a free web template by TemplatesDock. This work is distributed under the Creative Commons Attribution 3.0 License, which means that you are free to adapt, copy, distribute and transmit the work. You must attribute the work in the manner specified by the author or licensor (don´t remove our backlink from footer).</p>
          <p><img src="tmp/article-01.jpg" alt="" class="f-left" />Suspendisse posuere, metus eget pharetra adipiscing, arcu velit lobortis augue, quis pharetra mauris ante a velit. Duis feugiat, odio a mattis gravida, velit est euismod urna, vitae gravida elit turpis sit amet elit. Phasellus ac hendrerit tortor. Aliquam erat volutpat. Donec laoreet viverra sapien et luctus. Cras fringilla commodo nulla sit amet congue. Donec aliquam gravida elit, in fringilla urna adipiscing in. Sed vel risus id urna luctus eleifend. Morbi ut fringilla magna. Curabitur lobortis molestie tellus ac ultricies. Maecenas tempus rutrum mauris in auctor. Ut interdum diam a justo malesuada dignissim. Morbi blandit odio sed magna rhoncus tincidunt. Etiam diam neque, ornare in molestie posuere, vulputate a nisl. Donec dictum, erat vel varius ullamcorper, lorem ipsum vulputate eros, sit amet lacinia orci arcu ac mi. Cras pellentesque, lacus vel laoreet tristique, justo magna convallis ante, at pellentesque ligula sapien sit amet elit. Nulla ut nunc libero.</p>
          <p class="more"><a href="#">Read more &raquo;</a></p>
        </li>
        <li>
          <h2><a href="#">Template License</a></h2>
          <div class="article-info box">
            <p class="f-right"><a href="#" class="comment">Comments (15)</a></p>
            <p class="f-left">October 27, 2011 | Posted by <a href="#">John Doe</a> | Filed under <a href="#">templates</a>, <a href="#">webdesign</a>, <a href="#">internet</a></p>
          </div>
          <p>This is a free web template by TemplatesDock. This work is distributed under the Creative Commons Attribution 3.0 License, which means that you are free to adapt, copy, distribute and transmit the work. You must attribute the work in the manner specified by the author or licensor (don´t remove our backlink from footer).</p>
          <p><img src="tmp/article-02.jpg" alt="" class="f-right" />Suspendisse posuere, metus eget pharetra adipiscing, arcu velit lobortis augue, quis pharetra mauris ante a velit. Duis feugiat, odio a mattis gravida, velit est euismod urna, vitae gravida elit turpis sit amet elit. Phasellus ac hendrerit tortor. Aliquam erat volutpat. Donec laoreet viverra sapien et luctus. Cras fringilla commodo nulla sit amet congue. Donec aliquam gravida elit, in fringilla urna adipiscing in. Sed vel risus id urna luctus eleifend. Morbi ut fringilla magna. Curabitur lobortis molestie tellus ac ultricies. Maecenas tempus rutrum mauris in auctor. Ut interdum diam a justo malesuada dignissim. Morbi blandit odio sed magna rhoncus tincidunt. Etiam diam neque, ornare in molestie posuere, vulputate a nisl. Donec dictum, erat vel varius ullamcorper, lorem ipsum vulputate eros, sit amet lacinia orci arcu ac mi. Cras pellentesque, lacus vel laoreet tristique, justo magna convallis ante, at pellentesque ligula sapien sit amet elit. Nulla ut nunc libero.</p>
          <p class="more"><a href="#">Read more &raquo;</a></p>
        </li>
        <li>
          <h2><a href="#">Template License</a></h2>
          <div class="article-info box">
            <p class="f-right"><a href="#" class="comment">Comments (15)</a></p>
            <p class="f-left">October 27, 2011 | Posted by <a href="#">John Doe</a> | Filed under <a href="#">templates</a>, <a href="#">webdesign</a>, <a href="#">internet</a></p>
          </div>
          <p>This is a free web template by TemplatesDock. This work is distributed under the Creative Commons Attribution 3.0 License, which means that you are free to adapt, copy, distribute and transmit the work. You must attribute the work in the manner specified by the author or licensor (don´t remove our backlink from footer).</p>
          <p><img src="tmp/article-03.jpg" alt="" class="f-left" />Suspendisse posuere, metus eget pharetra adipiscing, arcu velit lobortis augue, quis pharetra mauris ante a velit. Duis feugiat, odio a mattis gravida, velit est euismod urna, vitae gravida elit turpis sit amet elit. Phasellus ac hendrerit tortor. Aliquam erat volutpat. Donec laoreet viverra sapien et luctus. Cras fringilla commodo nulla sit amet congue. Donec aliquam gravida elit, in fringilla urna adipiscing in. Sed vel risus id urna luctus eleifend. Morbi ut fringilla magna. Curabitur lobortis molestie tellus ac ultricies. Maecenas tempus rutrum mauris in auctor. Ut interdum diam a justo malesuada dignissim. Morbi blandit odio sed magna rhoncus tincidunt. Etiam diam neque, ornare in molestie posuere, vulputate a nisl. Donec dictum, erat vel varius ullamcorper, lorem ipsum vulputate eros, sit amet lacinia orci arcu ac mi. Cras pellentesque, lacus vel laoreet tristique, justo magna convallis ante, at pellentesque ligula sapien sit amet elit. Nulla ut nunc libero.</p>
          <p class="more"><a href="#">Read more &raquo;</a></p>
        </li>
      </ul>
        <?php
        }
        ?>
      <div class="pagination box">
        <p class="f-right"> <a href="#" class="current">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">5</a> <a href="#">6</a> <a href="#">7</a> <a href="#">Next &raquo;</a> </p>
        <p class="f-left">Page 1 of 13</p>
      </div>
    </div>
    <div id="aside">
      <form action="#" method="get" id="search">
        <p>
          <input type="text" size="20" class="input-text" value="Search our website" onfocus="if(this.value=='Search our website') this.value=''" />
          <input type="submit" value="Search" class="input-submit" />
        </p>
      </form>
      <h3>Sidebar Menu</h3>
      <ul class="menu">
        <li><a href="#">Discussion</a></li>
        <li><a href="#">Authors</a></li>
        <li><a href="#">Blogs</a></li>
        <li><a href="#">Contact</a></li>
      </ul>
      <h3>About</h3>
      <p class="box"> <img src="tmp/about-01.jpg" alt="" class="f-left" /> My name is Jessie Doe. I´m 26 years old and I´m living in the New York City.<br />
        <a href="#">More about me</a> </p>
      <h3 class="nomb">Sponsors</h3>
      <ul class="sponsors">
        <li><a href="#">Lorem ipsum dolor</a><br />
          Donec libero. Suspendisse bibendum</li>
        <li><a href="#">Dui pede condimentum</a><br />
          Phasellus suscipit, leo a pharetra</li>
        <li><a href="#">Condimentum lorem</a><br />
          Tellus eleifend magna eget</li>
        <li><a href="#">Donec mattis</a><br />
          purus nec placerat bibendum</li>
      </ul>
    </div>
  </div>
</div>
<div id="footer">
  <div class="main box">
    <p class="f-right t-right">Design by <a href="http://www.templatesdock.com/">TemplatesDock</a></p>
    <p class="f-left">Copyright &copy;&nbsp;2010 <a href="#">SimpleMagazine</a></p>
  </div>
</div>
<script type="text/javascript">Cufon.now();</script>
<!-- END PAGE SOURCE -->
</body>
</html>
