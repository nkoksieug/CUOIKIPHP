<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Tạo Hoạt động Mới</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow" style="max-width: 800px; margin: 0 auto;">
            <div class="card-header bg-primary text-white">
                <h4>Thêm Hoạt động Mới</h4>
            </div>
            <div class="card-body">
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('admin.activities.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label>Tên hoạt động <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>Bắt đầu <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="start_time" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Kết thúc <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="end_time" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Hạn đăng ký <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="registration_deadline" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Loại hoạt động</label>
                            <select name="type" class="form-select" id="activityType">
                                <option value="PUBLIC">Công khai (Public)</option>
                                <option value="PRIVATE">Riêng tư (Chỉ Khoa mình)</option>
                                <option value="PROTECTED">Xét duyệt (Protected)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Số lượng Slot</label>
                            <input type="number" name="max_slots" class="form-control" value="100">
                        </div>
                    </div>

                    <div class="mb-3" id="criteriaSection" style="display:none;">
                        <label>Tiêu chí xét duyệt (Cho Protected)</label>
                        <input type="text" name="criteria_description" class="form-control" placeholder="VD: Điểm TB > 8.0, Đã tham gia 2 hoạt động...">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Điểm cộng</label>
                            <input type="number" name="score_points" class="form-control" value="5">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Điểm phạt (nếu vắng)</label>
                            <input type="number" name="penalty_points" class="form-control" value="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Mô tả chi tiết</label>
                        <textarea name="description" class="form-control" rows="4"></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Quay lại</a>
                        <button type="submit" class="btn btn-primary">Lưu hoạt động</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Script đơn giản để hiện ô tiêu chí khi chọn Protected
        const typeSelect = document.getElementById('activityType');
        const criteriaSection = document.getElementById('criteriaSection');

        typeSelect.addEventListener('change', function() {
            if (this.value === 'PROTECTED') {
                criteriaSection.style.display = 'block';
            } else {
                criteriaSection.style.display = 'none';
            }
        });
    </script>
</body>
</html>