<?php require_once _DIR_ROOT . '/app/views/templates/client/layout/breadcrumb.php'; ?>
<div class="container py-5">
  <h2 class="mb-4 text-center">Tài khoản của tôi</h2>

  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card p-4 mb-4">
        <h5 class="mb-3">Thông tin tài khoản</h5>
        <form method="post" action="">
          <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="fullname" class="form-control" value="<?= isset($user['HoTen']) ? htmlspecialchars($user['HoTen']) : '' ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= isset($user['Email']) ? htmlspecialchars($user['Email']) : '' ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="<?= isset($user['SoDienThoai']) ? htmlspecialchars($user['SoDienThoai']) : '' ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <input type="text" name="address" class="form-control" value="<?= isset($user['DiaChi']) ? htmlspecialchars($user['DiaChi']) : '' ?>">
          </div>
          <hr>
          <p class="text-muted">Đổi mật khẩu (để trống nếu không muốn thay đổi)</p>
          <div class="mb-3">
            <label class="form-label">Mật khẩu mới</label>
            <input type="password" name="new_password" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Xác nhận mật khẩu mới</label>
            <input type="password" name="confirm_password" class="form-control">
          </div>
          <div class="d-flex justify-content-between">
            <div>
              <button type="submit" name="update_account" class="btn btn-primary">Cập nhật</button>
            </div>
            <button type="button" class="btn btn-secondary" onclick="history.back();">Quay lại</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<script>
document.addEventListener('DOMContentLoaded', function(){
  const form = document.querySelector('form[method="post"]');
  if(!form) return;
  form.addEventListener('submit', function(e){
    const newPass = form.querySelector('input[name="new_password"]');
    const confirmPass = form.querySelector('input[name="confirm_password"]');
    if(newPass && newPass.value){
      if(!confirmPass || newPass.value !== confirmPass.value){
        e.preventDefault();
        alert('Mật khẩu xác nhận không khớp.');
        return false;
      }
    }
  });
});
</script>
</div>
