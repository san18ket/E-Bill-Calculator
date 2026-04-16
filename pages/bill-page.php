<?php 

require('../php-page/bill-calculte.php');
require('../php-page/fixed-charged.php');

// Class Object Create
$bill = new bill_calcy();

// Calling calculate_energy_charge function
$e_charge = $bill-> calculate_energy_charge($fixed_reading); 

// Calling calculate_wheeling_charge function
$wheel_charge = $bill-> calculate_wheeling_charge($Wheeling_Charge);

// Calling calculate_fule_charge function
$fule_charge = $bill -> calculate_fule_charge($fix_fuel);

// Calling calculate_electricity_duty function
$e_duty_charge = $bill -> calculate_electricity_duty($E_duty_charges,$meter_rent);

// Calling calculate_total_bill function
$total_bill = $bill -> calculate_total_bill();

// Current Date and Time function Calling
$date_time = $bill -> current_date_time();

// Calling getAllData function
$allData = $bill-> getAllData();

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>View E-Bill</title>
    <link rel="shortcut icon" href="../fevicon.ico" type="image/x-icon">

    <!-- fontswesome icon link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="../css/view-bill.css" />
  </head>
  <body>
    <!-- Background bubbles -->
    <div class="bubble-bg">
      <span class="bubble"></span>
      <span class="bubble"></span>
      <span class="bubble"></span>
      <span class="bubble"></span>
      <span class="bubble"></span>
    </div>

    <!-- Bill Card -->
    <div class="bill-container">
      <div class="bill-header">
        <h2>Electricity Bill</h2>
        <div class="datetime" id="datetime"><?php echo $allData['date_time']  ?></div>
      </div>

      <!-- Distributor & Name outside table -->
      <div class="bill-info">
        <div>Distributor : <span><?php echo $allData['provider'] ?></span></div>
        <div>Name : <span><?php echo $allData['name'] ?></span></div>
      </div>

      <!-- Bill Details Table -->
      <table class="bill-table">
        <tr>
          <th>Particulars</th>
          <th>Amount (₹)</th>
        </tr>
        <tr>
          <td>Total Unit Consumed</td>
          <td><?php echo $allData['unit'] ?></td>
        </tr>
        <tr>
          <td>Month</td>
          <td><?php echo $allData['month'] ?></td>
        </tr>
        <tr>
          <td>Fixed Charge</td>
          <td><?php echo number_format($meter_rent,2) ?></td>
        </tr>
        <tr>
          <td>Energy Charge</td>
          <td><?php echo number_format($allData['energy-charge'],2) ?></td>
        </tr>
        <tr>
          <td>Wheeling Charge <?php echo $Wheeling_Charge?>/ Unit </td>
          <td><?php echo number_format($allData['w-charge'],2) ?></td>
        </tr>
        <tr>
          <td>F.A.C</td>
          <td><?php echo number_format($allData['f_charge'],2) ?></td>
        </tr>
        <tr>
          <td>Electricity Duty (<?php echo $E_duty_charges ?>%)</td>
          <td><?php echo number_format($allData['e-duty-charge'],2) ?></td>
        </tr>
        <tr class="table-total-row">
          <td><strong>Total Amount</strong></td>
          <td><strong>₹ <?php echo number_format($allData['total_bill'],2) ?></strong></td>
        </tr>
      </table>

      <!-- Total Current Bill outside -->
      <div class="total-bill">Total Bill: <span>₹ <?php echo number_format(round($allData['total_bill'] / 10) * 10) ?></span></div>

      <div class="btn-group">
        <button class="btn download"><span class="downloadIcon"><i class="fa-solid fa-download"></i></span> Download</button>
      </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
      const billData = {
        name: "<?php echo addslashes($allData['name']) ?>",
        provider: "<?php echo addslashes($allData['provider']) ?>",
        month: "<?php echo addslashes($allData['month']) ?>",
        unit: "<?php echo $allData['unit'] ?>",
        total: "<?php echo number_format($allData['total_bill'], 2) ?>",
        date: "<?php echo addslashes($allData['date_time']) ?>",
        fixedCharge: "<?php echo number_format($meter_rent, 2) ?>",
        energyCharge: "<?php echo number_format($allData['energy-charge'], 2) ?>",
        wheelingRate: "<?php echo $Wheeling_Charge ?>",
        wCharge: "<?php echo number_format($allData['w-charge'], 2) ?>",
        fCharge: "<?php echo number_format($allData['f_charge'], 2) ?>",
        eDutyRate: "<?php echo $E_duty_charges ?>",
        eDutyCharge: "<?php echo number_format($allData['e-duty-charge'], 2) ?>"
      };
    </script>
    <script src="../js/script.js"></script>
  </body>
</html>
