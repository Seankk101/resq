<?php
require 'config.php'; auth();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $n = $con->real_escape_string($_POST['name']);
    $t = $con->real_escape_string($_POST['type']);
    $a = $con->real_escape_string($_POST['address']);
    $p = $con->real_escape_string($_POST['phone']);
    $lat = (float)$_POST['lat']; $lng = (float)$_POST['lng'];
    $con->query("INSERT INTO facilities(name,type,address,phone,lat,lng) VALUES('$n','$t','$a','$p',$lat,$lng)");
    header('Location: admin.php'); exit;
}
if (isset($_GET['del'])) {
    $con->query("DELETE FROM facilities WHERE id=" . (int)$_GET['del']);
    header('Location: admin.php'); exit;
}
$list = $con->query("SELECT * FROM facilities ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head><title>ResQ Admin</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include 'nav.php'; ?>
<div class="box">
<h2>Add Facility</h2>
<form method="post">
<input name="name" placeholder="Name" required>
<select name="type">
<option>Hospital</option><option>Clinic</option><option>Pharmacy</option><option>Police</option><option>Fire Station</option>
</select>
<input name="address" placeholder="Address">
<input name="phone" placeholder="Phone">
<input name="lat" placeholder="Latitude" required>
<input name="lng" placeholder="Longitude" required>
<button>Add</button>
</form>
<p style="font-size:12px;color:#666">Tip: right-click a spot on Google Maps to copy lat/lng.</p>
<h2>Facilities</h2>
<table>
<tr><th>Name</th><th>Type</th><th>Address</th><th>Phone</th><th>Action</th></tr>
<?php while ($f = $list->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($f['name']) ?></td>
<td><?= htmlspecialchars($f['type']) ?></td>
<td><?= htmlspecialchars($f['address']) ?></td>
<td><?= htmlspecialchars($f['phone']) ?></td>
<td><a href="?del=<?= $f['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
