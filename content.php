<?php
$configFile = $settings['configDirectory'] . '/plugin.fpp-shelly.json';
$devices = file_exists($configFile) ? json_decode(file_get_contents($configFile), true) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_devices'])) {
    $newDevices = [];
    if (!empty($_POST['name'])) {
        for ($i = 0; $i < count($_POST['name']); $i++) {
            $name = trim($_POST['name'][$i]);
            $ip   = trim($_POST['ip'][$i]);
            $chan = intval($_POST['channel'][$i]);
            if ($name !== '' && $ip !== '') {
                $newDevices[] = ['name' => $name, 'ip' => $ip, 'channel' => $chan];
            }
        }
    }
    file_put_contents($configFile, json_encode($newDevices, JSON_PRETTY_PRINT));
    $devices = $newDevices;
    echo "<div class='alert alert-success'>Shelly devices saved!</div>";
}
?>

<div class="container-fluid">
  <h2>Shelly Device Configuration</h2>
  <p>Add your Shelly plugs/relays below. Use static IPs or DHCP reservations on your router.</p>

  <form method="POST">
    <table class="table table-bordered" id="shellyTable">
      <thead>
        <tr>
          <th>Device Name</th>
          <th>IP Address</th>
          <th>Relay Channel (0 for single)</th>
          <th>Test / Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($devices as $dev): ?>
        <tr>
          <td><input type="text" name="name[]" class="form-control" value="<?= htmlspecialchars($dev['name']) ?>"></td>
          <td><input type="text" name="ip[]" class="form-control" value="<?= htmlspecialchars($dev['ip']) ?>"></td>
          <td><input type="number" name="channel[]" class="form-control" value="<?= intval($dev['channel']) ?>" min="0" max="7"></td>
          <td>
            <button type="button" class="btn btn-success btn-sm" onclick="testShelly('<?= $dev['ip'] ?>', <?= $dev['channel'] ?>, 'on')">ON</button>
            <button type="button" class="btn btn-danger btn-sm" onclick="testShelly('<?= $dev['ip'] ?>', <?= $dev['channel'] ?>, 'off')">OFF</button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="this.closest('tr').remove()">Remove</button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <button type="button" class="btn btn-primary" onclick="addRow()">+ Add Shelly Device</button>
    <button type="submit" name="save_devices" class="btn btn-success">Save Configuration</button>
  </form>
</div>

<script>
function addRow() {
  const tbody = document.querySelector('#shellyTable tbody');
  const row = `<tr>
    <td><input type="text" name="name[]" class="form-control" placeholder="e.g. TuneToSign"></td>
    <td><input type="text" name="ip[]" class="form-control" placeholder="192.168.1.50"></td>
    <td><input type="number" name="channel[]" class="form-control" value="0" min="0" max="7"></td>
    <td><button type="button" class="btn btn-secondary btn-sm" onclick="this.closest('tr').remove()">Remove</button></td>
  </tr>`;
  tbody.insertAdjacentHTML('beforeend', row);
}

function testShelly(ip, channel, state) {
  fetch(`http://${ip}/relay/${channel}?turn=${state}`, { mode: 'no-cors' })
    .catch(err => alert('Request sent (check device state).'));
}
</script>
