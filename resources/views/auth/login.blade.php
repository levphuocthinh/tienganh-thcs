@extends('layouts.app')

@section('title', 'Đăng nhập - English Smart Class THCS')

@section('content')
<div class="auth-wrapper">
  <div class="auth-shell">
    <!-- Left Hero Panel (Desktop) -->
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
          <div class="auth-feature-item">
            <div class="auth-feature-icon">🏆</div>
            <div>
              <strong>Bảng vàng thi đua lớp học</strong>
              <span>Điểm hệ 10 &amp; phần trăm kèm lời phê từ thầy cô.</span>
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
          <h1 style="font-size: 1.2rem; font-weight: 800; color: var(--text-main);">English Smart Class</h1>
          <div style="font-size: 0.78rem; color: var(--text-muted);">Hệ thống luyện phát âm AI THCS (Khối 6-9)</div>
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

      <div class="role-tabs">
        <button type="button" id="tab-btn-student" class="role-tab active" onclick="switchLoginRole('student')">
          🎒 Học sinh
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
            <input type="text" id="stu-login-user" name="username" value="{{ old('username') }}" class="form-control" placeholder="VD: minhan6a1, hoangnam7a2..." required autocomplete="username" />
          </div>
          <div class="form-group">
            <label class="form-label">Mật khẩu</label>
            <input type="password" id="stu-login-pass" name="password" class="form-control" placeholder="Nhập mật khẩu..." required autocomplete="current-password" />
          </div>
          <button type="submit" class="btn btn-primary btn-block" style="min-height: 46px; margin-top: 4px;">
            🚀 Vào Lớp Học Ngay
          </button>
        </form>

        @if($sampleStudents->count() > 0)
          <div class="sample-accounts-box">
            <div style="font-size: 0.78rem; font-weight: 700; color: var(--text-secondary); margin-bottom: 8px;">
              💡 Chạm để điền nhanh tài khoản mẫu:
            </div>
            <div class="sample-grid">
              @foreach($sampleStudents as $stu)
                <button type="button" class="sample-chip"
                  onclick="fillStudent('{{ $stu->username }}', '{{ $stu->plain_password ?? '123' }}')">
                  <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">👤 {{ $stu->name }}</span>
                  <code>{{ $stu->username }}</code>
                </button>
              @endforeach
            </div>
          </div>
        @endif
      </div>

      <!-- Form Giáo viên -->
      <div id="panel-teacher" class="hidden">
        <div style="text-align: center; padding: 6px 0;">
          <p style="font-size: 0.86rem; color: var(--text-muted); margin-bottom: 16px; line-height: 1.6;">
            Dành cho Giáo viên quản lý lớp học, kho Từ vựng &amp; Đoạn văn, giao bài và chấm điểm phát âm của học sinh.
          </p>

          <a href="{{ route('auth.google') }}" class="btn btn-google">
            <svg width="20" height="20" viewBox="0 0 48 48">
              <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
              <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
              <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
              <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>
            <span>Đăng nhập Giáo viên</span>
          </a>

          @if($googleConfigured)
            <div style="margin-top: 14px;">
              <span class="badge badge-green">☁️ Đã bật Google OAuth</span>
            </div>
          @else
            <div class="callout-note" style="margin-top: 14px; text-align: left; margin-bottom: 0;">
              <strong>⚡ Vào nhanh:</strong> Bấm nút trên để vào thẳng trang Quản trị Giáo viên.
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
