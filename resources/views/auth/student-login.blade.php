@extends('layouts.app')

@section('title', 'Đăng nhập Học sinh - English Smart Class THCS')

@section('content')
<div class="auth-wrapper">
  <div class="auth-shell">
    <div class="auth-hero">
      <div>
        <div class="auth-hero-badge">
          <span>✨</span>
          <span>Luyện phát âm AI • THCS Khối 6 - 9</span>
        </div>
        <h2 class="auth-hero-title">Luyện đọc Tiếng Anh chuẩn xác mỗi ngày</h2>
        <p class="auth-hero-desc">
          Luyện phát âm Từ vựng &amp; Đoạn văn theo SGK Global Success, chấm điểm tự động bằng AI và kết nối trực tiếp với giáo viên.
        </p>

        <div class="auth-features">
          <div class="auth-feature-item">
            <div class="auth-feature-icon">🎙️</div>
            <div>
              <strong>Chấm phát âm AI từng từ</strong>
              <span>Phát hiện lỗi âm đuôi -s/-es, -ed và tô màu trực quan.</span>
            </div>
          </div>
          <div class="auth-feature-item">
            <div class="auth-feature-icon">🎧</div>
            <div>
              <strong>Nghe mẫu &amp; Ghi âm trực tuyến</strong>
              <span>Nghe giọng chuẩn tốc độ thường hoặc chậm 0.75x.</span>
            </div>
          </div>
        </div>
      </div>

      <div class="auth-hero-footer">
        English Smart Class THCS • Chủ đề tài: Trần Thị Ánh Minh
      </div>
    </div>

    <div class="auth-card">
      <div class="auth-logo">
        <div class="auth-logo-icon">🎒</div>
        <div>
          <h1 style="font-size: 1.22rem; font-weight: 800; color: var(--text-main);">Cổng đăng nhập Học sinh</h1>
          <div style="font-size: 0.78rem; color: var(--text-muted);">English Smart Class THCS • Khối 6-9</div>
        </div>
      </div>

      @if(session('error'))
        <div class="alert alert-danger" style="margin-top: 12px; margin-bottom: 0;">
          <span>⚠️</span>
          <span>{{ session('error') }}</span>
        </div>
      @endif
      @if(session('success'))
        <div class="alert alert-success" style="margin-top: 12px; margin-bottom: 0;">
          <span>✅</span>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      <div style="margin: 14px 0;">
        <span class="badge badge-purple">🎒 Học sinh THCS (Khối 6-9)</span>
      </div>

      <form action="{{ route('login.student') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">Mã học sinh / Tên đăng nhập</label>
          <input type="text" id="stu-login-user" name="username" value="{{ old('username') }}" class="form-control" placeholder="Ví dụ: minhan6a1" required autocomplete="username" />
        </div>
        <div class="form-group">
          <label class="form-label">Mật khẩu</label>
          <input type="password" id="stu-login-pass" name="password" class="form-control" placeholder="Nhập mật khẩu..." required autocomplete="current-password" />
        </div>
        <button type="submit" class="btn btn-primary btn-block" style="min-height: 46px; margin-top: 4px;">
          🚀 Đăng nhập Vào Lớp Học
        </button>
      </form>

      <div style="text-align:center; margin-top:18px; padding-top:14px; border-top:1px solid var(--border);">
        <a href="{{ route('login.teacher') }}" style="font-size:0.86rem; font-weight:600; color:var(--primary); text-decoration:none;">
          👩‍🏫 Bạn là giáo viên? Vào cổng Giáo viên →
        </a>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  function fillStudent(username, password) {
    document.getElementById('stu-login-user').value = username;
    document.getElementById('stu-login-pass').value = password;
  }
</script>
@endpush
@endsection
