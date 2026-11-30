@extends('layouts.app')

@section('title', 'Quản trị Giáo viên THCS - English Smart Class')

@php
  if (!function_exists('renderScoreBadgePhp')) {
      function renderScoreBadgePhp($score) {
          $s = (int) $score;
          $s10 = number_format($s / 10, 1);
          if ($s >= 85) return '<span class="badge badge-green">🌟 ' . $s10 . 'đ (' . $s . '%)</span>';
          if ($s >= 70) return '<span class="badge badge-blue">👍 ' . $s10 . 'đ (' . $s . '%)</span>';
          if ($s >= 50) return '<span class="badge badge-yellow">⚡ ' . $s10 . 'đ (' . $s . '%)</span>';
          return '<span class="badge badge-red">❗ ' . $s10 . 'đ (' . $s . '%)</span>';
      }
  }
@endphp

@section('content')
  <!-- Thanh điều hướng 6 mục của Giáo viên (Top bar trên PC, Bottom bar trên Điện thoại) -->
  <nav class="nav-tabs">
    <a class="nav-tab {{ $tab === 'dashboard' ? 'active' : '' }}" href="{{ route('teacher.dashboard', ['tab' => 'dashboard']) }}">
      <span class="nav-tab-icon">📊</span>
      <span>Tổng quan</span>
    </a>
    <a class="nav-tab {{ $tab === 'accounts' ? 'active' : '' }}" href="{{ route('teacher.dashboard', ['tab' => 'accounts']) }}">
      <span class="nav-tab-icon">👥</span>
      <span>Lớp &amp; HS</span>
      <span class="nav-tab-count">{{ $students->count() }}</span>
    </a>
    <a class="nav-tab {{ $tab === 'vocab' ? 'active' : '' }}" href="{{ route('teacher.dashboard', ['tab' => 'vocab']) }}">
      <span class="nav-tab-icon">📘</span>
      <span>Từ vựng</span>
      <span class="nav-tab-count">{{ $allVocabSets->count() }}</span>
    </a>
    <a class="nav-tab {{ $tab === 'passages' ? 'active' : '' }}" href="{{ route('teacher.dashboard', ['tab' => 'passages']) }}">
      <span class="nav-tab-icon">📖</span>
      <span>Đoạn văn</span>
      <span class="nav-tab-count">{{ $allPassages->count() }}</span>
    </a>
    <a class="nav-tab {{ $tab === 'assignments' ? 'active' : '' }}" href="{{ route('teacher.dashboard', ['tab' => 'assignments']) }}">
      <span class="nav-tab-icon">🎯</span>
      <span>Giao bài</span>
      <span class="nav-tab-count">{{ $assignments->count() }}</span>
    </a>
    <a class="nav-tab {{ $tab === 'submissions' ? 'active' : '' }}" href="{{ route('teacher.dashboard', ['tab' => 'submissions']) }}">
      <span class="nav-tab-icon">🏆</span>
      <span>Chấm điểm</span>
      <span class="nav-tab-count">{{ $allSubmissionsCount }}</span>
    </a>
  </nav>

  {{-- ================= TAB 1: TỔNG QUAN ================= --}}
  @if($tab === 'dashboard')
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon badge-blue">👥</div>
        <div>
          <div class="stat-value">{{ $students->count() }} HS</div>
          <div class="stat-label">{{ $classes->count() }} Lớp học</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon badge-purple">📘</div>
        <div>
          <div class="stat-value">{{ $allVocabSets->count() }} Unit</div>
          <div class="stat-label">Bộ Từ vựng</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon badge-yellow">📖</div>
        <div>
          <div class="stat-value">{{ $allPassages->count() }} Bài</div>
          <div class="stat-label">Đoạn văn đọc</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon badge-green">🎙️</div>
        <div>
          <div class="stat-value">{{ number_format($avgScore / 10, 1) }}đ</div>
          <div class="stat-label">TB {{ $allSubmissionsCount }} bài nộp</div>
        </div>
      </div>
    </div>

    <div class="grid-2">
      <div class="card">
        <div class="card-header">
          <div class="card-title">🚀 Thao tác Nhanh cho Giáo viên</div>
        </div>
        <div class="quick-actions-grid">
          <a class="btn btn-outline" href="{{ route('teacher.dashboard', ['tab' => 'accounts']) }}">➕ Cấp TK Học sinh</a>
          <a class="btn btn-outline" href="{{ route('teacher.dashboard', ['tab' => 'vocab']) }}">➕ Soạn Từ vựng</a>
          <a class="btn btn-outline" href="{{ route('teacher.dashboard', ['tab' => 'passages']) }}">➕ Soạn Đoạn văn</a>
          <a class="btn btn-primary" href="{{ route('teacher.dashboard', ['tab' => 'assignments']) }}">🎯 Giao bài mới</a>
        </div>
        <div class="callout-note" style="margin-top: 16px; margin-bottom: 0; background: var(--surface-2); color: var(--text-secondary);">
          <strong>🎓 Tính năng hệ thống Luyện đọc AI THCS:</strong>
          <ul style="margin-left: 16px; margin-top: 6px; line-height: 1.65; font-size: 0.82rem;">
            <li><strong>Đồng bộ đám mây:</strong> Quản lý Lớp học, Học sinh, Kho Từ vựng, Đoạn văn &amp; File thu âm trực tuyến.</li>
            <li><strong>Nhắc lỗi phát âm tự động:</strong> Phát hiện lỗi thiếu âm đuôi <code>-s/-es</code> hoặc <code>-ed</code>.</li>
            <li><strong>Chấm điểm kép:</strong> Tự động quy đổi Thang điểm 10 và Tỷ lệ chính xác (%).</li>
          </ul>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-title">🔔 Bài đọc Mới Gửi về</div>
          <a class="btn btn-outline btn-sm" href="{{ route('teacher.dashboard', ['tab' => 'submissions']) }}">Tất cả</a>
        </div>
        @if($submissions->isEmpty())
          <p style="color: var(--text-muted); font-size: 0.88rem; text-align: center; padding: 20px 0;">Chưa có bài nộp nào.</p>
        @else
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Học sinh</th>
                  <th>Bài đọc</th>
                  <th>Điểm AI</th>
                  <th>Chi tiết</th>
                </tr>
              </thead>
              <tbody>
                @foreach($submissions->take(5) as $sub)
                  <tr>
                    <td data-label="Học sinh"><strong>{{ $sub->student->name ?? 'Học sinh' }}</strong></td>
                    <td data-label="Bài đọc">{{ $sub->content_title }}</td>
                    <td data-label="Điểm AI">{!! renderScoreBadgePhp($sub->score) !!}</td>
                    <td data-label="Thao tác">
                      <button type="button" class="btn btn-outline btn-sm" onclick="openSubmissionModal({{ $sub->id }})">
                        🎧 Xem &amp; Chấm
                      </button>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>

  {{-- ================= TAB 2: QUẢN LÝ LỚP & TÀI KHOẢN HS ================= --}}
  @elseif($tab === 'accounts')
    <div class="grid-2">
      <div>
        <div class="card">
          <div class="card-header">
            <div class="card-title">🏫 1. Quản lý Lớp học (Khối 6-9)</div>
          </div>
          <form action="{{ route('teacher.classes.store') }}" method="POST" class="class-create-form">
            @csrf
            <select name="grade" class="form-control">
              <option value="6">Khối 6</option>
              <option value="7">Khối 7</option>
              <option value="8">Khối 8</option>
              <option value="9">Khối 9</option>
            </select>
            <input type="text" name="name" class="form-control" placeholder="Tên lớp (VD: Lớp 6A2)" required />
            <input type="text" name="description" class="form-control" placeholder="Mô tả ngắn..." />
            <button type="submit" class="btn btn-primary">➕ Thêm lớp</button>
          </form>

          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Khối</th>
                  <th>Tên Lớp</th>
                  <th>Sĩ số</th>
                  <th>Thao tác</th>
                </tr>
              </thead>
              <tbody>
                @foreach($classes as $cls)
                  <tr>
                    <td data-label="Khối"><span class="badge badge-purple">Khối {{ $cls->grade }}</span></td>
                    <td data-label="Tên Lớp">
                      <strong>{{ $cls->name }}</strong>
                      @if($cls->description)
                        <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $cls->description }}</div>
                      @endif
                    </td>
                    <td data-label="Sĩ số"><span class="badge badge-blue">{{ $cls->students_count }} HS</span></td>
                    <td data-label="Thao tác">
                      <form action="{{ route('teacher.classes.destroy', $cls) }}" method="POST" onsubmit="return confirm('Xóa lớp học này?')">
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

        @if($canManageStudents)
        <div class="card">
          <div class="card-header">
            <div class="card-title">👤 2. Cấp Tài khoản Mới cho Học sinh</div>
          </div>
          <form action="{{ route('teacher.students.store') }}" method="POST">
            @csrf
            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Họ và tên Học sinh *</label>
                <input type="text" id="student-name" name="name" value="{{ old('name') }}" class="form-control" placeholder="VD: Nguyễn Minh Khôi" required />
              </div>
              <div class="form-group">
                <label class="form-label">Thuộc Lớp *</label>
                <select name="school_class_id" class="form-control" required>
                  @foreach($classes as $cls)
                    <option value="{{ $cls->id }}" {{ (string) old('school_class_id') === (string) $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Tên đăng nhập (Mã HS)</label>
                <div style="display:flex; gap:6px;">
                  <input type="text" id="student-username" name="username" value="{{ old('username') }}" class="form-control" placeholder="Tự động nếu để trống" />
                  <button type="button" class="btn btn-outline" style="white-space:nowrap;" onclick="generateStudentUsername()">⚡ Tạo mã</button>
                </div>
              </div>
              <div class="form-group">
                <label class="form-label">Mật khẩu</label>
                <input type="text" name="password" value="{{ old('password', '123') }}" class="form-control" minlength="3" maxlength="60" />
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Ghi chú</label>
              <input type="text" name="note" value="{{ old('note') }}" class="form-control" placeholder="Ghi chú học lực hoặc SĐT phụ huynh..." />
            </div>
            <button type="submit" class="btn btn-primary btn-block">
              ✅ Tạo Tài khoản Học sinh
            </button>
          </form>
        </div>
        @else
        <div class="card">
          <div class="card-header"><div class="card-title">🔒 Quản lý tài khoản học sinh</div></div>
          <p style="color:var(--text-muted); font-size:0.88rem;">Tài khoản của bạn chưa được Admin cấp quyền tạo hoặc xóa tài khoản học sinh.</p>
        </div>
        @endif
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-title">📋 Danh sách Học sinh ({{ $students->count() }})</div>
        </div>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Họ tên &amp; Lớp</th>
                <th>Tài khoản / MK</th>
                <th>Hành động</th>
              </tr>
            </thead>
            <tbody>
              @foreach($students as $stu)
                <tr>
                  <td data-label="Học sinh">
                    <div>
                      <strong>{{ $stu->name }}</strong>
                      <div style="margin-top: 2px;">
                        <span class="badge badge-gray">{{ $stu->schoolClass->name ?? 'Chưa xếp lớp' }}</span>
                      </div>
                      @if($stu->note)
                        <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 3px;">{{ $stu->note }}</div>
                      @endif
                    </div>
                  </td>
                  <td data-label="Đăng nhập">
                    <div>
                      <div>TK: <code>{{ $stu->username }}</code></div>
                      <div>MK: <code>{{ $stu->plain_password ?? '***' }}</code></div>
                    </div>
                  </td>
                  <td data-label="Thao tác">
                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                      <button type="button" class="btn btn-outline btn-sm"
                        onclick="copyCredentials('{{ addslashes($stu->name) }}', '{{ $stu->username }}', '{{ $stu->plain_password ?? '123' }}')">
                        📋 Copy
                      </button>
                      <form action="{{ route('teacher.students.impersonate', $stu) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm" title="Xem dưới góc nhìn học sinh">
                          👁️ Vào thử
                        </button>
                      </form>
                      @if($canManageStudents)
                      <form action="{{ route('teacher.students.destroy', $stu) }}" method="POST" style="display:inline;" onsubmit="return confirm('Xóa tài khoản học sinh này?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                      </form>
                      @endif
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

  {{-- ================= TAB 3: KHO TỪ VỰNG KHỐI 6-9 ================= --}}
  @elseif($tab === 'vocab')
    <div class="grid-2">
      <div class="card">
        <div class="card-header">
          <div class="card-title">➕ Soạn Bộ Từ vựng Mới</div>
        </div>
        <form action="{{ route('teacher.vocab.store') }}" method="POST">
          @csrf
          <div class="form-group">
            <label class="form-label">Tiêu đề Unit / Chủ đề *</label>
            <input type="text" name="title" class="form-control" placeholder="VD: Tiếng Anh 7 - Unit 3: Community Service" required />
          </div>
          <div class="form-row-2">
            <div class="form-group">
              <label class="form-label">Khối lớp *</label>
              <select name="level" class="form-control">
                <option value="Khối 6 (Global Success)">Khối 6 (Global Success)</option>
                <option value="Khối 7 (Global Success)">Khối 7 (Global Success)</option>
                <option value="Khối 8 (Global Success)">Khối 8 (Global Success)</option>
                <option value="Khối 9 (Ôn thi vào 10)">Khối 9 (Ôn thi vào 10)</option>
                <option value="Đội tuyển HSG THCS">Đội tuyển HSG THCS</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Ghi chú</label>
              <input type="text" name="description" class="form-control" placeholder="Từ vựng trọng tâm..." />
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">
              Danh sách Từ (Mỗi dòng: <code>Từ | IPA | Nghĩa TV | Câu ví dụ</code>) *
            </label>
            <textarea name="bulk_words" class="form-control" rows="6" placeholder="volunteer | /ˌvɑːlənˈtɪr/ | (n/v) tình nguyện viên | Many students volunteer to clean the park.&#10;donate | /ˈdoʊneɪt/ | (v) quyên góp | We donated books to poor children." required></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-block">💾 Lưu Bộ Từ vựng</button>
        </form>
      </div>

      <div>
        <div style="margin-bottom: 12px; display: flex; gap: 6px; flex-wrap: wrap; align-items: center;">
          @foreach(['all' => 'Tất cả', 'Khối 6' => 'Khối 6', 'Khối 7' => 'Khối 7', 'Khối 8' => 'Khối 8', 'Khối 9' => 'Khối 9'] as $gVal => $gLabel)
            <a class="btn btn-sm {{ $gradeFilter === $gVal ? 'btn-primary' : 'btn-outline' }}"
              href="{{ route('teacher.dashboard', ['tab' => 'vocab', 'grade' => $gVal]) }}">
              {{ $gLabel }}
            </a>
          @endforeach
        </div>

        @foreach($vocabSets as $set)
          <div class="card">
            <div class="card-header">
              <div>
                <span class="badge badge-purple">{{ $set->level }}</span>
                <h3 style="font-size: 1rem; margin-top: 4px;">{{ $set->title }}</h3>
                @if($set->description)
                  <p style="font-size: 0.8rem; color: var(--text-muted);">{{ $set->description }}</p>
                @endif
              </div>
              <div style="display: flex; gap: 6px;">
                <a class="btn btn-outline btn-sm" href="{{ route('teacher.dashboard', ['tab' => 'assignments']) }}">🎯 Giao bài</a>
                <form action="{{ route('teacher.vocab.destroy', $set) }}" method="POST" onsubmit="return confirm('Xóa bộ từ vựng này?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                </form>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th>Từ &amp; IPA</th>
                    <th>Nghĩa TV</th>
                    <th>Câu ví dụ</th>
                    <th>Nghe</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($set->words as $w)
                    <tr>
                      <td data-label="Từ vựng">
                        <div>
                          <strong style="color: var(--primary);">{{ $w->word }}</strong>
                          @if($w->ipa)
                            <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $w->ipa }}</div>
                          @endif
                        </div>
                      </td>
                      <td data-label="Nghĩa TV">{{ $w->meaning }}</td>
                      <td data-label="Ví dụ" style="font-size: 0.8rem; font-style: italic;">{{ $w->example }}</td>
                      <td data-label="Phát âm">
                        <button type="button" class="btn btn-outline btn-sm" onclick="window.speechGrader.speakText('{{ addslashes($w->word) }}')">
                          🔊 Nghe
                        </button>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        @endforeach
      </div>
    </div>

  {{-- ================= TAB 4: KHO ĐOẠN VĂN KHỐI 6-9 ================= --}}
  @elseif($tab === 'passages')
    <div class="grid-2">
      <div class="card">
        <div class="card-header">
          <div class="card-title">➕ Thêm Đoạn văn Luyện đọc</div>
        </div>
        <form action="{{ route('teacher.passages.store') }}" method="POST">
          @csrf
          <div class="form-group">
            <label class="form-label">Tiêu đề Đoạn văn *</label>
            <input type="text" name="title" class="form-control" placeholder="VD: [Khối 7] A Visit to the Temple of Literature" required />
          </div>
          <div class="form-row-2">
            <div class="form-group">
              <label class="form-label">Khối lớp *</label>
              <select name="level" class="form-control">
                <option value="Khối 6 (Global Success)">Khối 6 (Global Success)</option>
                <option value="Khối 7 (Global Success)">Khối 7 (Global Success)</option>
                <option value="Khối 8 (Global Success)">Khối 8 (Global Success)</option>
                <option value="Khối 9 (Ôn thi vào 10)">Khối 9 (Ôn thi vào 10)</option>
                <option value="Đội tuyển HSG THCS">Đội tuyển HSG THCS</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Từ trọng tâm / âm đuôi</label>
              <input type="text" name="focus_words" class="form-control" placeholder="VD: historic, founded, students..." />
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Nội dung Tiếng Anh *</label>
            <textarea name="content" class="form-control" rows="5" placeholder="Nhập đoạn văn tiếng Anh..." required></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Dịch nghĩa Tiếng Việt</label>
            <textarea name="translation" class="form-control" rows="3" placeholder="Nhập bản dịch tiếng Việt..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-block">💾 Lưu Đoạn văn</button>
        </form>
      </div>

      <div>
        <div style="margin-bottom: 12px; display: flex; gap: 6px; flex-wrap: wrap; align-items: center;">
          @foreach(['all' => 'Tất cả', 'Khối 6' => 'Khối 6', 'Khối 7' => 'Khối 7', 'Khối 8' => 'Khối 8', 'Khối 9' => 'Khối 9'] as $gVal => $gLabel)
            <a class="btn btn-sm {{ $gradeFilter === $gVal ? 'btn-primary' : 'btn-outline' }}"
              href="{{ route('teacher.dashboard', ['tab' => 'passages', 'grade' => $gVal]) }}">
              {{ $gLabel }}
            </a>
          @endforeach
        </div>

        @foreach($passages as $p)
          <div class="card">
            <div class="card-header">
              <div>
                <span class="badge badge-yellow">{{ $p->level }}</span>
                <h3 style="font-size: 1rem; margin-top: 4px;">{{ $p->title }}</h3>
              </div>
              <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                <button type="button" class="btn btn-outline btn-sm" onclick="window.speechGrader.speakText({{ json_encode($p->content) }})">
                  🔊 Nghe mẫu
                </button>
                <a class="btn btn-outline btn-sm" href="{{ route('teacher.dashboard', ['tab' => 'assignments']) }}">🎯 Giao bài</a>
                <form action="{{ route('teacher.passages.destroy', $p) }}" method="POST" onsubmit="return confirm('Xóa đoạn văn này?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                </form>
              </div>
            </div>
            <div style="padding: 13px; background: var(--surface-2); border-radius: 11px; font-size: 0.92rem; line-height: 1.7; border: 1px solid var(--border);">
              {{ $p->content }}
            </div>
            @if($p->translation)
              <div style="margin-top: 9px; font-size: 0.82rem; color: var(--text-muted);">
                <strong>Dịch nghĩa:</strong> {{ $p->translation }}
              </div>
            @endif
            @if($p->focus_words)
              <div style="margin-top: 8px; font-size: 0.8rem;">
                <strong>Từ trọng tâm:</strong> <span class="badge badge-blue">{{ $p->focus_words }}</span>
              </div>
            @endif
          </div>
        @endforeach
      </div>
    </div>

  {{-- ================= TAB 5: PHÂN QUYỀN GIAO BÀI ================= --}}
  @elseif($tab === 'assignments')
    <div class="grid-2">
      <div class="card">
        <div class="card-header">
          <div class="card-title">🎯 Giao Bài Tập Mới cho Học sinh</div>
        </div>
        <form action="{{ route('teacher.assignments.store') }}" method="POST">
          @csrf
          <div class="form-group">
            <label class="form-label">Tên Bài giao *</label>
            <input type="text" name="title" class="form-control" placeholder="VD: [Lớp 7A2] Bài tập Unit 2 - Đọc đoạn văn" required />
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label class="form-label">Loại nội dung *</label>
              <select id="assign-content-type" name="content_type" class="form-control" onchange="toggleAssignContentBox()">
                <option value="vocab">📘 Bài Từ vựng</option>
                <option value="passage">📖 Bài Đoạn văn</option>
              </select>
            </div>
            <div class="form-group" id="box-select-vocab">
              <label class="form-label">Chọn Bộ Từ vựng *</label>
              <select name="vocab_set_id" class="form-control">
                @foreach($allVocabSets as $v)
                  <option value="{{ $v->id }}">{{ $v->title }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group hidden" id="box-select-passage">
              <label class="form-label">Chọn Bài Đoạn văn *</label>
              <select name="passage_id" class="form-control">
                @foreach($allPassages as $p)
                  <option value="{{ $p->id }}">{{ $p->title }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Hình thức Giao bài *</label>
            <select id="assign-target-type" name="target_type" class="form-control" onchange="toggleAssignTargetBox()">
              <option value="class">🏫 Giao cho cả Lớp học</option>
              <option value="students">👤 Giao riêng từng Học sinh</option>
            </select>
          </div>

          <div id="assign-target-class-box" class="form-group">
            <label class="form-label">Chọn Lớp nhận bài *</label>
            <select name="school_class_id" class="form-control">
              @foreach($classes as $cls)
                <option value="{{ $cls->id }}">{{ $cls->name }}</option>
              @endforeach
            </select>
          </div>

          <div id="assign-target-students-box" class="form-group hidden">
            <label class="form-label">Chọn các Học sinh nhận bài *</label>
            <div class="checkbox-list">
              @foreach($students as $stu)
                <label class="checkbox-item">
                  <input type="checkbox" name="student_ids[]" value="{{ $stu->id }}" />
                  <span><strong>{{ $stu->name }}</strong> (<code>{{ $stu->username }}</code>)</span>
                </label>
              @endforeach
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label class="form-label">Hạn nộp bài</label>
              <input type="date" name="due_date" class="form-control" value="{{ now()->addDays(7)->format('Y-m-d') }}" />
            </div>
            <div class="form-group">
              <label class="form-label">Điểm chuẩn đạt (%)</label>
              <input type="number" name="pass_score" class="form-control" value="75" min="10" max="100" required />
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Lời dặn của Giáo viên</label>
            <input type="text" name="teacher_note" class="form-control" placeholder="VD: Chú ý phát âm rõ âm cuối -s và -ed nhé!" />
          </div>

          <button type="submit" class="btn btn-primary btn-block">🚀 Giao Bài Tập Ngay</button>
        </form>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-title">📋 Bài tập Đã Giao ({{ $assignments->count() }})</div>
        </div>
        @foreach($assignments as $a)
          <div style="padding: 14px; border: 1px solid var(--border); border-radius: 13px; margin-bottom: 10px; background: #fff;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px;">
              <div>
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                  <span class="badge {{ $a->content_type === 'vocab' ? 'badge-purple' : 'badge-yellow' }}">
                    {{ $a->content_type === 'vocab' ? '📘 Từ vựng' : '📖 Đoạn văn' }}
                  </span>
                  @if($a->target_type === 'class')
                    <span class="badge badge-blue">🏫 {{ $a->schoolClass->name ?? 'Lớp học' }}</span>
                  @else
                    <span class="badge badge-blue">👤 {{ $a->targetStudents->pluck('name')->join(', ') }}</span>
                  @endif
                </div>
                <h4 style="margin-top: 7px; font-size: 0.96rem;">{{ $a->title }}</h4>
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 3px;">
                  Hạn: {{ $a->due_date ? $a->due_date->format('d/m/Y') : 'Không giới hạn' }}
                  • Đạt: {{ number_format($a->pass_score / 10, 1) }}đ
                </div>
                @if($a->teacher_note)
                  <div style="font-size: 0.78rem; color: #475569; margin-top: 4px;">💬 "{{ $a->teacher_note }}"</div>
                @endif
              </div>
              <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 6px; flex-shrink: 0;">
                <span class="badge badge-green">📥 {{ $a->submissions_count }} nộp</span>
                <form action="{{ route('teacher.assignments.destroy', $a) }}" method="POST" onsubmit="return confirm('Xóa bài tập đã giao này?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                </form>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>

  {{-- ================= TAB 6: BÀI NỘP & CHẤM ĐIỂM ================= --}}
  @elseif($tab === 'submissions')
    <div class="card">
      <div class="card-header">
        <div class="card-title">🏆 Sổ Điểm &amp; Ghi âm Học sinh ({{ $submissions->count() }})</div>
        <form method="GET" action="{{ route('teacher.dashboard') }}" style="display: flex; gap: 8px; flex-wrap: wrap; width: 100%; max-width: 520px;">
          <input type="hidden" name="tab" value="submissions" />
          <select name="class_id" class="form-control" style="flex: 1; min-width: 140px;" onchange="this.form.submit()">
            <option value="all">Tất cả các Lớp</option>
            @foreach($classes as $cls)
              <option value="{{ $cls->id }}" {{ (string) $filterClassId === (string) $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
            @endforeach
          </select>
          <select name="assignment_id" class="form-control" style="flex: 1; min-width: 140px;" onchange="this.form.submit()">
            <option value="all">Tất cả Bài tập</option>
            @foreach($assignments as $a)
              <option value="{{ $a->id }}" {{ (string) $filterAssignmentId === (string) $a->id ? 'selected' : '' }}>{{ $a->title }}</option>
            @endforeach
          </select>
        </form>
      </div>

      @if($submissions->isEmpty())
        <div style="text-align: center; padding: 32px 16px; color: var(--text-muted);">Chưa có bài nộp nào khớp với bộ lọc.</div>
      @else
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Học sinh</th>
                <th>Bài đọc</th>
                <th>Điểm số</th>
                <th>Ghi âm</th>
                <th>Nhận xét GV</th>
                <th>Ngày nộp</th>
                <th>Chi tiết</th>
              </tr>
            </thead>
            <tbody>
              @foreach($submissions as $sub)
                <tr>
                  <td data-label="Học sinh">
                    <div>
                      <strong>{{ $sub->student->name ?? 'Học sinh' }}</strong>
                      <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $sub->schoolClass->name ?? '' }}</div>
                    </div>
                  </td>
                  <td data-label="Bài đọc">
                    <div>
                      <span class="badge {{ $sub->content_type === 'vocab' ? 'badge-purple' : 'badge-yellow' }}">
                        {{ $sub->content_type === 'vocab' ? '📘 Từ vựng' : '📖 Đoạn văn' }}
                      </span>
                      <div style="font-weight: 600; margin-top: 2px;">{{ $sub->content_title }}</div>
                    </div>
                  </td>
                  <td data-label="Điểm số">{!! renderScoreBadgePhp($sub->score) !!}</td>
                  <td data-label="Ghi âm">
                    @if($sub->audio_url)
                      <audio controls src="{{ $sub->audio_url }}" style="height: 32px; max-width: 190px;"></audio>
                    @else
                      <span style="font-size: 0.76rem; color: var(--text-muted);">Văn bản AI</span>
                    @endif
                  </td>
                  <td data-label="Nhận xét" style="max-width: 200px; font-size: 0.82rem;">
                    {{ $sub->teacher_feedback ?: 'Chưa nhận xét' }}
                  </td>
                  <td data-label="Ngày nộp" style="font-size: 0.78rem; color: var(--text-muted);">{{ $sub->created_at->format('H:i d/m/Y') }}</td>
                  <td data-label="Thao tác">
                    <button type="button" class="btn btn-primary btn-sm" onclick="openSubmissionModal({{ $sub->id }})">
                      🔍 Xem &amp; Chấm
                    </button>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  @endif

@php
  $submissionsJson = $submissions->map(function ($s) {
      return [
          'id' => $s->id,
          'studentName' => $s->student->name ?? 'Học sinh',
          'contentTitle' => $s->content_title,
          'score' => (int) $s->score,
          'recognizedText' => $s->recognized_text ?? '',
          'wordDetails' => $s->word_details ?? [],
          'audioUrl' => $s->audio_url,
          'teacherFeedback' => $s->teacher_feedback ?? '',
          'submittedAt' => $s->created_at->format('H:i d/m/Y'),
          'updateUrl' => route('teacher.submissions.update', $s),
          'deleteUrl' => route('teacher.submissions.destroy', $s),
      ];
  })->keyBy('id');
@endphp

@push('scripts')
<script>
  const SUBMISSIONS_MAP = @json($submissionsJson);
  function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  }

  function generateStudentUsername() {
    const name = document.getElementById('student-name')?.value || '';
    const words = name.normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/đ/g, 'd')
      .replace(/Đ/g, 'D')
      .toLowerCase()
      .replace(/[^a-z0-9]+/g, '')
      .slice(0, 45);
    document.getElementById('student-username').value = words || 'hocsinh';
  }

  function copyCredentials(fullName, username, password) {
    const text = `Thông tin đăng nhập Luyện đọc Tiếng Anh THCS của em ${fullName}:\n- Tên đăng nhập: ${username}\n- Mật khẩu: ${password}\n- Trang web: ${window.location.origin}`;
    navigator.clipboard.writeText(text).then(() => {
      showToast(`Đã copy TK của ${fullName}!`, 'success');
    });
  }

  function toggleAssignContentBox() {
    const type = document.getElementById('assign-content-type').value;
    document.getElementById('box-select-vocab').classList.toggle('hidden', type !== 'vocab');
    document.getElementById('box-select-passage').classList.toggle('hidden', type !== 'passage');
  }

  function toggleAssignTargetBox() {
    const target = document.getElementById('assign-target-type').value;
    document.getElementById('assign-target-class-box').classList.toggle('hidden', target !== 'class');
    document.getElementById('assign-target-students-box').classList.toggle('hidden', target !== 'students');
  }

  function openSubmissionModal(subId) {
    const sub = SUBMISSIONS_MAP[subId];
    if (!sub) return;
    const score10 = (sub.score / 10).toFixed(1);
    const wordsHtml = (sub.wordDetails || []).map(w => {
      const cls = w.status === 'correct' ? 'word-correct' : w.status === 'close' ? 'word-close' : 'word-wrong';
      const tip = w.actual ? `AI nghe được: "${w.actual}"` : 'Chưa đọc rõ từ này';
      const cleanSpeech = (w.expected || '').replace(/[^a-zA-Z0-9 ]/g, '');
      return `<span class="word-token ${cls}" title="${escapeHtml(tip)}" onclick="window.speechGrader.speakText('${escapeHtml(cleanSpeech)}')">${escapeHtml(w.expected)}</span>`;
    }).join(' ');

    const tips = window.speechGrader.analyzeSecondarySchoolTips(sub.wordDetails || []);

    const modal = document.getElementById('app-modal');
    const body = document.getElementById('app-modal-body');
    body.innerHTML = `
      <div class="modal-header">
        <div>
          <h3 style="font-size: 1.05rem;">📄 Bài đọc của ${escapeHtml(sub.studentName)}</h3>
          <div style="font-size: 0.78rem; color: var(--text-muted);">${escapeHtml(sub.contentTitle)} • ${escapeHtml(sub.submittedAt)}</div>
        </div>
        <button type="button" class="btn btn-outline btn-sm" onclick="closeAppModal()">✖ Đóng</button>
      </div>

      <div style="display: flex; align-items: center; gap: 14px; padding: 14px; background: var(--surface-2); border-radius: 14px; margin-bottom: 14px; flex-wrap: wrap;">
        <div class="score-circle" style="border-color: ${sub.score >= 75 ? 'var(--success)' : sub.score >= 50 ? 'var(--warning)' : 'var(--danger)'}">
          <span style="font-size: 1.35rem; line-height: 1.1;">${score10}đ</span>
          <span style="font-size: 0.74rem; color: var(--text-muted); font-weight: 600;">(${sub.score}%)</span>
        </div>
        <div style="flex: 1; min-width: 200px;">
          <div style="font-weight: 700; font-size: 0.9rem; margin-bottom: 4px;">🎧 Ghi âm giọng đọc:</div>
          ${sub.audioUrl
            ? `<audio controls src="${escapeHtml(sub.audioUrl)}" style="width: 100%; max-width: 340px; height: 34px;"></audio>`
            : `<div style="font-size: 0.82rem; color: var(--text-muted);">Chế độ nhận diện văn bản trực tiếp.</div>`}
          <div style="margin-top: 6px; font-size: 0.82rem; color: #475569;">
            <strong>AI nhận diện:</strong> <em>"${escapeHtml(sub.recognizedText)}"</em>
          </div>
        </div>
      </div>

      ${tips.length > 0
        ? `<div style="margin-bottom: 12px; padding: 10px 13px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; font-size: 0.82rem; color: #92400e;">
            ${tips.map(t => `<div style="margin-bottom: 3px;">${t}</div>`).join('')}
           </div>`
        : ''}

      <div style="margin-bottom: 14px;">
        <div style="font-weight: 700; font-size: 0.86rem; margin-bottom: 6px;">🔍 Phân tích Từng từ (Chạm để nghe chuẩn):</div>
        <div class="reading-passage-display" style="font-size: 1.05rem; margin: 0; padding: 14px;">
          ${wordsHtml || escapeHtml(sub.recognizedText)}
        </div>
      </div>

      <form action="${escapeHtml(sub.updateUrl)}" method="POST" style="border-top: 1px solid var(--border); padding-top: 14px;">
        <input type="hidden" name="_token" value="${escapeHtml(getCsrfToken())}" />
        <input type="hidden" name="_method" value="PUT" />
        <div class="form-row-2">
          <div class="form-group">
            <label class="form-label">Điểm (% / Hệ 10)</label>
            <input type="number" name="score" class="form-control" value="${sub.score}" min="0" max="100" required />
          </div>
          <div class="form-group">
            <label class="form-label">Lời phê của Giáo viên</label>
            <input type="text" name="teacher_feedback" class="form-control" value="${escapeHtml(sub.teacherFeedback)}" placeholder="Nhập lời phê khích lệ hoặc nhắc lỗi..." />
          </div>
        </div>
        <div style="display: flex; justify-content: space-between; gap: 10px; margin-top: 6px;">
          <button type="button" class="btn btn-danger btn-sm" onclick="submitDeleteSubmission('${escapeHtml(sub.deleteUrl)}')">🗑 Xóa</button>
          <button type="submit" class="btn btn-primary">💾 Lưu Điểm &amp; Lời phê</button>
        </div>
      </form>
    `;
    modal.classList.remove('hidden');
  }

  function submitDeleteSubmission(url) {
    if (!confirm('Xóa bài nộp này?')) return;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = url;
    form.innerHTML = `
      <input type="hidden" name="_token" value="${escapeHtml(getCsrfToken())}" />
      <input type="hidden" name="_method" value="DELETE" />
    `;
    document.body.appendChild(form);
    form.submit();
  }
</script>
@endpush
@endsection
