<?php

include '../config/db.php';

$id = $_GET['id'];

$slideQuery = mysqli_query(
    $conn,
    "SELECT * FROM slides WHERE id = $id"
);

$slide = mysqli_fetch_assoc($slideQuery);

if(!$slide)
{
    header("Location: slides.php");
    exit;
}

if(isset($_POST['update']))
{
    $category_id = $_POST['category_id'];
    $badge_text = mysqli_real_escape_string($conn,$_POST['badge_text']);
    $heading = mysqli_real_escape_string($conn,$_POST['heading']);
    $button_text = mysqli_real_escape_string($conn,$_POST['button_text']);
    $button_link = mysqli_real_escape_string($conn,$_POST['button_link']);
    $sort_order = $_POST['sort_order'];

    $image = $slide['image'];

    if(isset($_FILES['image']) && $_FILES['image']['name'] != '')
    {
        $image = time().'_'.$_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            '../uploads/'.$image
        );
    }

    $query = "
    UPDATE slides
    SET
        category_id = '$category_id',
        badge_text = '$badge_text',
        heading = '$heading',
        button_text = '$button_text',
        button_link = '$button_link',
        image = '$image',
        sort_order = '$sort_order'
    WHERE id = $id
    ";

    mysqli_query($conn,$query);

    header("Location: slides.php?msg=Slide Updated Successfully");
    exit;
}

$categories = mysqli_query(
    $conn,
    "SELECT * FROM categories ORDER BY title ASC"
);

include '../includes/header.php';
?>

<?php include '../includes/sidebar.php'; ?>

<div class="main-content">

    <div class="topbar">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h2 class="page-title">
                    Edit Slide
                </h2>

                <p class="page-subtitle">
                    Update slider content
                </p>

            </div>

            <a
                href="slides.php"
                class="btn btn-outline-secondary"
            >
                ← Back
            </a>

        </div>

    </div>

    <div class="card-box">

        <form method="POST" enctype="multipart/form-data">

            <div class="row">

                <div class="col-md-8">

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Category
                        </label>

                        <select
                            name="category_id"
                            class="form-select"
                            required
                        >

                            <?php while($cat = mysqli_fetch_assoc($categories)): ?>

                                <option
                                    value="<?= $cat['id']; ?>"
                                    <?= ($cat['id'] == $slide['category_id']) ? 'selected' : ''; ?>
                                >
                                    <?= htmlspecialchars($cat['title']); ?>
                                </option>

                            <?php endwhile; ?>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Badge Text
                        </label>

                        <input
                            type="text"
                            name="badge_text"
                            class="form-control"
                            value="<?= htmlspecialchars($slide['badge_text']); ?>"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Heading
                        </label>

                        <textarea
                            name="heading"
                            rows="4"
                            class="form-control"
                            required
                        ><?= htmlspecialchars($slide['heading']); ?></textarea>

                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Button Text
                                </label>

                                <input
                                    type="text"
                                    name="button_text"
                                    class="form-control"
                                    value="<?= htmlspecialchars($slide['button_text']); ?>"
                                    required
                                >

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Button Link
                                </label>

                                <input
                                    type="text"
                                    name="button_link"
                                    class="form-control"
                                    value="<?= htmlspecialchars($slide['button_link']); ?>"
                                    required
                                >

                            </div>

                        </div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Sort Order
                        </label>

                        <input
                            type="number"
                            name="sort_order"
                            class="form-control"
                            value="<?= $slide['sort_order']; ?>"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Upload New Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="imageInput"
                            class="form-control"
                            accept="image/*"
                        >

                        <small class="text-muted">
                            Leave empty to keep existing image
                        </small>

                    </div>

                </div>

                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Current Image
                    </label>

                    <div
                        class="border rounded bg-light p-3 text-center"
                        style="min-height:250px;"
                    >

                        <img
                            id="previewImage"
                            src="../uploads/<?= $slide['image']; ?>"
                            class="img-fluid rounded"
                            style="max-height:220px;"
                        >

                    </div>

                </div>

            </div>

            <hr>

            <button
                type="submit"
                name="update"
                class="btn btn-primary px-4"
            >
                Update Slide
            </button>

            <a
                href="slides.php"
                class="btn btn-light border"
            >
                Cancel
            </a>

        </form>

    </div>

</div>

<script>

document
.getElementById('imageInput')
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