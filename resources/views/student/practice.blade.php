@extends('layouts.app')

@section('title', 'Luyện đọc AI - ' . $assignment->title)

@php
  $isVocab = $assignment->content_type === 'vocab';
  $contentObj = $isVocab ? $assignment->vocabSet : $assignment->passage;
  $targetText = $isVocab
      ? ($contentObj ? $contentObj->words->pluck('word')->join(' ') : '')
      : ($contentObj ? $contentObj->content : '');
@endphp

@section('content')
  <div style="margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
    <a class="btn btn-outline btn-sm" href="{{ route('student.dashboard') }}">⬅ Quay lại</a>
    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
      <span class="badge badge-purple">{{ $contentObj->level ?? 'THCS' }}</span>
      <span class="badge badge-blue">Đạt: {{ number_format($assignment->pass_score / 10, 1) }}đ</span>
    </div>
  </div>

  <div class="studio-box">
    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap;">
      <span class="badge {{ $isVocab ? 'badge-purple' : 'badge-yellow' }}">
        {{ $isVocab ? '📘 Luyện Từ vựng' : '📖 Luyện Đoạn văn' }}
      </span>
      @if($assignment->due_date)
        <span style="font-size: 0.78rem; color: var(--text-muted);">Hạn nộp: {{ $assignment->due_date->format('d/m/Y') }}</span>
      @endif
    </div>

    <h2 style="font-size: 1.22rem; font-weight: 800; margin-top: 8px; line-height: 1.35;">{{ $assignment->title }}</h2>

    @if($assignment->teacher_note)
      <div class="callout-note" style="margin-top: 12px;">
        👩‍🏫 <strong>Lời dặn:</strong> "{{ $assignment->teacher_note }}"
      </div>
    @endif

    @if($isVocab && $contentObj)
      {{-- PHÒNG LUYỆN ĐỌC TỪ VỰNG --}}
      <div style="margin-top: 14px; margin-bottom: 14px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
        <div style="font-size: 0.85rem; color: var(--text-secondary);">
          💡 Chạm từng thẻ để nghe &amp; tập đọc, hoặc thu âm toàn bộ ở cuối trang.
        </div>
        <button type="button" class="btn btn-outline btn-sm"
          onclick="window.speechGrader.speakText({{ json_encode($contentObj->words->pluck('word')->join(', ')) }}, 0.85)">
          🔊 Nghe tất cả
        </button>
      </div>

      <div class="vocab-grid">
        @foreach($contentObj->words as $idx => $item)
          <div class="vocab-item-card" id="vocab-card-{{ $idx }}">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 6px;">
              <div>
                <span class="vocab-word">{{ $item->word }}</span>
                @if($item->ipa)
                  <span class="vocab-ipa">{{ $item->ipa }}</span>
                @endif
              </div>
              <span id="vocab-badge-{{ $idx }}"></span>
            </div>
            <div class="vocab-meaning">🇻🇳 {{ $item->meaning }}</div>
            @if($item->example)
              <div class="vocab-example">"{{ $item->example }}"</div>
            @endif
            <div class="vocab-actions">
              <button type="button" class="btn btn-outline btn-sm" onclick="window.speechGrader.speakText({{ json_encode($item->word) }})">
                🔊 Từ
              </button>
              @if($item->example)
                <button type="button" class="btn btn-outline btn-sm" onclick="window.speechGrader.speakText({{ json_encode($item->example) }}, 0.9)">
                  🔊 Câu
                </button>
              @endif
              <button type="button" id="btn-vocab-single-{{ $idx }}" class="btn btn-primary btn-sm"
                onclick="toggleSingleWordMic({{ $idx }}, {{ json_encode($item->word) }})">
                🎙️ Đọc
              </button>
            </div>
            <div id="vocab-heard-{{ $idx }}" style="margin-top: 6px; font-size: 0.76rem; color: var(--text-muted);"></div>
          </div>
        @endforeach
      </div>

      <div class="studio-recorder-card">
        <div style="font-weight: 700; font-size: 0.92rem; margin-bottom: 10px;">
          🎙️ Đọc liên tiếp {{ $contentObj->words->count() }} từ:
          <div style="color: var(--primary); font-size: 0.86rem; margin-top: 3px;">{{ $contentObj->words->pluck('word')->join(' • ') }}</div>
        </div>
        <div style="display: flex; justify-content: center; gap: 8px; flex-wrap: wrap;">
          <button type="button" id="btn-main-mic" class="btn btn-primary" onclick="toggleFullRecording()">
            🎙️ Ghi âm Toàn bộ Từ vựng
          </button>
          <button type="button" class="btn btn-outline" onclick="openSimulatedInput()">
            ⌨️ Giả lập đọc
          </button>
        </div>
        <div id="live-transcript-box" style="margin-top: 10px; font-size: 0.85rem; color: var(--primary); font-style: italic;">
          Chạm nút Ghi âm rồi đọc lần lượt từng từ...
        </div>
      </div>

    @elseif($contentObj)
      {{-- PHÒNG LUYỆN ĐỌC ĐOẠN VĂN --}}
      <div style="margin-top: 14px; display: flex; gap: 8px; flex-wrap: wrap;">
        <button type="button" class="btn btn-outline btn-sm" onclick="window.speechGrader.speakText({{ json_encode($contentObj->content) }}, 0.95)">
          🔊 Nghe mẫu chuẩn
        </button>
        <button type="button" class="btn btn-outline btn-sm" onclick="window.speechGrader.speakText({{ json_encode($contentObj->content) }}, 0.75)">
          🐢 Nghe chậm 0.75x
        </button>
      </div>

      @if($contentObj->focus_words)
        <div style="margin-top: 10px; font-size: 0.82rem; display: flex; align-items: center; gap: 5px; flex-wrap: wrap;">
          <strong>🎯 Từ chú ý:</strong>
          @foreach(array_filter(array_map('trim', explode(',', $contentObj->focus_words))) as $fw)
            <button type="button" class="btn btn-outline btn-sm" style="min-height: 28px; padding: 3px 9px; font-size: 0.76rem;" onclick="window.speechGrader.speakText({{ json_encode($fw) }})">
              🔊 {{ $fw }}
            </button>
          @endforeach
        </div>
      @endif

      <div class="reading-passage-display" id="passage-display-box">
        @foreach(preg_split('/\s+/', trim($contentObj->content)) as $word)
          <span class="word-token" title="Chạm để nghe phát âm"
            onclick="window.speechGrader.speakText({{ json_encode(preg_replace('/[^a-zA-Z0-9 ]/', '', $word)) }})">{{ $word }}</span>
        @endforeach
      </div>

      @if($contentObj->translation)
        <div style="padding: 11px 14px; background: var(--surface-2); border-radius: 12px; border: 1px solid var(--border); font-size: 0.85rem; color: #475569; margin-bottom: 14px;">
          <strong>📖 Dịch nghĩa:</strong> {{ $contentObj->translation }}
        </div>
      @endif

      <div class="studio-recorder-card">
        <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
          <button type="button" id="btn-main-mic" class="btn btn-primary" style="min-height: 48px; padding: 12px 22px; font-size: 0.96rem;" onclick="toggleFullRecording()">
            🎙️ Bắt đầu Đọc &amp; Ghi âm
          </button>
          <button type="button" class="btn btn-outline" onclick="openSimulatedInput()">
            ⌨️ Giả lập đọc
          </button>
        </div>
        <div id="live-transcript-box" style="margin-top: 10px; font-size: 0.86rem; color: var(--primary); font-style: italic;">
          Chạm vào từ bất kỳ trong bài để nghe mẫu, hoặc bấm Ghi âm để đọc bài...
        </div>
      </div>
    @endif

    <!-- Khung Kết quả Chấm điểm & Gửi về Giáo viên -->
    <div id="result-panel-container" class="hidden"></div>
  </div>

