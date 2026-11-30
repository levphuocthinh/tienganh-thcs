@extends('layouts.app')

@section('title', 'Quản trị tài khoản - English Smart Class THCS')

@section('content')
<div class="stats-grid" style="grid-template-columns: repeat(2, 1fr);">
  <div class="stat-card">
    <div class="stat-icon badge-blue">👩‍🏫</div>
    <div>
      <div class="stat-value">{{ $teachers->count() }} GV</div>
      <div class="stat-label">Tài khoản Giáo viên</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon badge-purple">🎒</div>
    <div>
      <div class="stat-value">{{ $studentCount }} HS</div>
      <div class="stat-label">Học sinh đang hoạt động</div>
    </div>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <div class="card-title">👩‍🏫 Tạo tài khoản Giáo viên mới</div>
    </div>
    <form action="{{ route('admin.teachers.store') }}" method="POST">
      @csrf
      <div class="form-group">
        <label class="form-label">Họ và tên Giáo viên *</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="VD: Trần Thị Ánh Minh" required>
      </div>
      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label">Tên đăng nhập *</label>
          <input type="text" name="username" value="{{ old('username') }}" class="form-control" placeholder="VD: minhtta" required>
        </div>
        <div class="form-group">
          <label class="form-label">Mật khẩu *</label>
          <input type="text" name="password" value="{{ old('password', '123456') }}" class="form-control" minlength="6" required>
        </div>
      </div>
      <label class="checkbox-item" style="background: var(--surface-2); border: 1px solid var(--border); margin-bottom: 16px;">
        <input type="checkbox" name="can_manage_students" value="1" checked>
        <span>Cho phép giáo viên tạo và xóa tài khoản học sinh</span>
      </label>
      <button type="submit" class="btn btn-primary btn-block">✅ Tạo tài khoản Giáo viên</button>
    </form>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="card-title">📋 Danh sách Giáo viên ({{ $teachers->count() }})</div>
    </div>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Giáo viên</th>
            <th>Quyền quản lý HS</th>
            <th>Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @foreach($teachers as $teacher)
            <tr>
              <td data-label="Giáo viên">
                <div>
                  <strong>{{ $teacher->name }}</strong>
                  <div style="margin-top: 2px;">TK: <code>{{ $teacher->username }}</code> • MK: <code>{{ $teacher->plain_password ?? '***' }}</code></div>
                </div>
              </td>
              <td data-label="Quyền tạo HS">
                <form action="{{ route('admin.teachers.permission', $teacher) }}" method="POST">
                  @csrf
                  <label style="display:inline-flex; gap:6px; align-items:center; cursor:pointer; font-size:0.84rem; font-weight:600;">
                    <input type="checkbox" name="can_manage_students" value="1" {{ $teacher->can_manage_students ? 'checked' : '' }} onchange="this.form.submit()">
                    <span class="badge {{ $teacher->can_manage_students ? 'badge-green' : 'badge-gray' }}">
                      {{ $teacher->can_manage_students ? 'Được phép' : 'Bị khóa' }}
                    </span>
                  </label>
                </form>
              </td>
              <td data-label="Thao tác">
                <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST" onsubmit="return confirm('Xóa tài khoản giáo viên này?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
