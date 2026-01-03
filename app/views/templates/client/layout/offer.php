        <!-- Products Offer Start -->
        <div class="container-fluid bg-light py-5">
            <div class="container">
                <div class="row g-4">
                    <?php
                    if (!empty($dataProduct)):
                    $count = 0; 
                    foreach ($dataProduct as $key=>$value):
                        $count++;
                    ?>
                    <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.2s">
                        <a href="#" class="d-flex align-items-center justify-content-between border bg-white rounded p-4">
                            <div>
                                <p class="text-muted mb-3">Lựa chọn tốt cho bạn</p>
                                <h3 class="text-primary"><?= $value['TenSanPham'] ?></h3>
                                <h1 class="display-3 text-secondary mb-0">40% <span class="text-primary fw-normal">Off</span></h1>
                            </div>
                            <img width="300px" src="<?php echo _WEB_ROOT ?>/app/views/templates/client/img/<?= $value['URL'] ?>" class="img-fluid" alt="">
                        </a>
                    </div>

                    <?php

                        if($count == 2){
                            break;
                        }
                        endforeach; 
                    endif;
                    ?>
                </div>
            </div>
        </div>
        <!-- Products Offer End -->