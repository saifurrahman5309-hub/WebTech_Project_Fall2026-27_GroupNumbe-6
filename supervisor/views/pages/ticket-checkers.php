<?php require __DIR__."/../../controller/session.php"; require_login(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="csrf-token" content="<?= h($_SESSION['csrf']) ?>">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ticket-Checker Assignment | Supervisor</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/ticket-checkers.css">
</head>
<body>
  <div id="app">
    <aside id="sidebar" class="sidebar"></aside>
    <div class="page-area">
      <header id="topbar" class="topbar"></header>
      <main class="main-content">
        <div class="page-heading">
          <div>
            <p class="eyebrow">SUPERVISOR PANEL</p>
            <h1>Ticket-Checker Assignment</h1>
            <p class="muted">Manage and monitor daily bus operations.</p>
          </div>
        </div>
        <section id="pageContent" class="content-card">
          <p>Loading ticket-checker assignment...</p>
        </section>
      </main>
    </div>
  </div>
  <script type="module" src="../js/ticketChecker.js"></script>
</body>
</html>
