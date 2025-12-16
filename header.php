<?php
// Checks if the session has not been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = $pageTitle ?? "Group 3 Project";

// Handle Session Flash Message (One-Time Notification)
$flashMessage = null;
if (isset($_SESSION["Flash_message"])) {
    $flashMessage = $_SESSION["Flash_message"];
    unset($_SESSION["Flash_message"]);
}

// Check Login Status and User Info入
$isLoggedIn = isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true;
$username = isset($_SESSION["username"])
    ? htmlspecialchars($_SESSION["username"])
    : "";
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo $pageTitle; ?></title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />

  <!-- CSS -->
  <link rel="stylesheet" href="/css/style.css" />
</head>

<body>

  <?php if ($flashMessage): ?>
      <div class="container my-3">
          <div class="alert alert-<?php echo htmlspecialchars(
              $flashMessage["type"]
          ); ?> text-center" role="alert">
              <?php echo htmlspecialchars($flashMessage["message"]); ?>
          </div>
      </div>
  <?php endif; ?>

  <!-- Header (Top segment): main navigation list and brand area -->
  <header>
    <!-- Navigation list -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
      <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
          <img src="/img/BB-BOX.png" alt="BBBOX" class="nav-logo"/>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
          <span class="navbar-toggler-icon"></span>
          </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link fs-6 fs-lg-5" href="index.php">Home</a>
            </li>

            <li class="nav-item">
              <a class="nav-link fs-6 fs-lg-5" href="latestnews.php">Latest News</a>
            </li>

            <li class="nav-item">
              <a class="nav-link fs-6 fs-lg-5" href="musicitems1.php">Music</a>
            </li>

            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle fs-6 fs-lg-5" href="#" data-bs-toggle="dropdown">
                About
              </a>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item" href="about.php">About BBBOX</a>
                </li>
                <li><a class="dropdown-item" href="faq.php">FAQ</a></li>
                <li>
                  <a class="dropdown-item" href="coming-soon.php">Terms of Service</a>
                </li>
              </ul>
            </li>

            <li class="nav-item">
              <a class="nav-link fs-6 fs-lg-5" href="contactus.php">Contact Us</a>
            </li>
          </ul>

          <!-- Search function -->
          <div class="d-flex align-items-center gap-3">
            <form class="d-flex mb-0" role="search">
              <input class="form-control me-2" type="search" placeholder="Search" />
              <button class="btn btn-outline-success" type="submit">
                Search
              </button>
            </form>

            <?php if ($isLoggedIn): ?>
                <span class="text-dark fw-bold me-2 d-none d-lg-inline">
                    Welcome, <?php echo $username; ?>!
                </span>
                
                            <!-- Login button -->
                <a href="logout_handler.php">
                    <button type="button" class="btn btn-danger">
                        Logout
                    </button>
                </a>
            <?php else: ?>
                <a href="login.php">
                    <button type="button" class="btn btn-outline-primary">
                        Login
                    </button>
                </a>
                <a href="signup.php" class="btn btn-primary">
                    Sign up
                </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </nav>
  </header>