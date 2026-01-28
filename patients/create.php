<?php
include "../config/db.php";
include "../includes/header.php";

/*
 Diagnosis → Specialization mapping
*/
$diagnosisDoctorMap = [
    "Fever" => "General",
    "Cold" => "General",
    "Diabetes" => "Endocrinology",
    "BP" => "Endocrinology",
    "Migraine" => "Neurology",
    "Heart Disease" => "Cardiology"
];

// Fetch doctors
$doctors = [];
$result = mysqli_query($conn, "SELECT * FROM doctors");
while ($row = mysqli_fetch_assoc($result)) {
    $doctors[] = $row;
}

// Save patient
if (isset($_POST['save'])) {

    if (!preg_match('/^[0-9]{10}$/', $_POST['phone'])) {
        echo "<div class='alert alert-danger'>Invalid phone number</div>";
    } else {

        $sql = "INSERT INTO patients
        (patient_name,email,phone,age,gender,diagnosis,doctor_id)
        VALUES (?,?,?,?,?,?,?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "sssissi",
            $_POST['name'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['age'],
            $_POST['gender'],
            $_POST['diagnosis'],
            $_POST['doctor_id']
        );

        if (mysqli_stmt_execute($stmt)) {
            echo "<div class='alert alert-success'>Patient Added Successfully</div>";
        } else {
            echo "<div class='alert alert-danger'>Email already exists</div>";
        }
    }
}
?>

<div class="row justify-content-center">
  <div class="col-lg-7 col-md-9 col-sm-12">

    <div class="card shadow-lg">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Add Patient</h5>
        <a href="list.php" class="btn btn-light btn-sm">📋 View Patients</a>
      </div>

      <div class="card-body">
        <form method="post">

          <div class="mb-3">
            <label class="form-label">Patient Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select">
              <option>Male</option>
              <option>Female</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Diagnosis</label>
            <select name="diagnosis" id="diagnosis" class="form-select" required>
              <option value="">-- Select Diagnosis --</option>
              <?php foreach ($diagnosisDoctorMap as $diag => $spec) { ?>
                <option value="<?= $diag ?>"><?= $diag ?></option>
              <?php } ?>
            </select>
          </div>

          <div class="mb-4">
            <label class="form-label">Doctor</label>
            <select name="doctor_id" id="doctor" class="form-select" required>
              <option value="">-- Select Doctor --</option>
              <?php foreach ($doctors as $doc) { ?>
                <option 
                  value="<?= $doc['id'] ?>" 
                  data-spec="<?= $doc['specialization'] ?>">
                  <?= $doc['doctor_name'] ?> (<?= $doc['specialization'] ?>)
                </option>
              <?php } ?>
            </select>
          </div>

          <div class="d-flex justify-content-between">
            <button type="submit" name="save" class="btn btn-success">
              💾 Save Patient
            </button>
            <a href="list.php" class="btn btn-secondary">
              ⬅ Back
            </a>
          </div>

        </form>
      </div>
    </div>

  </div>
</div>

<script>
const diagnosisMap = <?= json_encode($diagnosisDoctorMap) ?>;

document.getElementById('diagnosis').addEventListener('change', function () {
    const requiredSpec = diagnosisMap[this.value];
    const doctorSelect = document.getElementById('doctor');
    const options = doctorSelect.options;

    let firstMatch = "";

    for (let i = 0; i < options.length; i++) {
        const spec = options[i].getAttribute('data-spec');
        if (!options[i].value) continue;

        if (spec === requiredSpec) {
            options[i].style.display = 'block';
            if (!firstMatch) firstMatch = options[i].value;
        } else {
            options[i].style.display = 'none';
        }
    }

    // Auto-select default doctor
    doctorSelect.value = firstMatch;
});
</script>

<?php include "../includes/footer.php"; ?>
