<?php
require 'config.php';
$facilities = $con->query("SELECT * FROM facilities ORDER BY name");
$data = [];
while ($f = $facilities->fetch_assoc()) $data[] = $f;
?>
<!DOCTYPE html>
<html>
<head>
<title>ResQ - Nairobi Emergency Locator</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body>
<div class="nav">
<b style="color:#fff">🚑 ResQ</b>
<a href="login.php">Admin</a>
</div>
<div class="box" style="max-width:1100px">
<h2>Find Emergency Services Near You</h2>
<p style="font-size:13px">Emergency: <a href="tel:999">999</a> / <a href="tel:112">112</a></p>
<button onclick="findNearest()">📍 Find Nearest</button>
<select id="filterType" onchange="filterMarkers()">
<option value="">All Types</option>
<option>Hospital</option><option>Clinic</option><option>Pharmacy</option><option>Police</option><option>Fire Station</option>
</select>
<div id="map" style="height:450px;border-radius:10px;margin-top:14px"></div>
<table id="list">
<tr><th>Name</th><th>Type</th><th>Address</th><th>Phone</th><th>Distance</th><th>Action</th></tr>
</table>
</div>
<script>
const facilities = <?= json_encode($data) ?>;
const map = L.map('map').setView([-1.286389, 36.817223], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
let markers = [];
let userLoc = null;

function icon(type) {
  const colors = {Hospital:'red', Clinic:'blue', Pharmacy:'green', Police:'purple', 'Fire Station':'orange'};
  return L.divIcon({html: `<div style="background:${colors[type]||'gray'};width:14px;height:14px;border-radius:50%;border:2px solid white"></div>`});
}

function haversine(lat1, lon1, lat2, lon2) {
  const R = 6371;
  const dLat = (lat2 - lat1) * Math.PI / 180, dLon = (lon2 - lon1) * Math.PI / 180;
  const a = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLon/2)**2;
  return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}

function render(list) {
  markers.forEach(m => map.removeLayer(m));
  markers = [];
  document.querySelector('#list').innerHTML = '<tr><th>Name</th><th>Type</th><th>Address</th><th>Phone</th><th>Distance</th><th>Action</th></tr>';
  list.forEach(f => {
    const m = L.marker([f.lat, f.lng], {icon: icon(f.type)}).addTo(map).bindPopup(`<b>${f.name}</b><br>${f.type}<br>${f.phone}`);
    markers.push(m);
    const dist = userLoc ? haversine(userLoc.lat, userLoc.lng, f.lat, f.lng).toFixed(1) + ' km' : '-';
    document.querySelector('#list').innerHTML += `<tr><td>${f.name}</td><td>${f.type}</td><td>${f.address}</td><td>${f.phone}</td><td>${dist}</td>
    <td><a href="tel:${f.phone}">Call</a> | <a href="https://maps.google.com/?q=${f.lat},${f.lng}" target="_blank">Directions</a></td></tr>`;
  });
}

function findNearest() {
  navigator.geolocation.getCurrentPosition(pos => {
    userLoc = {lat: pos.coords.latitude, lng: pos.coords.longitude};
    L.marker([userLoc.lat, userLoc.lng]).addTo(map).bindPopup('You are here').openPopup();
    map.setView([userLoc.lat, userLoc.lng], 13);
    const sorted = [...facilities].sort((a,b) => haversine(userLoc.lat,userLoc.lng,a.lat,a.lng) - haversine(userLoc.lat,userLoc.lng,b.lat,b.lng));
    render(sorted);
  }, () => alert('Location access denied'));
}

function filterMarkers() {
  const type = document.querySelector('#filterType').value;
  render(type ? facilities.filter(f => f.type === type) : facilities);
}

render(facilities);
</script>
</body>
</html>
