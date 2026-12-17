<!DOCTYPE html>
<html>
<head>
</head>
<style>
      .wtd {
            width: 31%;
      }
</style>
<body>

<div class="container">
  <div class="table-responsive">
  <table class="table">
      <thead>
          <tr>
              <td style="background-color:blue;color:#FFF"><b>TGL. MONITORING</b></td>
              <td style="background-color:blue;color:#FFF"><b>JAM MONITORING</b></td>
              <td style="background-color:blue;color:#FFF"><b>TEMPERATURE</b></td>
              <td style="background-color:blue;color:#FFF"><b>BUKTI FOTO</b></td>
              <td style="background-color:blue;color:#FFF"><b>CATATAN</b></td>
              <td style="background-color:blue;color:#FFF"><b>OPERATOR</b></td>
          </tr>
      </thead>
      <tbody>
          <?php foreach ($monitor_plug as $row): ?>
          <tr>
              <td><?php echo date('d-m-Y', strtotime($row['WAKTU_MONITOR'])); ?></td>
              <td><?php echo date('H:i:s', strtotime($row['WAKTU_MONITOR'])); ?></td>
              <td><?php echo $row['TEMPERATURE_MONITOR']; ?></td>
              <td>
                  <?php if (!empty($row['IMAGE_PATH'])): ?>
                      <?php 
                          $img_url = 'https://bos.multiterminal.co.id/handheld/storage/' . ltrim($row['IMAGE_PATH'], '/');
                      ?>
                      <a href="<?php echo $img_url; ?>" target="_blank">
                          <img src="<?php echo $img_url; ?>" alt="Bukti Foto" style="max-width: 120px; height: auto; border-radius: 4px;">
                      </a>
                  <?php else: ?>
                      -
                  <?php endif; ?>
              </td>
              <td><?php echo $row['NOTE']; ?></td>
              <td><?php echo $row['OPERATOR_MONITOR']; ?></td>
          </tr>
          <?php endforeach; ?>
      </tbody>
  </table>
  </div>
</div>

</body>
</html>