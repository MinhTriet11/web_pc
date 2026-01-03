
 <!-- Form Đăng ký -->
    <div id="" class="auth-card ">
      <h4>Đăng ký</h4>
      <?= (!empty($msg))?$msg:false ?>
      <form method="post" action="xu-ly-dang-ky.html">
        <div class="mb-3">
          <label class="form-label">Họ và tên</label>
          <input type="text" name="fullname" class="form-control" placeholder="Họ và tên" >
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" placeholder="Email của bạn" >
        </div>
        <div class="mb-3">
          <label class="form-label">Số điện thoại</label>
          <input type="text" name="phone" class="form-control" placeholder="Email của bạn" >
        </div>
        <div class="mb-3">
          <label class="form-label">Mật khẩu</label>
          <input type="password" name="password" class="form-control" placeholder="Tạo mật khẩu" >
        </div>
        <div class="mb-3">
          <label class="form-label">Xác nhận mật khẩu</label>
          <input type="password" name="confirm-password" class="form-control" placeholder="Nhập lại mật khẩu" >
        </div>
        <button type="submit" class="btn btn-orange w-100">Đăng ký</button>
      </form>
      <div class="switch-link">
        Đã có tài khoản? <a href="dang-nhap.html" >Đăng nhập</a>
      </div>
    </div>
</div>