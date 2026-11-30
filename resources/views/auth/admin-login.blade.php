@extends('layouts.app')

@section('title', 'Đăng nhập Quản trị viên - English Smart Class THCS')

@section('content')
<div class="auth-wrapper">
  <div class="auth-shell" style="max-width: 460px; grid-template-columns: 1fr;">
    <div class="auth-card">
      <div class="auth-logo">
        <div class="auth-logo-icon">🛡️</div>
        <div>
          <h1 style="font-size: 1.25rem; font-weight: 800; color: var(--text-main);">Cổng Quản trị viên</h1>
          <div style="font-size: 0.8rem; color: var(--text-muted);">Tạo tài khoản và phân quyền giáo viên</div>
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

      <form action="{{ route('login.admin.submit') }}" method="POST" style="margin-top: 18px;">
        @csrf
        <input type="hidden" name="expected_role" value="admin">
        <div class="form-group">
          <label class="form-label">Tên đăng nhập quản trị</label>
          <input type="text" name="username" value="{{ old('username') }}" class="form-control" placeholder="admin" required autocomplete="username">
        </div>
        <div class="form-group">
          <label class="form-label">Mật khẩu</label>
          <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu..." required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-primary btn-block" style="min-height: 46px;">
          Đăng nhập Quản trị
        </button>
      </form>

      <div style="margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--border); text-align: center; font-size: 0.84rem;">
        <a href="{{ route('login.teacher') }}" style="color: var(--primary); font-weight: 600; text-decoration: none;">← Quay lại cổng Giáo viên</a>
      </div>
    </div>
  </div>
</div>
@endsection
