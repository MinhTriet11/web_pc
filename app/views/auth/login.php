
    <!-- Form Đăng nhập -->
    <div id="login-form" class="auth-card">
      <h4>Đăng nhập</h4>
      <?= (!empty($msg))?$msg:false ?>
      <form method="post" action="xu-ly-dang-nhap.html">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" placeholder="Nhập email của bạn" >
        </div>
        <div class="mb-3">
          <label class="form-label">Mật khẩu</label>
          <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu" >
        </div>
        <div class="d-flex justify-content-between mb-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="rememberMe">
            <label class="form-check-label" for="rememberMe">Ghi nhớ đăng nhập</label>
          </div>
          <a href="#" class="text-muted">Quên mật khẩu?</a>
        </div>
        <button type="submit" class="btn btn-orange w-100">Đăng nhập</button>
      </form>
      <div class="social-login">
        <button class="btn btn-facebook">
          <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" width="20"> Đăng nhập với Facebook
        </button>
        <button class="btn btn-google">
          <img src="https://cdn-icons-png.flaticon.com/512/300/300221.png" width="20"> Đăng nhập với Google
        </button>
      </div>
      <div class="switch-link">
        Chưa có tài khoản? <a href="<?= _WEB_ROOT ?>/dang-ky.html">Đăng ký</a>
      </div>
    </div>