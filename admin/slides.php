<?php
include '../config/db.php';
include '../includes/header.php';

$query = "
SELECT
slides.*,
categories.title AS category_name
FROM slides
LEFT JOIN categories
ON slides.category_id = categories.id
ORDER BY slides.sort_order ASC
";

$result = mysqli_query($conn,$query);
?>

<?php include '../includes/sidebar.php'; ?>

<div class="main-content">

<div class="topbar">

<div class="d-flex justify-content-between align-items-center">

<div>
<h2 class="page-title">
Slides Management
</h2>

<p class="page-subtitle">
Manage homepage slider content
</p>
</div>

<a href="slide-add.php"
class="btn btn-primary">
+ Add Slide
</a>

</div>

</div>

<?php if(isset($_GET['msg'])): ?>

<div class="alert alert-success shadow-sm">
<?= $_GET['msg']; ?>
</div>

<?php endif; ?>

<div class="card-box">

<table class="table table-hover align-middle">

<thead>

<tr>
<th>ID</th>
<th>Category</th>
<th>Image</th>
<th>Heading</th>
<th>Order</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)): ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['category_name']; ?></td>

<td>

<img
src="../uploads/<?= $row['image']; ?>"
width="80"
height="60"
style="object-fit:cover;border-radius:10px;"
>

</td>

<td><?= $row['heading']; ?></td>

<td><?= $row['sort_order']; ?></td>

<td>

<a
href="slide-edit.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a
href="slide-delete.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete slide?')">
Delete
</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

<?php include '../includes/footer.php'; ?>