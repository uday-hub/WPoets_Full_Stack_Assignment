<?php

include '../config/db.php';

if(isset($_POST['submit']))
{
    $category_id = $_POST['category_id'];
    $badge_text = mysqli_real_escape_string($conn,$_POST['badge_text']);
    $heading = mysqli_real_escape_string($conn,$_POST['heading']);
    $button_text = mysqli_real_escape_string($conn,$_POST['button_text']);
    $button_link = mysqli_real_escape_string($conn,$_POST['button_link']);
    $sort_order = $_POST['sort_order'];

    $image = '';

    if(isset($_FILES['image']) && $_FILES['image']['name'] != '')
    {
        $image = time().'_'.$_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            '../uploads/'.$image
        );
    }

    $query = "
    INSERT INTO slides
    (
        category_id,
        badge_text,
        heading,
        button_text,
        button_link,
        image,
        sort_order
    )
    VALUES
    (
        '$category_id',
        '$badge_text',
        '$heading',
        '$button_text',
        '$button_link',
        '$image',
        '$sort_order'
    )
    ";

    mysqli_query($conn,$query);

    header("Location: slides.php?msg=Slide Added Successfully");
    exit;
}

$categories =
mysqli_query(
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
                    Add Slide
                </h2>

                <p class="page-subtitle">
                    Create new slider content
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

                            <option value="">
                                Select Category
                            </option>

                            <?php while($cat = mysqli_fetch_assoc($categories)): ?>

                                <option
                                    value="<?= $cat['id']; ?>"
                                >
                                    <?= $cat['title']; ?>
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
                            placeholder="DIGITAL LEARNING INFRASTRUCTURE"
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
                        ></textarea>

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
                                    placeholder="Learn More"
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
                                    placeholder="#"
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
                            value="1"
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Slider Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="imageInput"
                            class="form-control"
                            accept="image/*"
                            required
                        >

                    </div>

                </div>

                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Image Preview
                    </label>

                    <div
                        class="border rounded bg-light p-3 text-center"
                        style="min-height:250px;"
                    >

                        <img
                            id="previewImage"
                            src="https://placehold.co/300x300?text=Preview"
                            class="img-fluid rounded"
                        >

                    </div>

                </div>

            </div>

            <hr>

            <button
                type="submit"
                name="submit"
                class="btn btn-primary px-4"
            >
                Save Slide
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
.addEventListener('change',function(e){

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