@push('scripts')
<script>
  const IS_VOCAB = @json($isVocab);
  const TARGET_TEXT = @json($targetText);
  const PASS_SCORE = @json((int) $assignment->pass_score);
  const SUBMIT_URL = @json(route('student.practice.submit', $assignment));
  const VOCAB_WORDS = @json($isVocab && $contentObj ? $contentObj->words->pluck('word')->values() : []);
  function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  }

  let currentGradedResult = null;
  let singleVocabScores = {};
  let latestVocabAudio = '';
  let activeSingleIdx = null;

  async function toggleFullRecording() {
    const btn = document.getElementById('btn-main-mic');
    const liveBox = document.getElementById('live-transcript-box');

    if (!window.speechGrader.isRecording) {
      const started = await window.speechGrader.startRecording({
        onInterimResult: text => {
          liveBox.innerHTML = `🎙️ Đang nghe: <strong>"${escapeHtml(text)}"</strong>`;
        },
        onError: msg => showToast(msg, 'error')
      });
      if (started) {
        btn.classList.add('mic-btn-active');
        btn.innerHTML = '⏹️ Đang ghi âm... Chạm để Dừng & Chấm điểm';
      }
    } else {
      btn.classList.remove('mic-btn-active');
      btn.innerHTML = '⏳ Đang chấm điểm...';
      btn.disabled = true;

      const { transcript, audioDataUrl } = await window.speechGrader.stopRecording();
      btn.disabled = false;
      btn.innerHTML = IS_VOCAB ? '🎙️ Ghi âm lại Toàn bộ' : '🎙️ Đọc & Ghi âm lại';

      if (!transcript) {
        showToast('Chưa nghe rõ giọng đọc. Em hãy nói gần micro hơn hoặc dùng nút Giả lập đọc nhé!', 'error');
        return;
      }

      const graded = window.speechGrader.gradePronunciation(TARGET_TEXT, transcript);
      graded.audioDataUrl = audioDataUrl;
      applyGradedResult(graded);
    }
  }

  async function toggleSingleWordMic(idx, wordText) {
    const btn = document.getElementById(`btn-vocab-single-${idx}`);

    if (!window.speechGrader.isRecording) {
      activeSingleIdx = idx;
      btn.classList.add('mic-btn-active');
      btn.innerHTML = '⏹️ Dừng';
      const ok = await window.speechGrader.startRecording({
        onInterimResult: () => {},
        onError: msg => {
          btn.classList.remove('mic-btn-active');
          btn.innerHTML = '🎙️ Đọc';
          activeSingleIdx = null;
          showToast(msg, 'error');
        }
      });
      if (!ok) {
        btn.classList.remove('mic-btn-active');
        btn.innerHTML = '🎙️ Đọc';
        activeSingleIdx = null;
      }
    } else {
      const { transcript, audioDataUrl } = await window.speechGrader.stopRecording();
      const targetIdx = activeSingleIdx !== null ? activeSingleIdx : idx;
      const oldBtn = document.getElementById(`btn-vocab-single-${targetIdx}`);
      if (oldBtn) {
        oldBtn.classList.remove('mic-btn-active');
        oldBtn.innerHTML = '🎙️ Đọc';
      }
      activeSingleIdx = null;

      if (audioDataUrl) latestVocabAudio = audioDataUrl;
      if (!transcript) {
        showToast('Chưa nghe rõ từ em đọc, thử lại nhé!', 'error');
        return;
      }

      const graded = window.speechGrader.gradePronunciation(wordText, transcript);
      singleVocabScores[idx] = {
        score: graded.score,
        recognizedText: transcript,
        status: graded.score >= 85 ? 'correct' : graded.score >= 60 ? 'close' : 'wrong'
      };

      const card = document.getElementById(`vocab-card-${idx}`);
      if (card) card.classList.toggle('scored-high', graded.score >= 80);
      const badgeEl = document.getElementById(`vocab-badge-${idx}`);
      if (badgeEl) {
        const s10 = (graded.score / 10).toFixed(1);
        badgeEl.innerHTML = `<span class="badge ${graded.score >= 80 ? 'badge-green' : 'badge-yellow'}">${s10}đ</span>`;
      }
      const heardEl = document.getElementById(`vocab-heard-${idx}`);
      if (heardEl) heardEl.innerHTML = `AI nghe được: <strong>"${escapeHtml(transcript)}"</strong>`;

      const wordDetails = VOCAB_WORDS.map((w, i) => ({
        expected: w,
        actual: singleVocabScores[i] ? singleVocabScores[i].recognizedText : '',
        status: singleVocabScores[i] ? singleVocabScores[i].status : 'wrong'
      }));
      const avgScore = Math.round(
        VOCAB_WORDS.reduce((sum, _, i) => sum + (singleVocabScores[i]?.score || 0), 0) / Math.max(1, VOCAB_WORDS.length)
      );
      const recognizedAll = VOCAB_WORDS.map((_, i) => singleVocabScores[i]?.recognizedText || '').filter(Boolean).join(' | ');

      applyGradedResult({
        score: avgScore,
        wordDetails,
        recognizedText: recognizedAll,
        audioDataUrl: latestVocabAudio,
        tips: window.speechGrader.analyzeSecondarySchoolTips(wordDetails)
      });
    }
  }

  function openSimulatedInput() {
    const spoken = prompt(
      'Chế độ Giả lập Giọng đọc AI (Dùng khi máy không có Mic):',
      TARGET_TEXT
    );
    if (spoken === null) return;
    const graded = window.speechGrader.gradePronunciation(TARGET_TEXT, spoken);
    graded.audioDataUrl = '';
    applyGradedResult(graded);
  }

  function applyGradedResult(graded) {
    currentGradedResult = graded;
    const score10 = (graded.score / 10).toFixed(1);
    showToast(`Điểm phát âm: ${score10}/10đ (${graded.score}%)!`, 'success');

    const passageBox = document.getElementById('passage-display-box');
    if (passageBox && !IS_VOCAB && Array.isArray(graded.wordDetails)) {
      passageBox.innerHTML = graded.wordDetails.map(w => {
        const cls = w.status === 'correct' ? 'word-correct' : w.status === 'close' ? 'word-close' : 'word-wrong';
        const cleanSpeech = (w.expected || '').replace(/[^a-zA-Z0-9 ]/g, '');
        return `<span class="word-token ${cls}" onclick="window.speechGrader.speakText('${escapeHtml(cleanSpeech)}')">${escapeHtml(w.expected)}</span>`;
      }).join(' ');
    }

    const liveBox = document.getElementById('live-transcript-box');
    if (liveBox) {
      liveBox.innerHTML = `AI nhận diện: <strong>"${escapeHtml(graded.recognizedText)}"</strong>`;
    }

    const correctCount = (graded.wordDetails || []).filter(w => w.status === 'correct').length;
    const closeCount = (graded.wordDetails || []).filter(w => w.status === 'close').length;
    const wrongCount = (graded.wordDetails || []).filter(w => w.status === 'wrong').length;
    const tips = graded.tips || window.speechGrader.analyzeSecondarySchoolTips(graded.wordDetails || []);

    const panel = document.getElementById('result-panel-container');
    panel.classList.remove('hidden');
    panel.innerHTML = `
      <div style="margin-top: 18px; background: #ecfdf5; border: 1.5px solid #6ee7b7; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
          <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
            <div class="score-circle" style="border-color: ${graded.score >= PASS_SCORE ? 'var(--success)' : 'var(--warning)'}">
              <span style="font-size: 1.35rem; line-height: 1.1;">${score10}đ</span>
              <span style="font-size: 0.74rem; color: var(--text-muted); font-weight: 600;">(${graded.score}%)</span>
            </div>
            <div>
              <h3 style="font-size: 1.05rem; color: #065f46;">🎉 Kết quả: ${score10}/10 điểm</h3>
              <div style="display: flex; gap: 6px; flex-wrap: wrap; margin-top: 6px;">
                <span class="badge badge-green">🟢 Đúng: ${correctCount}</span>
                <span class="badge badge-yellow">🟡 Gần đúng: ${closeCount}</span>
                <span class="badge badge-red">🔴 Cần sửa: ${wrongCount}</span>
              </div>
              ${graded.audioDataUrl
                ? `<div style="margin-top: 8px;">
                    <audio controls src="${graded.audioDataUrl}" style="height: 34px; max-width: 260px;"></audio>
                   </div>`
                : ''}
            </div>
          </div>

          <button type="button" id="btn-submit-server" class="btn btn-success" style="width: 100%; min-height: 46px; font-size: 0.95rem;" onclick="submitToLaravelServer()">
            📤 Nộp Bài &amp; Điểm về cho Thầy/Cô
          </button>
        </div>

        ${tips.length > 0
          ? `<div style="margin-top: 12px; padding: 10px 13px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; font-size: 0.83rem; color: #92400e;">
              <div style="font-weight: 700; margin-bottom: 3px;">💡 Gợi ý sửa phát âm:</div>
              ${tips.map(t => `<div style="margin-top: 3px;">${t}</div>`).join('')}
             </div>`
          : ''}
      </div>
    `;
    panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  async function submitToLaravelServer() {
    if (!currentGradedResult) return;
    const btn = document.getElementById('btn-submit-server');
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = '⏳ Đang gửi bài...';
    }

    try {
      const response = await fetch(SUBMIT_URL, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': getCsrfToken()
        },
        body: JSON.stringify({
          score: currentGradedResult.score,
          recognized_text: currentGradedResult.recognizedText || '',
          word_details: currentGradedResult.wordDetails || [],
          audio_data_url: currentGradedResult.audioDataUrl || ''
        })
      });

      const data = await response.json();
      if (!response.ok) {
        throw new Error(data.message || 'Lỗi gửi bài về máy chủ.');
      }

      showToast(data.message || 'Đã gửi bài thành công!', 'success');
      setTimeout(() => {
        window.location.href = data.redirect_url;
      }, 600);
    } catch (err) {
      showToast(err.message, 'error');
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = '📤 Nộp Bài & Điểm về cho Thầy/Cô';
      }
    }
  }
</script>
@endpush
@endsection
