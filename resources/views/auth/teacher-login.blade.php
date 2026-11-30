@extends('layouts.app')

@section('title', 'Đăng nhập Giáo viên - English Smart Class THCS')

@section('content')
<div class="auth-wrapper">
  <div class="auth-shell" style="max-width: 460px; grid-template-columns: 1fr;">
    <div class="auth-card">
      <div class="auth-logo">
        <div class="auth-logo-icon">👩‍🏫</div>
        <div>
          <h1 style="font-size: 1.25rem; font-weight: 800; color: var(--text-main);">Cổng đăng nhập Giáo viên</h1>
          <div style="font-size: 0.8rem; color: var(--text-muted);">Quản lý lớp, tài khoản và bài tập THCS</div>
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

      <form action="{{ route('login.teacher.submit') }}" method="POST" style="margin-top: 18px;">
        @csrf
        <input type="hidden" name="expected_role" value="teacher">
        <div class="form-group">
          <label class="form-label">Tên đăng nhập Giáo viên</label>
          <input type="text" name="username" value="{{ old('username') }}" class="form-control" placeholder="Ví dụ: teacher, minhtta..." required autocomplete="username">
        </div>
        <div class="form-group">
          <label class="form-label">Mật khẩu</label>
          <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu..." required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-primary btn-block" style="min-height: 46px;">
          Đăng nhập Giáo viên
        </button>
      </form>

      <div style="margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; font-size: 0.84rem;">
        <a href="{{ route('login') }}" style="color: var(--primary); font-weight: 600; text-decoration: none;">← Cổng Học sinh</a>
        <a href="{{ route('login.admin') }}" style="color: var(--text-muted); text-decoration: none;">🛡️ Quản trị viên</a>
      </div>
    </div>
  </div>
</div>
@endsection
