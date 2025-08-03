<?php

abstract class Staff {
    protected $name;
    protected $department;
    protected $rate;

    public function __construct($name, $department, $rate) {
        $this->name = $name;
        $this->department = $department;
        $this->rate = $rate;
    }

    abstract public function calculateSalary();

    public function __toString() {
        return "<br>Name: {$this->name}<br>Department: {$this->department}<br>Rate: ₱{$this->rate}";
    }
}

class Faculty extends Staff {
    private $teachingHours;
    private $multiplier;

    public function __construct($name, $department, $rate, $teachingHours, $multiplier) {
        parent::__construct($name, $department, $rate);
        $this->teachingHours = $teachingHours;
        $this->multiplier = $multiplier;
    }

    public function calculateSalary() {
        $gross = $this->rate * $this->teachingHours * $this->multiplier;
        $net = $gross * 0.88;
        return ['gross' => $gross, 'net' => $net];
    }

    public function __toString() {
        $s = $this->calculateSalary();
        return parent::__toString() .
               "<br>Type: Faculty<br>Teaching Hours: {$this->teachingHours}<br>Rank Multiplier: {$this->multiplier}<br>" .
               "Gross Salary: ₱" . number_format($s['gross'], 2) . "<br>Net Salary: ₱" . number_format($s['net'], 2);
    }
}

class AdministrativeStaff extends Staff {
    private $totalHours;

    public function __construct($name, $department, $rate, $totalHours) {
        parent::__construct($name, $department, $rate);
        $this->totalHours = $totalHours;
    }

    public function calculateSalary() {
        $gross = $this->rate * $this->totalHours;
        $net = $gross * 0.90;
        return ['gross' => $gross, 'net' => $net];
    }

    public function __toString() {
        $s = $this->calculateSalary();
        return parent::__toString() .
               "<br>Type: Administrative Staff<br>Hours Worked: {$this->totalHours}<br>" .
               "Gross Salary: ₱" . number_format($s['gross'], 2) . "<br>Net Salary: ₱" . number_format($s['net'], 2);
    }
}

class MaintenanceStaff extends Staff {
    private $workDays;

    public function __construct($name, $department, $rate, $workDays) {
        parent::__construct($name, $department, $rate);
        $this->workDays = $workDays;
    }

    public function calculateSalary() {
        $gross = $this->rate * $this->workDays;
        $net = $gross * 0.92;
        return ['gross' => $gross, 'net' => $net];
    }

    public function __toString() {
        $s = $this->calculateSalary();
        return parent::__toString() .
               "<br>Type: Maintenance Staff<br>Days Worked: {$this->workDays}<br>" .
               "Gross Salary: ₱" . number_format($s['gross'], 2) . "<br>Net Salary: ₱" . number_format($s['net'], 2);
    }
}

class StaffManager {
    private $staff = [];

    public function add(Staff $member) {
        $this->staff[] = $member;
    }

    public function showPayroll() {
        $totalGross = 0;
        $totalNet = 0;

        echo "--- University Payroll ---<br>";

        foreach ($this->staff as $person) {
            echo $person . "<br><br>";
            $pay = $person->calculateSalary();
            $totalGross += $pay['gross'];
            $totalNet += $pay['net'];
        }

        echo "___________________________<br>";
        echo "<br>Total Payroll Summary:<br>";
        echo "Total Gross: ₱" . number_format($totalGross, 2) . "<br>";
        echo "Total Net: ₱" . number_format($totalNet, 2) . "<br>";
    }
}

$payroll = new StaffManager();

$payroll->add(new Faculty("Prof. Mikha Lim", "Math", 800, 28, 1.6));
$payroll->add(new Faculty("Prof. Stacey", "Science", 550, 26, 1.4));
$payroll->add(new AdministrativeStaff("BINIJoana", "HR", 150, 120));
$payroll->add(new MaintenanceStaff("Ochoa", "Maintenance", 500, 45));
$payroll->add(new AdministrativeStaff("Carlo", "Admissions", 200, 150));

$payroll->showPayroll();
?>
