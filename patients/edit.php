<?php
include "../config/db.php";
include "../includes/header.php";

/* Diagnosis → Specialization mapping */
$diagnosisDoctorMap = [
    "Fever" => "General",
    "Cold" => "General",
    "Diabetes" => "Endocrinology",
    "BP" => "Endocrinology",
    "Migraine" => "Neurology",
    "Heart Disease" => "Cardiology"
];

/* Get patient ID safely */
$id = $_GET['id'] ?? 0;
$id = (int)$id;

/* Fetch patient */
$patientRes = mysqli_query($conn, "
    SELECT * FROM patients WHERE id = $id
");
$patient = mysqli_fetch_assoc($patientRes);

if (!$patient) {
    echo "<div class='alert alert-danger'>Patient not found</div>";
    include "../includes/footer.php";
    exit;
}

/* Fetch doctors */
$doctors = [];
$docRes = mysqli_query($conn, "SELECT * FROM doctors");
while ($row = mysqli_fetch_assoc($docRes)) {
    $doctors[] = $row;
}

/* Update patient */
if (isset($_POST['update'])) {

    if (!preg_match('/^[0-9]{10}$/', $_POST['phone'])) {
        echo "<div class='alert alert-danger'>Invalid phone number</div>";
    } else {

        $stmt = mysqli_prepare($conn, "
            UPDATE patients SET
                patient_name = ?,
                email = ?,
                phone = ?,
                age = ?,
                gender = ?,
                diagnosis = ?,
                doctor_id = ?
            WHERE id = ?
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "sssissii",
            $_POST['name'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['age'],
            $_POST['gender'],
            $_POST['diagnosis'],
            $_POST['doctor_id'],
            $id
        );

        mysqli_stmt_execute($stmt);

        header("Location:list.php");
        exit;
    }
}
?>

<div class="row justify-content-center">
<div class="col-lg-7 col-md-9">

<div class="card shadow-lg">
<div class="card-header bg-warning d-flex justify-content-between align-items-center">
  <h5 class="mb-0">✏ Edit Patient</h5>
  <a href="list.php" class="btn btn-dark btn-sm">⬅ Back</a>
</div>

<div class="card-body">
<form method="post">

  <div class="mb-3">
    <label class="form-label">Patient Name</label>
    <input type="text" name="name" class="form-control"
           value="<?= htmlspecialchars($patient['patient_name']) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control"
           value="<?= htmlspecialchars($patient['email']) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Phone</label>
    <input type="text" name="phone" class="form-control"
           value="<?= htmlspecialchars($patient['phone']) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Age</label>
    <input type="number" name="age" class="form-control"
           value="<?= $patient['age'] ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Gender</label>
    <select name="gender" class="form-select">
      <option <?= $patient['gender']=="Male"?"selected":"" ?>>Male</option>
      <option <?= $patient['gender']=="Female"?"selected":"" ?>>Female</option>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Diagnosis</label>
    <select name="diagnosis" id="diagnosis" class="form-select" required>
      <?php foreach ($diagnosisDoctorMap as $diag => $spec) { ?>
        <option value="<?= $diag ?>"
          <?= $patient['diagnosis']==$diag ? "selected":"" ?>>
          <?= $diag ?>
        </option>
      <?php } ?>
    </select>
  </div>

  <div class="mb-4">
    <label class="form-label">Doctor</label>
    <select name="doctor_id" id="doctor" class="form-select" required>
      <?php foreach ($doctors as $doc) { ?>
        <option value="<?= $doc['id'] ?>"
          data-spec="<?= $doc['specialization'] ?>"
          <?= $patient['doctor_id']==$doc['id'] ? "selected":"" ?>>
          <?= $doc['doctor_name'] ?> (<?= $doc['specialization'] ?>)
        </option>
      <?php } ?>
    </select>
  </div>

  <div class="d-flex justify-content-between">
    <button type="submit" name="update" class="btn btn-success">
      💾 Update
    </button>
    <a href="list.php" class="btn btn-secondary">
      Cancel
    </a>
  </div>

</form>
</div>
</div>

</div>
</div>

<script>
const diagnosisMap = <?= json_encode($diagnosisDoctorMap) ?>;

function filterDoctors() {
    const diagnosis = document.getElementById('diagnosis').value;
    const requiredSpec = diagnosisMap[diagnosis];
    const doctorSelect = document.getElementById('doctor');
    const options = doctorSelect.options;

    for (let i = 0; i < options.length; i++) {
        const spec = options[i].getAttribute('data-spec');
        options[i].style.display =
            (!requiredSpec || spec === requiredSpec)
            ? 'block'
            : 'none';
    }
}

/* Run on page load */
filterDoctors();

/* Run on diagnosis change */
document.getElementById('diagnosis').addEventListener('change', filterDoctors);
</script>

<?php include "../includes/footer.php"; ?>
