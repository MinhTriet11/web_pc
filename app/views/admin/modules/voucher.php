
<div class="container py-4">
  <div class="card shadow-sm p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <button class="btn btn-primary btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addVoucherModal">
        <i class="bi bi-plus-circle"></i> Thêm voucher mới
      </button>
      <form class="d-flex" style="gap:8px;">
        <input type="text" class="form-control form-control-sm" placeholder="Nhập từ khóa cần tìm...">
        <button class="btn btn-primary btn-sm rounded-pill">Tìm kiếm</button>
      </form>
    </div>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle text-center mb-0">
        <thead class="table-light">
          <tr>
            <th>STT</th>
            <th>Mã voucher</th>
            <th>Tên voucher</th>
            <th>Giảm giá (%)</th>
            <th>Số lượt sử dụng</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>SALE10</td>
            <td>Giảm 10% toàn bộ sản phẩm</td>
            <td>10</td>
            <td>50</td>
            <td><span class="badge bg-success">Còn lượt</span></td>
            <td>
              <button class="btn btn-warning btn-sm rounded-pill me-1" data-bs-toggle="modal" data-bs-target="#editVoucherModal"><i class="bi bi-pencil-square"></i> Sửa</button>
              <button class="btn btn-danger btn-sm rounded-pill"><i class="bi bi-trash"></i> Xóa</button>
            </td>
          </tr>
          <tr>
            <td>2</td>
            <td>FREESHIP</td>
            <td>Miễn phí vận chuyển cho đơn từ 200k</td>
            <td>0</td>
            <td>0</td>
            <td><span class="badge bg-danger">Hết lượt</span></td>
            <td>
              <button class="btn btn-warning btn-sm rounded-pill me-1" data-bs-toggle="modal" data-bs-target="#editVoucherModal"><i class="bi bi-pencil-square"></i> Sửa</button>
              <button class="btn btn-danger btn-sm rounded-pill"><i class="bi bi-trash"></i> Xóa</button>
            </td>
          </tr>
          <tr>
            <td>3</td>
            <td>NEW20</td>
            <td>Ưu đãi 20% cho khách hàng mới</td>
            <td>20</td>
            <td>10</td>
            <td><span class="badge bg-success">Còn lượt</span></td>
            <td>
              <button class="btn btn-warning btn-sm rounded-pill me-1" data-bs-toggle="modal" data-bs-target="#editVoucherModal"><i class="bi bi-pencil-square"></i> Sửa</button>
              <button class="btn btn-danger btn-sm rounded-pill"><i class="bi bi-trash"></i> Xóa</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal thêm voucher -->
  <div class="modal fade" id="addVoucherModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Thêm voucher mới</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
        </div>
        <div class="modal-body">
          <form id="addVoucherForm">
            <div class="mb-3">
              <label class="form-label">Mã voucher</label>
              <input type="text" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Tên voucher</label>
              <input type="text" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Giảm giá (%)</label>
              <input type="number" class="form-control" min="0" max="100" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Số lượt sử dụng</label>
              <input type="number" class="form-control" min="0" required>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
          <button type="button" class="btn btn-primary">Lưu</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal sửa voucher -->
  <div class="modal fade" id="editVoucherModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Chỉnh sửa voucher</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
        </div>
        <div class="modal-body">
          <form id="editVoucherForm">
            <div class="mb-3">
              <label class="form-label">Mã voucher</label>
              <input type="text" class="form-control" value="SALE10">
            </div>
            <div class="mb-3">
              <label class="form-label">Tên voucher</label>
              <input type="text" class="form-control" value="Giảm 10% toàn bộ sản phẩm">
            </div>
            <div class="mb-3">
              <label class="form-label">Giảm giá (%)</label>
              <input type="number" class="form-control" value="10">
            </div>
            <div class="mb-3">
              <label class="form-label">Số lượt sử dụng</label>
              <input type="number" class="form-control" value="50">
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
          <button type="button" class="btn btn-success">Cập nhật</button>
        </div>
      </div>
    </div>
  </div>
</div>


