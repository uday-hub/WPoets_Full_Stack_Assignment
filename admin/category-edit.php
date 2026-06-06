<?php
include '../config/db.php';

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM categories WHERE id=$id"
);

$category = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $title = trim($_POST['title']);

    $icon = $category['icon'];

    if(isset($_FILES['icon']) && $_FILES['icon']['name'] != '')
    {
        $icon = time().'_'.$_FILES['icon']['name'];

        move_uploaded_file(
            $_FILES['icon']['tmp_name'],
            '../uploads/'.$icon
        );
    }

    mysqli_query(
        $conn,
        "UPDATE categories
        SET
            title='$title',
            icon='$icon'
        WHERE id=$id"
    );

    header("Location: categories.php?msg=Category Updated Successfully");
    exit;
}

include '../includes/header.php';
?>

<?php include '../includes/sidebar.php'; ?>

<div class="main-content">

    <div class="topbar">

        <div class="d-flex justify-content-between align-items-center">

            <div>
                <h2 class="page-title">
                    Edit Category
                </h2>

                <p class="page-subtitle">
                    Update category details
                </p>
            </div>

            <a href="categories.php" class="btn btn-outline-secondary">
                ← Back
            </a>

        </div>

    </div>

    <div class="card-box">

        <form method="POST" enctype="multipart/form-data">

            <div class="row">

                <div class="col-md-8">

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Category Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            class="form-control form-control-lg"
                            value="<?= htmlspecialchars($category['title']) ?>"
                            required
                        >

                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Upload New Icon
                        </label>

                        <input
                            type="file"
                            name="icon"
                            id="iconInput"
                            class="form-control"
                            accept="image/*"
                        >

                        <small class="text-muted">
                            Leave empty if you don't want to change the icon
                        </small>

                    </div>

                </div>

                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Current Icon
                    </label>

                    <div
                        class="border rounded p-3 text-center bg-light"
                        style="min-height:220px;"
                    >

                        <img
                            id="previewImage"
                            src="../uploads/<?= $category['icon']; ?>"
                            class="img-fluid rounded"
                            style="max-height:180px;"
                        >

                    </div>

                </div>

            </div>

            <hr>

            <div class="d-flex gap-2">

                <button
                    type="submit"
                    name="update"
                    class="btn btn-primary px-4"
                >
                    Update Category
                </button>

                <a
                    href="categories.php"
                    class="btn btn-light border"
                >
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

<script>

document
.getElementById('iconInput')
.addEventListener('change', function(e){

    const file = e.target.files[0];

    if(file)
    {
        document
        .getElementById('previewImage')
        .src = URL.createObjectURL(file);
    }

});

</script>

<?php include '../includes/footer.php'; ?>