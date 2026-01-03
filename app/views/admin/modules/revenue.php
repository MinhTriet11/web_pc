
<div class="container py-5">
    <h2 class="mb-4 text-center">Quản lý doanh thu</h2>
    <div class="card mb-4 p-4">
        <form class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="date"  class="form-label">Từ ngày</label>
                <input type="date" max="<?= date('Y-m-d') ?>" class="form-control" id="date" name="dateTo">
            </div>
            <div class="col-md-4">
                <label for="date" class="form-label">Đến ngày</label>
                <input type="date" max="<?= date('Y-m-d') ?>" class="form-control" id="date" name="dateFrom">
            </div>
            <div class="col-md-4">
                <label for="year" class="form-label">Chọn năm</label>
                <select class="form-select" id="year" name="year">
                    <option value="">--Năm--</option>
                    <?php for($i=0; $i<5; $i++): ?>
                    <option value="2025"><?= date('Y')-$i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-primary w-100">Thống kê</button>
            </div>
        </form>
    </div>
    <div class="row mb-4">
        <div class="col-md-6">
            <?php if (!empty($dataDate)):

                $total = 0;
                foreach ($dataDate as $value) {
                    $total += $value['Tong'];
                }
            ?>

                <div class="card p-3 mb-4">
                    <h5 class="mb-3">Doanh thu theo ngày</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Ngày</th>
                                <th>Doanh thu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($_GET['dateTo']))  ?> đến <?= date('d/m/Y', strtotime($_GET['dateFrom'])) ?></td>
                                <td><?= number_format($total, 0, ',', '.') . ' ₫' ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php
            elseif (!empty($dataYear)):

            ?>
                <div class="card p-3">
                    <h5 class="mb-3">Doanh thu theo năm</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Năm</th>
                                <th>Doanh thu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?= $_GET['year'] ?></td>
                                <?php
                                $total = 0;
                                foreach ($dataYear as $value) {
                                    $total += $value['Tong'];
                                }
                                ?>
                                <td><?= number_format($total, 0, ',', '.') . ' ₫' ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php endif; 
            
            $checkUser = false;
            if (!empty($queryUser)){
                foreach($queryUser as $value):
                        if($value['DonHoanTat']!=0 || $value['DonHuy']!=0):
                            $checkUser = true;
                        endif;
                endforeach;
            }
            if ($checkUser):
            ?>
            <div class="card p-3">
                <h5 class="mb-3">Thống kê khách hàng</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Tên</th>
                            <th>Số điện thoại</th>
                            <th>Đơn hoàn tất</th>
                            <th>Đơn đã hủy</th>
                        </tr>
                    </thead>
                    <?php 
                    foreach ($queryUser as $value):
                        if($value['DonHoanTat']!=0 || $value['DonHuy']!=0):
                    ?>
                    <tbody>
                        <td><?= $value['HoTen'] ?></td>
                        <td><?= $value['SoDienThoai'] ?></td>
                        <td class="text-center"><span class="badge bg-success"><?= $value['DonHoanTat'] ?></span></td>
                        <td class="text-center"><span class="badge bg-danger"><?= $value['DonHuy'] ?></span></td>
                    </tbody>
                    <?php 
                        endif;
                    endforeach; ?>
                </table>
            </div>
            <?php endif; ?>
        </div>
        

        <div class="col-md-6">
            <?php if (!empty($dataDate) || (!empty($dataYear))): ?>

            <?php
            $arrBestProduct = '';

            if (!empty($dataDate)){
                $arrBestProduct = $dataDate;
            }else{
                $arrBestProduct = $dataYear;
            }
            //tim so luọng cao nhat, Trả về mảng 1 chiều chứa giá trị của cột TongSoLuong sau đó max lấy giá trị cao nhất
            $maxQty = max(array_column($arrBestProduct, 'TongSoLuong'));

            //array_filter loc mang giu lai gia tri thoa dieu kien

            /**
             * fn($item) => $item['TongSoLuong'] == $maxQty
             * function($item) {
             *  return $item['TongSoLuong'] == $maxQty;
             *}
             */
            $topSelling = array_filter($arrBestProduct, fn($item) => $item['TongSoLuong'] == $maxQty);
            ?>
            <div class="card p-3 mb-4">
                <h5 class="mb-3">Sản phẩm bán chạy</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Hình ảnh</th>
                            <th>Tên sản phẩm</th>
                            <th>Số lượng bán</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topSelling as $value): ?>
                            <tr>
                                <td><img src="<?= _WEB_ROOT ?>/app/views/templates/client/img/<?= $value['URL'] ?>" alt="iPad Mini" width="50"></td>
                                <td><?= $value['TenSanPham'] ?></td>
                                <td><?= $value['TongSoLuong'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; 
            if (!empty($queryOrder)):
            ?>

            <div class="card p-3">
                <h5 class="mb-3">Thống kê đơn hàng</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Tình trạng</th>
                            <th>Số lượng đơn</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        
                            if(!empty($queryOrder)):
                                foreach($queryOrder as $value): 
                        ?>
                        <tr>
                            <td><span class="badge bg-success">Hoàn tất</span></td>
                            <td><?= $value['DonHoanTat'] ?></td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-danger">Đã hủy</span></td>
                            <td><?= $value['DonHuy'] ?></td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-warning text-dark">Đang giao</span></td>
                            <td><?= $value['DonGiao'] ?></td>
                        </tr>
                        <?php endforeach; 
                        endif;
                        ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>