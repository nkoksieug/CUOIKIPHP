<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .badge-public { background-color: #198754; } /* Xanh lá */
        .badge-private { background-color: #dc3545; } /* Đỏ */
        .badge-protected { background-color: #ffc107; color: black; } /* Vàng */
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">SV-ACTIVITY</a>
            <div class="d-flex text-white align-items-center">
                <span class="me-3">Xin chào, {{ Auth::user()->full_name }} ({{ Auth::user()->username }})</span>
                <span class="badge bg-warning text-dark me-3">Điểm: {{ Auth::user()->total_score }}</span>
                <a href="{{ route('logout') }}" class="btn btn-sm btn-light text-primary">Đăng xuất</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <h3 class="mb-3">Danh sách hoạt động sắp tới</h3>

        <div class="row">
            @foreach($activities as $activity)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            @if($activity->type == 'PUBLIC')
                                <span class="badge badge-public">Công khai</span>
                            @elseif($activity->type == 'PRIVATE')
                                <span class="badge badge-private">Riêng tư ({{ $activity->unit->code ?? 'Khoa' }})</span>
                            @else
                                <span class="badge badge-protected">Xét duyệt</span>
                            @endif
                            
                            <span class="text-muted small">+{{ $activity->score_points }} điểm</span>
                        </div>
                        
                        <div class="card-body">
                            <h5 class="card-title">{{ $activity->title }}</h5>
                            <p class="card-text text-muted small">{{ Str::limit($activity->description, 80) }}</p>
                            
                            <ul class="list-unstyled small">
                                <li><strong>📅 Bắt đầu:</strong> {{ $activity->start_time->format('d/m/Y H:i') }}</li>
                                <li><strong>⏳ Kết thúc:</strong> {{ $activity->end_time->format('d/m/Y H:i') }}</li>
                                <li><strong>⚠️ Hạn đăng ký:</strong> {{ $activity->registration_deadline->format('d/m/Y H:i') }}</li>
                                <li><strong>👥 Slot:</strong> {{ $activity->participations_count }}/{{ $activity->max_slots }}</li>
                            </ul>

                            @php
                                // Kiểm tra xem user đã đăng ký chưa để hiển thị nút
                                $isRegistered = $activity->participations->contains('user_id', Auth::id());
                                $isFull = $activity->participations_count >= $activity->max_slots;
                                $isExpired = now()->greaterThan($activity->registration_deadline);
                            @endphp

                            <div class="d-grid gap-2">
                                @if($isRegistered)
                                    <button class="btn btn-secondary" disabled>✅ Đã đăng ký</button>
                                @elseif($isExpired)
                                    <button class="btn btn-secondary" disabled>🚫 Hết hạn đăng ký</button>
                                @elseif($isFull)
                                    <button class="btn btn-danger" disabled>❌ Hết chỗ</button>
                                @else
                                    <form action="{{ route('activity.register', $activity->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-primary w-100">Đăng ký ngay</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        
                        @if($activity->type == 'PROTECTED')
                            <div class="card-footer bg-white text-warning small">
                                <i class="bi bi-info-circle"></i> Yêu cầu: {{ $activity->criteria_description }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>