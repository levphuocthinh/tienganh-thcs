@extends('layouts.app')

@section('title', 'Đăng nhập - English Smart Class THCS')

@section('content')
<div class="auth-wrapper">
  <div class="auth-shell">
    <!-- Left Hero Panel -->
    <div class="auth-hero">
      <div>
        <div class="auth-hero-badge">
          <span>✨</span>
          <span>Nền tảng Luyện phát âm AI • THCS Khối 6 - 9</span>
        </div>
        <h2 class="auth-hero-title">Luyện đọc Tiếng Anh chuẩn xác mỗi ngày</h2>
        <p class="auth-hero-desc">
          Hệ thống hỗ trợ học sinh cấp 2 luyện phát âm Từ vựng &amp; Đoạn văn theo SGK Global Success, chấm điểm tự động bằng AI và kết nối trực tiếp với giáo viên bộ môn.
        </p>

        <div class="auth-features">
          <div class="auth-feature-item">
            <div class="auth-feature-icon">🎙️</div>
            <div>
              <strong>Chấm phát âm AI từng từ</strong>
              <span>Phát hiện lỗi âm đuôi -s/-es, -ed và tô màu trực quan ngay khi đọc xong.</span>
            </div>
          </div>
          <div class="auth-feature-item">
            <div class="auth-feature-icon">🎧</div>
            <div>
              <strong>Nghe mẫu &amp; Ghi âm gửi giáo viên</strong>
              <span>Nghe giọng đọc chuẩn tốc độ thường hoặc chậm 0.75x, lưu bản thu âm trực tuyến.</span>
            </div>
          </div>
          <div class="auth-feature-item">
            <div class="auth-feature-icon">🏆</div>
            <div>
              <strong>Bảng vàng thi đua lớp học</strong>
              <span>Quy đổi điểm song song thang 10 &amp; phần trăm, nhận lời phê trực tiếp từ thầy cô.</span>
            </div>
          </div>
        </div>
      </div>

      <div class="auth-hero-footer">
        English Smart Class THCS • Chủ đề tài: Trần Thị Ánh Minh
      </div>
    </div>

    <!-- Right Login Form -->
    <div class="auth-card">
      <div class="auth-logo">
        <div class="auth-logo-icon">🎙️</div>
        <div>
          <h1 style="font-size: 1.3rem; font-weight: 800; color: var(--text-main); letter-spacing: -0.02em;">Đăng nhập hệ thống</h1>
          <div style="font-size: 0.83rem; color: var(--text-muted);">Chọn vai trò Học sinh hoặc Giáo viên để bắt đầu</div>
        </div>
      </div>

      @if(session('error'))
        <div class="alert alert-danger" style="margin-top: 14px; margin-bottom: 0; padding: 11px 14px; font-size: 0.85rem;">
          <span>⚠️</span>
          <span>{{ session('error') }}</span>
        </div>
      @endif
      @if(session('success'))
        <div class="alert alert-success" style="margin-top: 14px; margin-bottom: 0; padding: 11px 14px; font-size: 0.85rem;">
          <span>✅</span>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      <div class="role-tabs">
        <button type="button" id="tab-btn-student" class="role-tab active" onclick="switchLoginRole('student')">
          🎒 Học sinh (Khối 6-9)
        </button>
        <button type="button" id="tab-btn-teacher" class="role-tab" onclick="switchLoginRole('teacher')">
          👩‍🏫 Giáo viên
        </button>
      </div>

      <!-- Form Học sinh -->
      <div id="panel-student">
        <form action="{{ route('login.student') }}" method="POST">
          @csrf
          <div class="form-group">
            <label class="form-label">Mã học sinh / Tên đăng nhập</label>
            <input type="text" id="stu-login-user" name="username" value="{{ old('username') }}" class="form-control" placeholder="Ví dụ: minhan6a1, hoangnam7a2, ducanh9a1..." required autocomplete="username" />
          </div>
          <div class="form-group">
            <label class="form-label">Mật khẩu</label>
            <input type="password" id="stu-login-pass" name="password" class="form-control" placeholder="Nhập mật khẩu được thầy cô cấp..." required autocomplete="current-password" />
          </div>
          <button type="submit" class="btn btn-primary" style="width: 100%; padding: 13px; margin-top: 6px; font-size: 0.95rem;">
            🚀 Đăng nhập vào lớp học
          </button>
        </form>

        @if($sampleStudents->count() > 0)
          <div class="sample-accounts-box">
            <div style="font-weight: 700; color: var(--text-secondary); margin-bottom: 8px;">
              💡 Tài khoản Học sinh mẫu (Bấm để điền nhanh):
            </div>
            <div style="display: flex; flex-wrap: wrap; gap: 7px;">
              @foreach($sampleStudents as $stu)
                <button type="button" class="sample-chip"
                  onclick="fillStudent('{{ $stu->username }}', '{{ $stu->plain_password ?? '123' }}')">
                  <span>👤 {{ $stu->name }}</span>
                  @if($stu->schoolClass)
                    <span style="color: var(--primary); font-weight: 700;">K{{ $stu->schoolClass->grade }}</span>
                  @endif
                  <code>{{ $stu->username }}</code>
                </button>
              @endforeach
            </div>
          </div>
        @endif
      </div>

      <!-- Form Giáo viên (Google OAuth via Laravel Socialite) -->
      <div id="panel-teacher" class="hidden">
        <div style="text-align: center; padding: 8px 0 12px;">
          <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 20px; line-height: 1.65;">
            Giáo viên Tiếng Anh THCS đăng nhập bằng <strong>Tài khoản Google</strong> để quản lý danh sách lớp Khối 6–9, soạn kho Từ vựng &amp; Đoạn văn, giao bài tập và chấm điểm bản thu âm của học sinh.
          </p>

          <a href="{{ route('auth.google') }}" class="btn btn-google">
            <svg width="20" height="20" viewBox="0 0 48 48">
              <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
              <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
              <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
              <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>
            <span>Đăng nhập Giáo viên bằng Google</span>
          </a>

          @if($googleConfigured)
            <div style="margin-top: 16px;">
              <span class="badge badge-green">☁️ Đã kích hoạt Google OAuth</span>
            </div>
          @else
            <div class="callout-note" style="margin-top: 18px; text-align: left;">
              <strong>⚡ Chế độ Truy cập nhanh:</strong> Bạn có thể bấm nút Google ở trên để vào thẳng trang Quản trị Giáo viên ngay bây giờ.
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  function switchLoginRole(role) {
    document.getElementById('tab-btn-student').classList.toggle('active', role === 'student');
    document.getElementById('tab-btn-teacher').classList.toggle('active', role === 'teacher');
    document.getElementById('panel-student').classList.toggle('hidden', role !== 'student');
    document.getElementById('panel-teacher').classList.toggle('hidden', role !== 'teacher');
  }

  function fillStudent(username, password) {
    document.getElementById('stu-login-user').value = username;
    document.getElementById('stu-login-pass').value = password;
  }
</script>
@endpush
@endsection
