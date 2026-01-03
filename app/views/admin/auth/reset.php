
        <div class="row text-left">
            <div class="col-6" style="margin: 22px auto;">
                <h3 class="text-center text-uppercase"> Đặt lại mật khẩu </h3>
                <?php // getMsg($msg, $msgType); ?>
        <form action="" method="post">
            <div class="form-group">
                <label for="">Mật khẩu mới</label>
                <input type="password" name="password" id="" class="form-control" placeholder="Địa chỉ email...">
                <?php // echo from_error('password', $errors, '<span class="error">', '</span>'); ?>
            </div>

            <div class="form-group">
                <label for="">Xác nhận mật khẩu mới</label>
                <input type="password" name="confirm_password" id="" class="form-control" placeholder="Mật khẩu...">
                <?php // echo from_error('confirm_password', $errors, '<span class="error">', '</span>'); ?>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Xác nhận</button>
            <hr>
            <p class="text-center"><a href="<?= _WEB_ROOT ?>/admin/dang-nhap.html">Đăng nhập</a></p>
            <p class="text-center"><a href="<?= _WEB_ROOT ?>/admin/dang-ky.html">Đăng ký tài khoản</a></p>
            <input type="hidden" name="token" value="<?php // echo $token; ?> ">
        </form>
    </div>
</div>


