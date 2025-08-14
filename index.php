<?php

include "./inc/db.php";
include "./inc/form.php";
include "./inc/select.php";


include "./inc/db_close.php";

?>

<?php include_once "./layout/header.php";  ?>


<div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
  <div class="col-md-5 p-lg-5 mx-auto my-5">
    <img src="./images/wallpaperflare.com_wallpaper (2).jpg" alt="صورة بس تعبانة شوية">
    <h1 class="display-4 fw-normal">Winy Winnyy</h1>
    <p class="lead fw-normal">Time spending</p>
    <h5 class="counter" style="color: red; padding: 10px; "></h5>
    <p class="lead fw-normal">Win a Promo code</p>
  </div>
  <div class="container">
    <ul class="list-group list-group-flush">
      <li class="list-group-item">No time to waste</li>
      <li class="list-group-item">بسرعة الحق العرض الجبار</li>
      <li class="list-group-item">علبة التونة ب 50ج</li>
      <li class="list-group-item">التلاتة منها ب ج148</li>
      <li class="list-group-item">متوفر حالياً بالاسواق</li>
    </ul>
  </div>
</div>

<div class="container">

  <div class="position-relative text-center">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
      <form action="<?php $_SERVER['PHP_SELF'] ?>" method="POST">
        <h3>بياناتك لو سمحت يعني </h3>
        <div class="mb-3">
          <label for="InputFirstName" class="form-label">الاسم الاول</label>
          <input type="text" name="first_name" value="<?php echo $firstName ?>" class="form-control" id="InputFirstName">
          <div class="form-text error"> <?php echo $errors['firstNameError'] ?> </div>
        </div>
        <div class="mb-3">
          <label for="InputLastName" class="form-label">الاسم الثاني</label>
          <input type="text" name="last_name" value="<?php echo $lastName ?>" class="form-control" id="InputLastName">
          <div class="form-text error"> <?php echo $errors['lastNameError'] ?> </div>
        </div>
        <div class="mb-3">
          <label for="InputEmail1" class="form-label">البريد الالكترونييي</label>
          <input type="text" name="email" value="<?php echo $email ?>" class="form-control" id="InputEmail1">
          <div class="form-text error"> <?php echo $errors['email'] ?> </div>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">ارسال البيانات</button>
      </form>
    </div>
  </div>

  <div class="loader-con">
    <div id="loader">
      <canvas id="circularLoader" width="200" height="200"></canvas>
    </div>
  </div>
  <!-- Button trigger modal -->
  <div class="d-grid gap-2 col-6 mx-auto my-5">
    <button id="winner" type="button" class="btn btn-primary"> ومن سعيد الحظ معانا..؟</button>
  </div>
  <!-- Modal -->
  <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <?php foreach ($users as $user): ?>
            <h5 class="modal-title" id="modalLabel">مبروك عليك التونة العنيدة ياخويااااااااا</h5>
          <?php endforeach ?>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php echo $user['firstName'] . " " . $user['lastName']; ?>
        </div>
        <div class="modal-footer closer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>


  <?php include_once "./layout/footer.php"; ?>