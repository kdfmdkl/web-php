<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Khan </title>
    
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: Arial, sans-serif;
}

body {
  display: flex;
  height: 100vh;
}

.container {
  display: flex;
  width: 100%;
}

.sidebar {
  width: 220px;
  background-color: #222;
  color: #fff;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.sidebar .profile {
  background-color: #3f7fbf;
  text-align: center;
  padding: 20px;
  width: 100%;
}

.sidebar .profile img {
  border-radius: 50%;
  width: 60px;
  height: 60px;
  margin-bottom: 10px;
}

.sidebar nav ul {
  list-style: none;
  width: 100%;
  padding: 0;
}

.sidebar nav li {
  padding: 15px 20px;
  border-bottom: 1px solid #333;
  cursor: pointer;
}

.sidebar nav li:hover {
  background-color: #444;
}

.sidebar nav i {
  margin-right: 10px;
}

.main-content {
  flex: 1;
  background-color: #f4f4f4;
  padding: 0 20px;
}

.top-bar {
  background-color: #00cc88;
  color: white;
  display: flex;
  justify-content: space-between;
  padding: 10px 20px;
  align-items: center;
}

.top-bar .actions .icon {
  display: inline-block;
  margin-left: 10px;
  position: relative;
}

.top-bar .actions .icon span {
  position: absolute;
  top: -10px;
  right: -10px;
  background-color: white;
  color: #333;
  border-radius: 50%;
  font-size: 10px;
  padding: 2px 6px;
}

.top-bar .actions .icon.danger i {
  color: red;
}

.dashboard h1 {
  margin: 20px 0 5px;
}

.dashboard p {
  margin-bottom: 20px;
  border-bottom: 1px dashed green;
  padding-bottom: 10px;
}

.cards {
  display: flex;
  gap: 20px;
  margin-bottom: 30px;
}

.card {
  flex: 1;
  padding: 20px;
  color: white;
  text-align: center;
  border-radius: 10px;
}

.card i {
  font-size: 30px;
  display: block;
  margin-bottom: 10px;
}

.orange {
  background-color: #e67e22;
}

.olive {
  background-color: #b1b134;
}

.pink {
  background-color: #ff3c8d;
}

.quote {
  background-color: #5dade2;
  padding: 20px;
  border-radius: 8px;
  color: white;
  text-align: center;
  margin-bottom: 20px;
}

.quote .author {
  margin-top: 10px;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 10px;
}

.quote .author img {
  border-radius: 50%;
}

/* Ẩn submenu mặc định */
.submenu {
  display: none;
  list-style: none;
  padding-left: 20px;
  margin: 0;
  background: #f5f5f5;
  border-radius: 4px;
}

/* Hiện submenu khi hover vào li cha */
.has-submenu:hover .submenu {
  display: block;
}

.has-submenu .submenu {
  display: none;
  list-style: none;
  padding-left: 24px;
  margin: 0;
  background: #f5f5f5;
  border-radius: 4px;
}

.has-submenu.open .submenu {
  display: block;
}

.submenu-toggle {
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.arrow {
  margin-left: 8px;
  transition: transform 0.2s;
}

.has-submenu.open .arrow {
  transform: rotate(180deg);
}

/* Tùy chọn: Đổi màu link submenu */
.submenu li a {
  color: #333;
  text-decoration: none;
  padding: 4px 0;
display: inline-block;
}

.submenu li a:hover {
  color: #00bfae;
}
a {
  color: #fff;
  text-decoration: none;
}
nav{
  margin-top: 20px;
}

  </style>
</head>
<body>
  <div class="container">
    <aside class="sidebar">
      <div class="profile">
        <img src="https://i.pravatar.cc/100" alt="User">
        <h3>Nguyễn Văn Khẩn</h3>
        <p>Last Login : 2 Weeks Ago</p>
      </div>
      <nav>
        <ul>
          <li><i class="fas fa-home"></i> Dashboard</li>
         <li><i class="fas fa-box"></i><a href="admin.php">Admin</a></li>
          <li><i class="fas fa-tags"></i><a href="#"></a>Student</li>
          <li><i class="fas fa-file"></i> Blank Page</li>
        </ul>
      </nav>
    </aside>

    <main class="main-content">
      <header class="top-bar">
        <div class="title">STUDENT KHAN</div>
        <div class="actions">
          <div class="icon"><i class="fas fa-envelope"></i> <span>30</span></div>
          <div class="icon"><i class="fas fa-bell"></i> <span>40</span></div>
          <div class="icon"><i class="fas fa-bars"></i></div>
          <div class="icon danger"><i class="fas fa-exclamation"></i></div>
        </div>
      </header>

      <section class="dashboard">
        <h1>DASHBOARD</h1>
        <p><em>This is dummy text, you can replace it with your original text.</em></p>

        <div class="cards">
          <div class="card orange">
            <i class="fas fa-bolt"></i>
            <p>ZERO ISSUES</p>
          </div>
          <div class="card olive">
            <i class="fas fa-plug"></i>
            <p>40 TASK IN CHECK</p>
          </div>
          <div class="card pink">
            <i class="fas fa-dollar-sign"></i>
            <p>200K PENDING</p>
          </div>
        </div>

        <div class="quote">
          <p><i class="fas fa-quote-left"></i> Lorem ipsum dolor sit amet, consectetur adipiscing elit. <i class="fas fa-quote-right"></i></p>
          <div class="author">
            <img src="https://i.pravatar.cc/50" alt="Author">
            <strong>Lorem Dolor</strong>
          </div>
        </div>
      </section>
    </main>
  </div>
</body>
</html>