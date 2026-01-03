<?php 
require_once _DIR_ROOT.'/app/views/templates/client/layout/breadcrumb.php';
require_once _DIR_ROOT.'/app/views/templates/client/layout/searvices.php'; //check lại template để bỏ phần thừa 

?>
<!-- Contacts Start -->
        <div class="container-fluid contact py-5">
            <div class="container py-5">
                <div class="p-5 bg-light rounded">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 900px;">
                                <h4 class="text-primary border-bottom border-primary border-2 d-inline-block pb-2">Liên hệ với chúng tôi</h4>
                                
                                <p class="mb-5 fs-5 text-dark">Chúng tôi luôn sẵn sàng hỗ trợ bạn!</p>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <h5 class="text-primary wow fadeInUp" data-wow-delay="0.1s">Kết nối ngay</h5>
                            <h1 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.3s">Gửi tin nhắn của bạn</h1>
                            <?= (!empty($msg))?$msg:false ?>
                            <p class="mb-4 wow fadeInUp" data-wow-delay="0.5s">Góp ý shop nhaaaa.</p>
                            <form action="<?=  _WEB_ROOT ?>/xu-ly-lien-he.html" method="post">
                                <div class="row g-4 wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="col-lg-12 col-xl-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="name" name="name" placeholder="Họ tên của bạn">
                                            <label for="name">Họ tên của bạn</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-xl-6">
                                        <div class="form-floating">
                                            <input type="email" class="form-control" id="email" name="email" placeholder="Email của bạn">
                                            <label for="email">Email của bạn</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-floating">
                                            <input type="phone" class="form-control" id="phone" name="phone" placeholder="Số điện thoại">
                                            <label for="phone">Số điện thoại</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control" name="content" placeholder="Nhập tin nhắn tại đây" id="message" style="height: 160px"></textarea>
                                            <label for="message">Nội dung</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button class="btn btn-primary w-100 py-3">Gửi</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-5 wow fadeInUp" data-wow-delay="0.2s">
                            <div class="h-100 rounded">
                                <iframe class="rounded w-100" 
                                style="height: 100%;" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.3526811271304!2d106.63880237508879!3d10.78427698936497!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752fe7efcecbd5%3A0xb4734cea965dd333!2zVHLGsOG7nW5nIMSQ4bqhaSBo4buNYyBWxINuIEhp4bq_bg!5e0!3m2!1svi!2s!4v1759923902341!5m2!1svi!2s" 
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- Contact End -->