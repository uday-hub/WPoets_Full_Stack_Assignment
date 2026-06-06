<?php
include '../config/db.php';
include '../includes/header.php';

$query = "SELECT * FROM categories ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<?php include '../includes/sidebar.php'; ?>

<div class="main-content">


<div class="topbar">

    <div class="d-flex justify-content-between align-items-center">

        <div>
            <h2 class="page-title">
                Category Management
            </h2>

            <p class="page-subtitle">
                Manage all categories from here
            </p>
        </div>

        <a href="category-add.php" class="btn btn-primary">
            + Add Category
        </a>

    </div>

</div>

<?php if(isset($_GET['msg'])) { ?>

    <div class="alert alert-success shadow-sm border-0">
        <?= htmlspecialchars($_GET['msg']) ?>
    </div>

<?php } ?>

<div class="card-box">

    <table class="table table-hover align-middle">

        <thead>
            <tr>
                <th width="80">#</th>
                <th>Category</th>
                <th width="120">Icon</th>
                <th width="220">Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php if(mysqli_num_rows($result) > 0): ?>

            <?php while($row = mysqli_fetch_assoc($result)): ?>

                <tr>

                    <td>
                        <?= $row['id']; ?>
                    </td>

                    <td>
                        <strong>
                            <?= htmlspecialchars($row['title']); ?>
                        </strong>
                    </td>

                    <td>

                        <?php if(!empty($row['icon'])): ?>

                            <img
                                src="../uploads/<?= $row['icon']; ?>"
                                width="55"
                                height="55"
                                style="object-fit:cover;border-radius:10px;"
                            >

                        <?php endif; ?>

                    </td>

                    <td>

                        <a
                            href="category-edit.php?id=<?= $row['id']; ?>"
                            class="btn btn-warning btn-sm"
                        >
                            ✏ Edit
                        </a>

                        <a
                            href="category-delete.php?id=<?= $row['id']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this category?')"
                        >
                            🗑 Delete
                        </a>

                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="4" class="text-center py-4">
                    No Categories Found
                </td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>


</div>

<?php include '../includes/footer.php'; ?>
