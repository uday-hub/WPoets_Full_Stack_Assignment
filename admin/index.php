<?php
include '../config/db.php';
include '../includes/header.php';
?>

<?php include '../includes/sidebar.php'; ?>

<div class="main-content">

    <div class="topbar">

        <h2 class="page-title">
            Dashboard
        </h2>

        <p class="page-subtitle">
            Welcome to WPoets Assignment CMS
        </p>

    </div>

    <div class="row">

        <div class="col-md-6">

            <div class="stat-card">

                <p>Total Categories</p>

                <h2>

                    <?php

                    $result =
                        mysqli_query(
                            $conn,
                            "SELECT COUNT(*) total
FROM categories"
                        );

                    $row =
                        mysqli_fetch_assoc($result);

                    echo $row['total'];

                    ?>

                </h2>

            </div>

        </div>

        <div class="col-md-6">

            <div class="stat-card">

                <p>Total Slides</p>

                <h2>
                    <?php

                    $result =
                        mysqli_query(
                            $conn,
                            "SELECT COUNT(*) total
FROM slides"
                        );

                    $row =
                        mysqli_fetch_assoc($result);
 echo $row['total'];
                    ?>

                   
                </h2>

            </div>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>