<?php

include 'config/db.php';

$categories = mysqli_query(
    $conn,
    "SELECT * FROM categories ORDER BY id ASC"
);

$categoryArray = [];

while ($cat = mysqli_fetch_assoc($categories)) {
    $categoryArray[] = $cat;
}

$firstCategory = $categoryArray[0]['id'];

$slides = mysqli_query(
    $conn,
    "SELECT *
    FROM slides
    WHERE category_id='$firstCategory'
    ORDER BY sort_order ASC"
);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>DelphianLogic</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">

    <link rel="stylesheet"
        href="assets/css/frontend.css">

</head>

<body>

    <section class="dl-section">

        <div class="container">

            <div class="heading-area">

                <h2>

                    DelphianLogic in Action

                </h2>

                <p>

                    Lorem ipsum dolor sit amet, consectetuer adipiscing elit.
                    Aenean commodo ligula eget dolor.

                </p>

            </div>

            <div class="row g-0 desktop-layout">

                <div class="col-lg-3">

                    <div class="tab-wrapper">

                        <?php foreach ($categoryArray as $index => $cat) { ?>

                            <div

                                class="category-item <?= $index == 0 ? 'active' : ''; ?>"

                                data-id="<?= $cat['id']; ?>">

                                <div class="left-content">

                                    <img

                                        src="uploads/<?= $cat['icon']; ?>"

                                        class="tab-icon">

                                    <span>

                                        <?= htmlspecialchars($cat['title']); ?>

                                    </span>

                                </div>

                                <!-- <div>

                                    <img

                                        src="assets/arrow-right.svg"

                                        class="arrow-icon">

                                </div> -->

                            </div>

                        <?php } ?>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="content-slider">

                        <?php

                        mysqli_data_seek($slides, 0);

                        while ($slide = mysqli_fetch_assoc($slides)) {

                        ?>

                            <div class="slide-box">

                                <div class="badge-box">

                                    <?= htmlspecialchars($slide['badge_text']); ?>

                                </div>

                                <h3>

                                    <?= nl2br(htmlspecialchars($slide['heading'])); ?>

                                </h3>

                                <a

                                    href="<?= htmlspecialchars($slide['button_link']); ?>"

                                    class="learn-btn">

                                    <?= htmlspecialchars($slide['button_text']); ?>

                                    <img

                                        src="assets/arrow-right.svg">

                                </a>

                            </div>

                        <?php } ?>

                    </div>

                </div>

                <div class="col-lg-5">

                    <div class="image-slider">

                        <?php

                        mysqli_data_seek($slides, 0);

                        while ($slide = mysqli_fetch_assoc($slides)) {

                        ?>

                            <div>

                                <img
                                    src="uploads/<?= htmlspecialchars($slide['image']); ?>"
                                    class="main-image"
                                    alt="<?= htmlspecialchars($slide['heading']); ?>">

                            </div>

                        <?php } ?>

                    </div>

                </div>

            </div>

            <!-- Mobile Layout Starts -->

            <div class="mobile-layout d-lg-none">

                <?php foreach ($categoryArray as $cat) { ?>

                    <div class="category-item.active">

                        <div

                            class="accordion-header-custom"

                            data-category="<?= $cat['id']; ?>">

                            <div class="d-flex align-items-center">

                                <img

                                    src="uploads/<?= $cat['icon']; ?>"

                                    width="35">

                                <span class="ms-3">

                                    <?= htmlspecialchars($cat['title']); ?>

                                </span>

                            </div>
                            <img

                                src="assets/plus-01.svg"

                                class="plus-icon">

                        </div>

                        <div class="accordion-body-custom">

                            <div

                                class="mobile-slider"

                                data-slider="<?= $cat['id']; ?>">

                                <?php

                                $mobileSlides = mysqli_query(

                                    $conn,

                                    "SELECT *

FROM slides

WHERE category_id=" . $cat['id'] . "

ORDER BY sort_order"

                                );

                                while ($row = mysqli_fetch_assoc($mobileSlides)) {

                                ?>

                                    <div

                                        class="mobile-slide"

                                        style="background-image:url('uploads/<?= $row['image']; ?>');">

                                        <div class="overlay">

                                            <div class="badge-box">

                                                <?= $row['badge_text']; ?>

                                            </div>

                                            <h3>

                                                <?= $row['heading']; ?>

                                            </h3>

                                            <a

                                                href="<?= $row['button_link']; ?>"

                                                class="learn-btn">

                                                <?= $row['button_text']; ?>
                                                <img

                                                    src="assets/arrow-right.svg">
                                            </a>

                                        </div>

                                    </div>

                                <?php } ?>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>

    </section>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

    <script src="assets/js/frontend.js"></script>

</body>

</html>