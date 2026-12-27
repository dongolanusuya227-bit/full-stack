<header class="site-header">
  <h1>Anusuyas Learning platform</h1>
  <p>Free study resources for every student</p>
</header>

<nav class="main-nav">
  <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="index.php#courses">Courses</a></li>
    @if ($username)
      <li><a href="add.php">+ Add Course</a></li>
      <li><span>Hi, {{ $username }}</span></li>
      <li><a href="logout.php">Logout</a></li>
    @else
      <li><a href="login.php">Login</a></li>
      <li><a href="register.php">Register</a></li>
    @endif
  </ul>
</nav>
