<?php
include'includes/header.php';
$sql = mysqli_query($reader_conn, "SELECT * FROM cms WHERE id='" . 3 . "'");
$cms = mysqli_fetch_assoc($sql);
?>
<?php include 'includes/header1.php'; ?>
<style>
    .btn-back{
        background-color:#0061c0;
        color:#fff;
        font-size:14px;
        float:right;
        padding:5px 15px;
        border-radius:5px;
    }
</style>
<?php
$welcome = mysqli_fetch_array(mysqli_query($reader_conn, "select * from cms where id='8'"));
?>
<section id="game_rules ">
    <div class="container">
        <div class="row">

            <div class="content">
                <div class="col-md-12">
                    <div class="about-content-sec common-cls terms">
                        <article>
                            <h2 class="text-center">Game Rules</h2>
                            <?= $welcome['description'] ?> 
                        </article>
                    </div>

                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>