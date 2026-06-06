<?php
include '../config/db.php';

if(isset($_POST['submit']))
{
    $title = trim($_POST['title']);

    $icon = '';

    if(isset($_FILES['icon']) && $_FILES['icon']['name'] != '')
    {
        $icon = time().'_'.$_FILES['icon']['name'];

        move_uploaded_file(
            $_FILES['icon']['tmp_name'],
            '../uploads/'.$icon
        );
    }

    $sql = "INSERT INTO categories(title, icon)
            VALUES('$title','$icon')";

    mysqli_query($conn,$sql);

    header("Location: categories.php?msg=Category Added Successfully");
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
                    Add Category
                </h2>

                <p class="page-subtitle">
                    Create a new category for the slider section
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
                            placeholder="Enter category title"
                            required
                        >

                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Category Icon
                        </label>

                        <input
                            type="file"
                            name="icon"
                            id="iconInput"
                            class="form-control"
                            accept="image/*"
                            required
                        >

                        <small class="text-muted">
                            Upload SVG, PNG or JPG icon
                        </small>

                    </div>

                </div>

                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Icon Preview
                    </label>

                    <div
                        class="border rounded p-3 text-center bg-light"
                        style="min-height:220px;"
                    >

                        <img
                            id="previewImage"
                            src="https://placehold.co/200x200?text=Preview"
                            class="img-fluid rounded"
                        >

                    </div>

                </div>

            </div>

            <hr>

            <div class="d-flex gap-2">

                <button
                    type="submit"
                    name="submit"
                    class="btn btn-primary px-4"
                >
                    Save Category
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