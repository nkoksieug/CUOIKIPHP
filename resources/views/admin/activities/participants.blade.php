<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Danh sách tham gia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-2">&larr; Quay lại</a>
                <h4>Danh sách tham gia: <span class="text-primary">{{ $activity->title }}</span></h4>
                <small class="text-muted">
                    Slot: {{ $participations->where('status', '!=', 'CANCELLED')->count() }} / {{ $activity->max_slots }}
                </small>
            </div>
        </div>

        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

        <div class="card shadow">
            <div class="card-body">
                <table class="table table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>MSSV</th>
                            <th>Họ và tên</th>
                            <th>Khoa/Đơn vị</th>
                            <th>Thời gian ĐK</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($participations as $p)
                        <tr>
                            <td>{{ $p->user->username }}</td>
                            <td>{{ $p->user->full_name }}</td>
                            <td>{{ $p->user->unit->code ?? 'N/A' }}</td>
                            <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($p->status == 'PENDING_APPROVAL')
                                    <span class="badge bg-warning text-dark">Chờ duyệt</span>
                                @elseif($p->status == 'REGISTERED')
                                    <span class="badge bg-success">Đã duyệt (Tham gia)</span>
                                @elseif($p->status == 'CANCELLED')
                                    <span class="badge bg-danger">Đã hủy/Từ chối</span>
                                @elseif($p->status == 'COMPLETED')
                                    <span class="badge bg-primary">Đã hoàn thành</span>
                                @else
                                    <span class="badge bg-secondary">{{ $p->status }}</span>
                                @endif
                            </td>
                            <td>
                                @if($p->status == 'PENDING_APPROVAL')
                                    <form action="{{ route('admin.participants.update', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="REGISTERED">
                                        <button class="btn btn-sm btn-success">✅ Duyệt</button>
                                    </form>
                                    
                                    <form action="{{ route('admin.participants.update', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="CANCELLED">
                                        <button class="btn btn-sm btn-outline-danger">Từ chối</button>
                                    </form>
                                @endif

                                @if($p->status == 'REGISTERED')
                                    <form action="{{ route('admin.participants.update', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Muốn hủy đăng ký của bạn này?');">
                                        @csrf
                                        <input type="hidden" name="status" value="CANCELLED">
                                        <button class="btn btn-sm btn-danger">Hủy ĐK</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Chưa có sinh viên nào đăng ký.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>