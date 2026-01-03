<div class="row">
    <div class="col-6" style="margin: 22px auto;">
        <h3 class="text-center text-uppercase"> Đăng nhập hệ thống </h3>
        <?php //getMsg($msg, $msg_type); ?>
        <form action="<?= _WEB_ROOT ?>/admin/xu-ly-dang-nhap.html" method="post">
            <?= (!empty($msg))?$msg:false ?>
            <div class="form-group">
                <label for="">Email</label>
                <input type="email" name="email" id="" class="form-control" placeholder="Địa chỉ email...">
            </div>
            <div class="form-group">
                <label for="">Mật khẩu</label>
                <input type="password" name="password" id="" class="form-control" placeholder="Mật khẩu...">
            </div>

            <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
            <hr>
            <p class="text-center"><a href="<?= _WEB_ROOT ?>/admin/quen-mat-khau.html">Quên mật khẩu</a></p>
            <p class="text-center"><a href="<?= _WEB_ROOT ?>/admin/dang-ky.html">Đăng ký tài khoản</a></p>   
        </form>
    </div>
</div>
