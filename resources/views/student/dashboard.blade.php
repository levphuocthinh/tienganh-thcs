@extends('layouts.app')

@section('title', 'Học sinh THCS - English Smart Class')

@php
  if (!function_exists('renderStudentScoreBadge')) {
      function renderStudentScoreBadge($score) {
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
  <nav class="nav-tabs">
    <a class="nav-tab {{ $tab === 'assigned' ? 'active' : '' }}" href="{{ route('student.dashboard', ['tab' => 'assigned']) }}">
      <span class="nav-tab-icon">📚</span>
      <span>Bài tập Thầy/Cô giao</span>
      <span class="nav-tab-count">{{ $assignments->count() }}</span>
    </a>
    {{-- <a class="nav-tab {{ $tab === 'history' ? 'active' : '' }}" href="{{ route('student.dashboard', ['tab' => 'history']) }}">
      <span class="nav-tab-icon">🏆</span>
      <span>Sổ điểm</span>
      <span class="nav-tab-count">{{ $mySubmissions->count() }}</span>
    </a>
    <a class="nav-tab {{ $tab === 'leaderboard' ? 'active' : '' }}" href="{{ route('student.dashboard', ['tab' => 'leaderboard']) }}">
      <span class="nav-tab-icon">🥇</span>
      <span>Bảng vàng</span>
    </a> --}}
  </nav>

  {{-- TAB 1: BÀI TẬP ĐƯỢC PHÂN QUYỀN --}}
  @if($tab === 'assigned')
    @if($assignments->isEmpty())
      <div class="card" style="text-align: center; padding: 36px 20px;">
        <div style="font-size: 2.5rem; margin-bottom: 8px;">🎉</div>
        <h3 style="font-size: 1.05rem;">Chưa có bài tập mới!</h3>
        <p style="color: var(--text-muted); font-size: 0.86rem; margin-top: 4px;">Hãy chờ thầy/cô giao bài Từ vựng hoặc Đoạn văn tiếp theo nhé.</p>
      </div>
    @else
      <div class="grid-2">
        @foreach($assignments as $assign)
          @php
            $isVocab = $assign->content_type === 'vocab';
            $contentTitle = $isVocab ? ($assign->vocabSet->title ?? '') : ($assign->passage->title ?? '');
            $bestSub = $bestByAssignment->get($assign->id);
          @endphp
          <div class="card assignment-card {{ $isVocab ? 'is-vocab' : 'is-passage' }}">
            <div>
              <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 10px; flex-wrap: wrap;">
                <span class="badge {{ $isVocab ? 'badge-purple' : 'badge-yellow' }}">
                  {{ $isVocab ? '📘 Từ vựng' : '📖 Đoạn văn' }}
                </span>
                @if($bestSub)
                  {!! renderStudentScoreBadge($bestSub->score) !!}
                @else
                  <span class="badge badge-gray">⏳ Chưa làm</span>
                @endif
              </div>

              <h3 style="font-size: 1.05rem; font-weight: 700; line-height: 1.4;">{{ $assign->title }}</h3>

              <div class="assignment-meta">
                <span>📌 {{ $contentTitle }}</span>
                <span>📅 Hạn: <strong>{{ $assign->due_date ? $assign->due_date->format('d/m/Y') : 'Không giới hạn' }}</strong></span>
                <span>🎯 Đạt: <strong>{{ number_format($assign->pass_score / 10, 1) }}đ</strong></span>
              </div>

              @if($assign->teacher_note)
                <div class="callout-note">
                  👩‍🏫 <strong>Lời dặn:</strong> "{{ $assign->teacher_note }}"
                </div>
              @endif

              @if($bestSub && $bestSub->teacher_feedback)
                <div class="callout-feedback">
                  💬 <strong>Lời phê:</strong> "{{ $bestSub->teacher_feedback }}"
                </div>
              @endif
            </div>

            <div style="display: flex; gap: 8px; margin-top: 8px;">
              <a class="btn btn-primary" style="flex: 1;" href="{{ route('student.practice', $assign) }}">
                🎙️ {{ $bestSub ? 'Luyện đọc lại' : 'Bắt đầu đọc' }}
              </a>
              @if($bestSub)
                <button type="button" class="btn btn-outline" onclick="openStudentSubmissionModal({{ $bestSub->id }})">Kết quả</button>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    @endif

  {{-- TAB 2: LỊCH SỬ ĐIỂM & BÀI NỘP --}}
  @elseif($tab === 'history')
    @if($mySubmissions->isEmpty())
      <div class="card" style="text-align: center; padding: 36px 20px; color: var(--text-muted);">
        Em chưa gửi bài thu âm nào. Hãy chọn một bài tập ở mục <strong>Bài tập</strong> để bắt đầu nhé!
      </div>
    @else
      <div class="card">
        <div class="card-header">
          <div class="card-title">🏆 Lịch sử Điểm &amp; Ghi âm của em</div>
        </div>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Bài đọc</th>
                <th>Điểm số</th>
                <th>Ghi âm</th>
                <th>Lời phê Giáo viên</th>
                <th>Ngày nộp</th>
                <th>Chi tiết</th>
              </tr>
            </thead>
            <tbody>
              @foreach($mySubmissions as $sub)
                <tr>
                  <td data-label="Bài đọc"><strong>{{ $sub->content_title }}</strong></td>
                  <td data-label="Điểm số">{!! renderStudentScoreBadge($sub->score) !!}</td>
                  <td data-label="Ghi âm">
                    @if($sub->audio_url)
                      <audio controls src="{{ $sub->audio_url }}" style="height: 32px; max-width: 190px;"></audio>
                    @else
                      <span style="font-size: 0.78rem; color: var(--text-muted);">Chấm văn bản AI</span>
                    @endif
                  </td>
                  <td data-label="Lời phê">{{ $sub->teacher_feedback ?: 'Đã gửi GV' }}</td>
                  <td data-label="Ngày nộp" style="font-size: 0.8rem; color: var(--text-muted);">{{ $sub->created_at->format('H:i d/m/Y') }}</td>
                  <td data-label="Thao tác">
                    <button type="button" class="btn btn-outline btn-sm" onclick="openStudentSubmissionModal({{ $sub->id }})">Xem chi tiết</button>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @endif

  {{-- TAB 3: BẢNG VÀNG THI ĐUA LỚP --}}
  @elseif($tab === 'leaderboard')
    <div class="card">
      <div class="card-header">
        <div class="card-title">🥇 Bảng Vàng Thi đua • {{ $student->schoolClass->name ?? 'Lớp học' }}</div>
      </div>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Hạng</th>
              <th>Học sinh</th>
              <th>Số bài đã nộp</th>
              <th>Điểm Trung bình</th>
            </tr>
          </thead>
          <tbody>
            @foreach($leaderboard as $idx => $row)
              @php
                $rankIcon = $idx === 0 ? '🥇 Hạng 1' : ($idx === 1 ? '🥈 Hạng 2' : ($idx === 2 ? '🥉 Hạng 3' : '#' . ($idx + 1)));
                $isMe = $row->id === $student->id;
              @endphp
              <tr style="{{ $isMe ? 'background: #eef2ff; font-weight: 600;' : '' }}">
                <td data-label="Thứ hạng"><strong>{{ $rankIcon }}</strong></td>
                <td data-label="Học sinh">{{ $row->name }} @if($isMe) <span class="badge badge-blue">Bạn</span> @endif</td>
                <td data-label="Số bài">{{ $row->sub_count }} bài</td>
                <td data-label="Điểm TB">
                  @if($row->sub_count > 0)
                    {!! renderStudentScoreBadge($row->avg_score) !!}
                  @else
                    <span class="badge badge-gray">Chưa nộp</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif

@php
  $mySubsMap = $mySubmissions->map(function ($s) {
      return [
          'id' => $s->id,
          'contentTitle' => $s->content_title,
          'score' => (int) $s->score,
          'recognizedText' => $s->recognized_text ?? '',
          'wordDetails' => $s->word_details ?? [],
          'audioUrl' => $s->audio_url,
          'teacherFeedback' => $s->teacher_feedback ?? '',
          'submittedAt' => $s->created_at->format('H:i d/m/Y'),
      ];
  })->keyBy('id');
@endphp

@push('scripts')
<script>
  const STUDENT_SUBS_MAP = @json($mySubsMap);

  function openStudentSubmissionModal(subId) {
    const sub = STUDENT_SUBS_MAP[subId];
    if (!sub) return;
    const score10 = (sub.score / 10).toFixed(1);
    const wordsHtml = (sub.wordDetails || []).map(w => {
      const cls = w.status === 'correct' ? 'word-correct' : w.status === 'close' ? 'word-close' : 'word-wrong';
      const cleanSpeech = (w.expected || '').replace(/[^a-zA-Z0-9 ]/g, '');
      return `<span class="word-token ${cls}" title="Bấm để nghe phát âm chuẩn" onclick="window.speechGrader.speakText('${escapeHtml(cleanSpeech)}')">${escapeHtml(w.expected)}</span>`;
    }).join(' ');
    const tips = window.speechGrader.analyzeSecondarySchoolTips(sub.wordDetails || []);

    const modal = document.getElementById('app-modal');
    const body = document.getElementById('app-modal-body');
    body.innerHTML = `
      <div class="modal-header">
        <div>
          <h3 style="font-size: 1.05rem;">📄 Kết quả: ${escapeHtml(sub.contentTitle)}</h3>
          <div style="font-size: 0.78rem; color: var(--text-muted);">Nộp lúc: ${escapeHtml(sub.submittedAt)}</div>
        </div>
        <button type="button" class="btn btn-outline btn-sm" onclick="closeAppModal()">✖ Đóng</button>
      </div>

      <div style="display: flex; align-items: center; gap: 16px; padding: 14px; background: var(--surface-2); border-radius: 14px; margin-bottom: 14px; flex-wrap: wrap;">
        <div class="score-circle" style="border-color: ${sub.score >= 75 ? 'var(--success)' : sub.score >= 50 ? 'var(--warning)' : 'var(--danger)'}">
          <span style="font-size: 1.35rem; line-height: 1.1;">${score10}đ</span>
          <span style="font-size: 0.74rem; color: var(--text-muted); font-weight: 600;">(${sub.score}%)</span>
        </div>
        <div style="flex: 1; min-width: 200px;">
          ${sub.audioUrl
            ? `<div style="font-weight:700; font-size:0.86rem; margin-bottom:4px;">🎧 Bản ghi âm của em:</div><audio controls src="${escapeHtml(sub.audioUrl)}" style="width: 100%; max-width: 320px; height: 34px;"></audio>`
            : `<div style="font-size: 0.82rem; color: var(--text-muted);">Không đính kèm file ghi âm.</div>`}
          <div style="margin-top: 6px; font-size: 0.82rem; color: #475569;">
            <strong>AI nghe được:</strong> <em>"${escapeHtml(sub.recognizedText)}"</em>
          </div>
        </div>
      </div>

      ${tips.length > 0
        ? `<div style="margin-bottom: 12px; padding: 11px 13px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; font-size: 0.83rem; color: #92400e;">
            ${tips.map(t => `<div style="margin-bottom: 3px;">${t}</div>`).join('')}
           </div>`
        : ''}

      <div class="reading-passage-display" style="font-size: 1.05rem; margin: 0 0 12px; padding: 15px;">
        ${wordsHtml || escapeHtml(sub.recognizedText)}
      </div>

      <div class="callout-note" style="margin-bottom: 0;">
        <strong>👩‍🏫 Nhận xét của Giáo viên:</strong>
        <p style="margin-top: 3px;">${escapeHtml(sub.teacherFeedback || 'Giáo viên đã nhận được bài đọc của em. Hãy tiếp tục phát huy nhé!')}</p>
      </div>
    `;
    modal.classList.remove('hidden');
  }
</script>
@endpush
@endsection
