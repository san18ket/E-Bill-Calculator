<?php 

class bill_calcy
{
    public $name;
    public $unit;
    public $month;
    public $provider;
    public $energy_charge;
    public $Wheeling_Charge;
    public $fuel_charge;
    public $Electricity_Duty_charge;
    public $add;
    public $Total_bill;
    public $date_time;

    //constructor
    public function __construct()
    {
        $this->name = $_POST['name'] ?? '';
        $this->unit = $_POST['unit'] ?? 0;
        $this->month = $_POST['month'] ?? '';
        $this->provider = $_POST['provider'] ?? '';
    }

    // Calculate energy charge Function
    public function calculate_energy_charge($fixed_reading)
    {
        if ($this->unit > 0 && $this->unit <= 100)
        {
            $this-> energy_charge = $this->unit * $fixed_reading['0-100'];
        }

        elseif ($this->unit >= 101 && $this->unit <= 300)
        {
            $this-> energy_charge = 100 * $fixed_reading['0-100'] + ($this->unit - 100) * $fixed_reading['101-300'];
        }

        elseif ($this->unit >= 301 && $this->unit <= 500)
        {
            $this-> energy_charge = 100 * $fixed_reading['0-100'] + 200 * $fixed_reading['101-300'] + ($this->unit - 300) * $fixed_reading['301-500'];
        }

        elseif ($this->unit >= 501 && $this->unit <= 1000)
        {
            $this-> energy_charge = 100 * $fixed_reading['0-100'] + 200 * $fixed_reading['101-300'] + 200 * $fixed_reading['301-500'] + ($this->unit - 500) * $fixed_reading['501-1000'];
        }

        elseif ($this->unit > 1000)
        {
            $this-> energy_charge = 100 * $fixed_reading['0-100'] + 200 * $fixed_reading['101-300'] + 200 * $fixed_reading['301-500'] + 200 * $fixed_reading['501-1000'] + ($this->unit - 1000) * $fixed_reading['above-1000'];
        }
        else{
            echo "invalid unit";
        }
    }

    // Calculate wheeling charge Function
    public function calculate_wheeling_charge($w_charge)
    {
        $this->Wheeling_Charge = $this->unit * $w_charge;
    }

    // Calculate Fule charge Function
    public function calculate_fule_charge($f_charge)
    {
        if ($this->unit > 0 && $this->unit <= 100)
        {
            $this-> fuel_charge = $this->unit * $f_charge['0-100'];
        }

        elseif ($this->unit >= 101 && $this->unit <= 300)
        {
            $this-> fuel_charge = 100 * $f_charge['0-100'] + ($this->unit - 100) * $f_charge['101-300'];
        }

        elseif ($this->unit >= 301 && $this->unit <= 500)
        {
            $this-> fuel_charge = 100 * $f_charge['0-100'] + 200 * $f_charge['101-300'] + ($this->unit - 300) * $f_charge['301-500'];
        }

        elseif ($this->unit >= 501 && $this->unit <= 1000)
        {
            $this-> fuel_charge = 100 * $f_charge['0-100'] + 200 * $f_charge['101-300'] + 200 * $f_charge['301-500'] + ($this->unit - 500) * $f_charge['501-1000'];
        }

        elseif ($this->unit > 1000)
        {
            $this-> fuel_charge = 100 * $f_charge['0-100'] + 200 * $f_charge['101-300'] + 200 * $f_charge['301-500'] + 200 * $f_charge['501-1000'] + ($this->unit - 1000) * $f_charge['above-1000'];
        }
        else{
            echo "invalid unit";
        }
    }

    // Calculate Electricity duty charge (%) Function
    public function calculate_electricity_duty($E_duty_charges,$meter_rent)
    {
       $this-> add = $meter_rent + $this-> energy_charge + $this -> Wheeling_Charge + $this-> fuel_charge;

        $this-> Electricity_Duty_charge = $this-> add * $E_duty_charges / 100;
    }

    // Calculate Total Bill function
    public function calculate_total_bill()
    {
        $this->Total_bill = $this->add + $this->Electricity_Duty_charge;
    }

    // Current Date and Time Set function
    public function current_date_time()
    {
        date_default_timezone_set('Asia/kolkata');
        $this->date_time = date("D d/m/Y h:i A");

    }
    

    // Get all Store Data and return all
    public function getAllData()
    {
        return [
            'name' => $this->name,
            'unit' => $this->unit,
            'month' => $this->month,
            'provider' => $this->provider,
            'energy-charge' => $this-> energy_charge,
            'w-charge' => $this -> Wheeling_Charge,
            'f_charge' => $this-> fuel_charge,
            'e-duty-charge' => $this-> Electricity_Duty_charge,
            'total_bill' => $this->Total_bill,
            'date_time' => $this->date_time
        ];
    }
}


?>