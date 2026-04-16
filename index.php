<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>E-Bill Calculator</title>

    <link rel="shortcut icon" href="fevicon.ico" type="image/x-icon">

    <link rel="stylesheet" href="css/style.css" />
    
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

    <!-- Form -->
    <div class="form-container">
      <h2>E-Bill Calculator</h2>
      <form action="pages/bill-page.php" method="POST" autocomplete="on">
        <div class="form-group">
          <label for="name">Name</label>
          <!-- add autocomplete attributes to help browser suggestions -->
          <input
            type="text"
            id="fname"
            name="name"
            autocomplete="name"
            placeholder="Enter your name"
            required
          />
        </div>
        <div class="form-group">
          <label for="units">Units</label>
          <input
            type="number"
            id="units"
            name="unit"
            autocomplete="off"
            placeholder="Enter units"
            min="1"
            required
          />
        </div>
        <div class="form-group dropdown-arrow">
          <label for="month">Month</label>
          <select id="month" name="month" required>
            <option value="" disabled selected>Select Month</option>
            <option value="January">January</option>
            <option value="February">February</option>
            <option value="March">March</option>
            <option value="April">April</option>
            <option value="May">May</option>
            <option value="June">June</option>
            <option value="July">July</option>
            <option value="August">August</option>
            <option value="September">September</option>
            <option value="October">October</option>
            <option value="November">November</option>
            <option value="December">December</option>
          </select>
        </div>
        <div class="form-group dropdown-arrow">
          <label for="provider">Electricity Provider</label>
          <select id="provider" name="provider" required>
            <option value="" disabled selected>Select Provider</option>
            <option value="MSEDCL">MSEDCL</option>
          </select>
        </div>
        <div class="btn-group">
          <button type="submit" class="btn calc" name="submit">Calculate</button>
          <button type="reset" class="btn reset">Reset</button>
        </div>
      </form>
    </div>
    <script src="js/script.js"></script>
  </body>
</html>
