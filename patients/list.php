<?php
include "../config/db.php";
include "../includes/header.php";

$limit = 5;
$page = $_GET['page'] ?? 1;
$start = ($page - 1) * $limit;

$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'patient_name';
$order = $_GET['order'] ?? 'ASC';

$sql = "
SELECT p.*, d.doctor_name
FROM patients p
LEFT JOIN doctors d ON p.doctor_id = d.id
WHERE p.patient_name LIKE '%$search%'
   OR p.diagnosis LIKE '%$search%'
ORDER BY $sort $order
LIMIT $start, $limit
";

$result = mysqli_query($conn, $sql);

$total = mysqli_fetch_row(
    mysqli_query($conn, "SELECT COUNT(*) FROM patients")
)[0];

$pages = ceil($total / $limit);
?>

<div class="card shadow">
<div class="card-header bg-primary text-white d-flex justify-content-between">
Patients List
<a href="create.php" class="btn btn-light btn-sm">+ Add</a>
</div>

<div class="card-body">

<form class="row mb-3">
<div class="col-md-4">
<input class="form-control" name="search" placeholder="Search">
</div>
<div class="col-md-3">
<select class="form-select" name="sort">
<option value="patient_name">Name</option>
<option value="age">Age</option>
</select>
</div>
<div class="col-md-3">
<select class="form-select" name="order">
<option value="ASC">ASC</option>
<option value="DESC">DESC</option>
</select>
</div>
<div class="col-md-2">
<button class="btn btn-info w-100">Apply</button>
</div>
</form>

<div class="table-responsive">
<table class="table table-bordered">
<tr>
<th>Name</th><th>Email</th><th>Age</th><th>Diagnosis</th><th>Doctor</th><th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?= $row['patient_name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['age'] ?></td>
<td><?= $row['diagnosis'] ?></td>
<td><?= $row['doctor_name'] ?? 'Not Assigned' ?></td>
<td>
<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Delete patient?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>

<nav>
<ul class="pagination">
<?php for($i=1;$i<=$pages;$i++){ ?>
<li class="page-item">
<a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
</li>
<?php } ?>
</ul>
</nav>

</div>
</div>

<?php include "../includes/footer.php"; ?>
