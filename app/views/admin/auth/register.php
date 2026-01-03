<div class="row">
    <div class="col-6"style="margin: 22px auto;">
        <h2 class="text-center text-uppercase ">Đăng ký tài khoản</h2>
            <?= (!empty($msg))?$msg:false ?>
            <form action="<?= _WEB_ROOT ?>/admin/xu-ly-dang-ky.html" method="post">
            <div class="form-group">
                <label for="">Họ và tên</label>
                <input class="form-control" type="text" name="fullname" id="" value="<?php // echo oldData($old, 'fullname')?>" placeholder="Họ và tên...">
                <?php // echo from_error('fullname', $error, '<span class="error">', '</span>'); ?>
            </div>

            <div class="form-group">
                <label for="">Email</label>
                <input class="form-control" type="text" name="email" id="" value="<?php // echo oldData($old, 'email')?>" placeholder="Địa chỉ email...">
                <?php // echo from_error('email', $error, '<span class="error">', '</span>'); ?>
            </div>

            <div class="form-group">
                <label for="">Số điện thoại</label>
                <input class="form-control" type="text" name="phone" id="" value="<?php // echo oldData($old, 'phone')?>" placeholder="Số điện thoại...">
                <?php // echo from_error('phone', $error, '<span class="error">', '</span>'); ?>
            </div>

            <div class="form-group">
                <label for="">Mật khẩu</label>
                <input class="form-control" type="password" name="password" id="" placeholder="Mật khẩu...">
                <?php // echo from_error('password', $error, '<span class="error">', '</span>'); ?>
            </div>

            <div class="form-group">
                <label for="">Nhập lại mật khẩu</label>
                <input class="form-control" type="password" name="confirm-password" id="" placeholder="Nhập lại mật khẩu...">
                <?php // echo from_error('cofirm-password', $error, '<span class="error">', '</span>'); ?>
            </div>


            <button type="submit" class="btn btn-block btn-primary">Đăng ký</button>
            <hr/>
            <p class="text-center"><a href="<?= _WEB_ROOT ?>/admin/dang-nhap.html">Đăng nhập hệ thống</a></p>            
        </form>
    </div>
</div>
