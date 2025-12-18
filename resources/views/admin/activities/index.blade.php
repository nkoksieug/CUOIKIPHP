<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Quản lý Hoạt động</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">ADMIN DASHBOARD</a>
            <div class="d-flex text-white">
                Xin chào, {{ Auth::user()->full_name }}
                <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-light ms-3">Đăng xuất</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Danh sách Hoạt động</h3>
            <a href="{{ route('admin.activities.create') }}" class="btn btn-success">+ Tạo Hoạt Động</a>
        </div>

        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

        <div class="card shadow">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Tên hoạt động</th>
                            <th>Thời gian</th>
                            <th>Loại</th>
                            <th>Slot</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activities as $act)
                        <td>
                            @if($act->status == 'APPROVED')
                                <span class="badge bg-success">Đã duyệt</span>
                            @elseif($act->status == 'PENDING')
                                <span class="badge bg-warning text-dark">⏳ Chờ duyệt</span>
                            @else
                                <span class="badge bg-secondary">{{ $act->status }}</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-1">
                                @if(Auth::user()->role == 2 && $act->status == 'PENDING')
                                    <form action="{{ route('admin.activities.approve', $act->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Duyệt bài này">✅ Duyệt</button>
                                    </form>
                                @endif

                                <a href="{{ route('admin.activities.participants', $act->id) }}" class="btn btn-sm btn-info text-white">
                                    DS Sinh viên ({{ $act->participations_count ?? 0 }})
                                </a>

                                <form action="{{ route('admin.activities.delete', $act->id) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn xóa?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Xóa</button>
                                </form>
                            </div>
                        </td>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>