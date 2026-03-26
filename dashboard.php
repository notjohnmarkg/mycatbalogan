<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$reports = $pdo->query("SELECT * FROM reports")->fetchAll();
$announcements = $pdo->query("SELECT * FROM announcements")->fetchAll();
?>

<!DOCTYPE html>
<html>

<head>
<title>Dashboard</title>
</head>

<body>

<h1>Welcome <?php echo $_SESSION['admin']; ?></h1>

<a href="logout.php">
    <button>Logout</button>
</a>

<h2>Reports</h2>

<table border="1">

<tr>
<th>ID</th>
<th>Name</th>
<th>Report</th>
<th>Status</th>
</tr>

<?php foreach($reports as $r): ?>

<tr>
<td><?php echo $r['id']; ?></td>
<td><?php echo $r['citizen_name']; ?></td>
<td><?php echo $r['report_text']; ?></td>
<td><?php echo $r['status']; ?></td>
</tr>

<?php endforeach; ?>

</table>

<h2>Post Announcement</h2>

<form method="post" action="add_announcement.php">

<input type="text" name="title" placeholder="Title" required><br>

<textarea name="message" placeholder="Message" required></textarea><br>

<button type="submit">Post</button>

</form>

<h2>Announcements</h2>

<ul>

<?php foreach($announcements as $a): ?>

<li>
<?php echo $a['title']; ?> - <?php echo $a['message']; ?>
</li>

<?php endforeach; ?>

</ul>

</body>
</html>