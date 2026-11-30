<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'English Smart Class THCS')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=4" />
</head>
<body>
  @auth
    <header class="app-header">
      <div class="header-inner">
        <a class="brand" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isTeacher() ? route('teacher.dashboard') : route('student.dashboard')) }}">
          <div class="brand-icon">🎙️</div>
          <div class="brand-text">
            <div class="brand-title">English Smart Class</div>
            <div class="brand-subtitle">Luyện phát âm AI THCS • Trần Thị Ánh Minh</div>
          </div>
        </a>

        <div class="user-bar">
          @if(session('impersonator_teacher_id'))
            <form action="{{ route('impersonate.leave') }}" method="POST" style="display:inline;">
              @csrf
              <button type="submit" class="btn btn-primary btn-sm">⬅ GV</button>
            </form>
          @endif

          @if(auth()->user()->isAdmin())
            <div class="user-pill">
              <span class="user-avatar">🛡️</span>
              <span class="user-pill-name">{{ auth()->user()->name }}</span>
              <span class="badge badge-purple">Admin</span>
            </div>
          @elseif(auth()->user()->isTeacher())
            <div class="user-pill">
              <span class="user-avatar">👩‍🏫</span>
              <span class="user-pill-name">{{ auth()->user()->name }}</span>
              <span class="badge badge-blue">GV</span>
            </div>
          @else
            <div class="user-pill">
              <span class="user-avatar">🎒</span>
              <span class="user-pill-name">{{ auth()->user()->name }}</span>
              <span class="badge badge-purple">{{ auth()->user()->schoolClass->name ?? 'HS' }}</span>
            </div>
          @endif

          <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm" title="Đăng xuất">Thoát</button>
          </form>
        </div>
      </div>
    </header>

    <main class="app-container">
      @if(session('success'))
        <div class="alert alert-success">
          <span>✅</span>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger">
          <span>⚠️</span>
          <span>{{ session('error') }}</span>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger" style="flex-direction: column; gap: 6px;">
          <strong>⚠️ Vui lòng kiểm tra lại:</strong>
          <ul style="margin-left: 18px; font-weight: 500; font-size: 0.84rem;">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </main>
  @else
    @yield('content')
  @endauth

  <!-- Modal dùng chung -->
  <div id="app-modal" class="modal-backdrop hidden" onclick="if(event.target === this) closeAppModal()">
    <div id="app-modal-body" class="modal-content"></div>
  </div>

  <!-- Toast thông báo -->
  <div id="toast-container" class="toast-container"></div>

  <script src="{{ asset('js/speech-grader.js') }}"></script>
  <script>
    function showToast(message, type = 'info') {
      const container = document.getElementById('toast-container');
      if (!container) return;
      const toast = document.createElement('div');
      toast.className = 'toast';
      const icon = type === 'success' ? '✅' : type === 'error' ? '⚠️' : '💡';
      toast.innerHTML = `<span>${icon}</span><span>${escapeHtml(message)}</span>`;
      container.appendChild(toast);
      setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 250);
      }, 3200);
    }

    function escapeHtml(str) {
      return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function closeAppModal() {
      const modal = document.getElementById('app-modal');
      if (modal) modal.classList.add('hidden');
    }

    // Tự động đồng bộ CSRF token khi chuyển tab hoặc mở lại trang để tránh lỗi 419 Page Expired
    async function refreshCsrfToken() {
      try {
        const res = await fetch('{{ route('csrf.token') }}', {
          credentials: 'same-origin',
          headers: { 'Accept': 'application/json' },
          cache: 'no-store'
        });
        if (!res.ok) return;
        const data = await res.json();
        if (!data || !data.token) return;
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) meta.setAttribute('content', data.token);
        document.querySelectorAll('input[name="_token"]').forEach(el => {
          el.value = data.token;
        });
      } catch (_) {}
    }

    window.addEventListener('focus', refreshCsrfToken);
    window.addEventListener('pageshow', (e) => { if (e.persisted) refreshCsrfToken(); });
    document.addEventListener('visibilitychange', () => {
      if (document.visibilityState === 'visible') refreshCsrfToken();
    });
  </script>
  @stack('scripts')
</body>
</html>
