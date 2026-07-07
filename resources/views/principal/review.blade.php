@extends('layouts.admin')

@section('content')

<link rel="stylesheet" href="{{ asset('css/principal/review.css') }}">

<div class="rv-wrap">

  {{-- ── HEADER ── --}}
  <div class="rv-header">
    <a href="{{ route('principal.dashboard') }}" class="rv-back">← Back to Dashboard</a>
    <div class="rv-header-center">
      <h1>Review Lesson Plan</h1>
      <p>Principal's Assessment Portal</p>
    </div>
   <span class="status-pill {{ $plan->plan_status }}">
  <span class="status-dot dot-{{ $plan->plan_status }}"></span>
  {{-- If status is 'submitted', display 'PENDING', otherwise format the original status --}}
  {{ $plan->plan_status === 'submitted' ? 'PENDING' : strtoupper(str_replace('_', ' ', $plan->plan_status)) }}
</span>
  </div>

  <div class="rv-body">

    {{-- ── SECTION 1: BASIC INFO ── --}}
    <div class="section-heading">
      <div class="section-bar"></div>
      <div class="section-num-badge">1</div>
      <div class="section-title">Basic Information</div>
    </div>

    <div class="info-grid grid-3" style="margin-bottom:12px">
      <div class="info-cell">
        <div class="info-label">Teacher</div>
        <div class="info-value">{{ $plan->teacher_name_text }}</div>
      </div>
      <div class="info-cell">
        <div class="info-label">Date</div>
        <div class="info-value">{{ \Carbon\Carbon::parse($plan->lesson_date)->format('j M Y') }}</div>
      </div>
      <div class="info-cell">
        <div class="info-label">Duration</div>
        <div class="info-value">{{ $plan->duration ?? '—' }}</div>
      </div>
    </div>

    <div class="info-grid grid-4" style="margin-bottom:12px">
      <div class="info-cell">
        <div class="info-label">Subject</div>
        <div class="info-value">{{ $plan->subject }}</div>
      </div>
      <div class="info-cell">
        <div class="info-label">Year / Grade</div>
        <div class="info-value">{{ $plan->year_grade }}</div>
      </div>
      <div class="info-cell">
        <div class="info-label">Class / Group</div>
        <div class="info-value">{{ $plan->class_group }}</div>
      </div>
      <div class="info-cell">
        <div class="info-label">No. of Students</div>
        <div class="info-value">{{ $plan->student_count ?? '—' }}</div>
      </div>
    </div>

    <div class="info-grid" style="margin-bottom:0">
      <div class="info-cell">
        <div class="info-label">Unit / Topic</div>
        <div class="info-value">{{ $plan->unit_topic ?? '—' }}</div>
      </div>
      <div class="info-cell">
        <div class="info-label">Lesson Title</div>
        <div class="info-value">{{ $plan->lesson_title }}</div>
      </div>
    </div>

    {{-- ── SECTION 2: CURRICULUM ── --}}
    <div class="section-heading">
      <div class="section-bar"></div>
      <div class="section-num-badge">2</div>
      <div class="section-title">Curriculum Alignment</div>
    </div>

    <div class="info-grid">
      <div class="info-cell">
        <div class="info-label">Curriculum / Syllabus Reference</div>
        <div class="info-value">{{ $plan->curriculum_ref ?? '—' }}</div>
      </div>
      <div class="info-cell">
        <div class="info-label">Strand / Domain</div>
        <div class="info-value">{{ $plan->strand_domain ?? '—' }}</div>
      </div>
    </div>

    {{-- ── SECTION 3: OBJECTIVES ── --}}
    <div class="section-heading">
      <div class="section-bar"></div>
      <div class="section-num-badge">3</div>
      <div class="section-title">Learning Objectives</div>
    </div>

    <div class="obj-list">
      @foreach($plan->objectives as $obj)
      <div class="obj-item">
        <span class="bloom-badge bloom-{{ strtolower($obj->bloom_level) }}">{{ $obj->bloom_level }}</span>
        <div class="obj-text">{{ $obj->objective_text }}</div>
      </div>
      @endforeach
    </div>

    {{-- ── SECTION 4: MATERIALS ── --}}
    <div class="section-heading">
      <div class="section-bar"></div>
      <div class="section-num-badge">4</div>
      <div class="section-title">Teaching Materials &amp; Resources</div>
    </div>

    <div class="tag-wrap" style="margin-bottom:12px">
      {{-- Using Model Accessor for Materials --}}
      @forelse($plan->materials as $mat)
        <span class="tag">{{ $mat }}</span>
      @empty
        <span class="tag" style="opacity:0.5">No Materials Selected</span>
      @endforelse
    </div>

    @if($plan->additional_materials)
    <div class="info-grid">
      <div class="info-cell" style="grid-column: span 2">
        <div class="info-label">Additional Materials</div>
        <div class="info-value">{{ $plan->additional_materials }}</div>
      </div>
    </div>
    @endif

    {{-- ── SECTION 5: STRATEGIES ── --}}
    <div class="section-heading">
      <div class="section-bar"></div>
      <div class="section-num-badge">5</div>
      <div class="section-title">Teaching Strategies</div>
    </div>

    <div class="tag-wrap">
      {{-- Using Model Accessor for Strategies --}}
      @forelse($plan->strategies as $strat)
        <span class="tag">{{ $strat }}</span>
      @empty
        <span class="tag" style="opacity:0.5">No Strategies Selected</span>
      @endforelse
    </div>

    {{-- ── SECTION 6: ACTIVITIES ── --}}
    <div class="section-heading">
      <div class="section-bar"></div>
      <div class="section-num-badge">6</div>
      <div class="section-title">Lesson Activities</div>
    </div>

    <div class="rv-card">
      <table class="act-table">
        <thead>
          <tr>
            <th style="width:110px">Time</th>
            <th style="width:130px">Phase</th>
            <th>Activity Description</th>
            <th style="width:130px">Resource</th>
            <th style="width:80px;text-align:center">Assessed</th>
          </tr>
        </thead>
        <tbody>
  @foreach($plan->activities as $act)
  <tr>
   <td style="color:#888;font-size:12px;">
    {{-- Update this to match your database column 'time_slot' --}}
    {{ $act->time_slot ?? '—' }}
</td>
    <td><span class="phase-tag">{{ $act->phase ?? '—' }}</span></td>
    <td>{{ $act->description ?? '—' }}</td>
    <td style="color:#555;font-size:12px;">{{ $act->resource ?? '—' }}</td>
    <td style="text-align:center">
      @if($act->assessed || $act->is_assessed)
        <span class="assessed-yes"></span>
      @else
        <span class="assessed-no"></span>
      @endif
    </td>
  </tr>
  @endforeach
</tbody>
      </table>
    </div>

    {{-- ── SECTION 7: ASSESSMENT & DIFFERENTIATION ── --}}
    <div class="section-heading">
      <div class="section-bar"></div>
      <div class="section-num-badge">7</div>
      <div class="section-title">Assessment &amp; Differentiation</div>
    </div>

    <div class="two-col">
      <div>
        <p style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:#888;margin-bottom:10px;">Assessment Type</p>
        <div class="tag-wrap">
          {{-- Using Model Accessor for Assessments --}}
          @foreach($plan->assessments as $a)
            <span class="tag">{{ $a }}</span>
          @endforeach
        </div>
      </div>
      <div>
        <p style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:#888;margin-bottom:10px;">Differentiation</p>
        <div class="tag-wrap">
          {{-- Using Model Accessor for Differentiation --}}
          @foreach($plan->differentiation as $d)
            <span class="tag">{{ $d }}</span>
          @endforeach
        </div>
      </div>
    </div>

    @if($plan->diff_notes)
    <div style="margin-top:14px">
      <p style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:#888;margin-bottom:8px;">Notes on Differentiation</p>
      <div class="read-area">{{ $plan->diff_notes }}</div>
    </div>
    @endif

    {{-- ── SECTION 8: HOMEWORK & REFLECTION ── --}}
    <div class="section-heading">
      <div class="section-bar"></div>
      <div class="section-num-badge">8</div>
      <div class="section-title">Homework &amp; Reflection</div>
    </div>

    <div class="two-col" style="margin-bottom:16px">
      <div>
        <p style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:#888;margin-bottom:8px;">Homework Assigned</p>
        <div class="read-area {{ $plan->homework_task ? '' : 'muted' }}">
          {{ $plan->homework_task ?: 'None specified' }}
        </div>
      </div>
      <div>
        <p style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:#888;margin-bottom:8px;">Next Lesson Connection</p>
        <div class="read-area {{ $plan->next_lesson_link ? '' : 'muted' }}">
          {{ $plan->next_lesson_link ?: 'None specified' }}
        </div>
      </div>
    </div>

    <p style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:#888;margin-bottom:10px;">Objectives Achieved?</p>
    <div class="radio-row" style="margin-bottom:16px">
      {{-- Using objectives_status as defined in your model/controller --}}
      @foreach(['fully' => 'Fully', 'mostly' => 'Mostly', 'partially' => 'Partially', 'not' => 'Not Met'] as $val => $label)
        <span class="radio-pill {{ $plan->objectives_status === $val ? 'selected' : '' }}">{{ $label }}</span>
      @endforeach
    </div>

    <div class="two-col">
      <div>
        <p style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:#888;margin-bottom:8px;">What went well?</p>
        <div class="read-area {{ $plan->reflect_well ? '' : 'muted' }}">
          {{ $plan->reflect_well ?: 'Not filled in' }}
        </div>
      </div>
      <div>
        <p style="font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:#888;margin-bottom:8px;">Areas for Improvement</p>
        <div class="read-area {{ $plan->reflect_improve ? '' : 'muted' }}">
          {{ $plan->reflect_improve ?: 'Not filled in' }}
        </div>
      </div>
    </div>

    {{-- ── DIVIDER ── --}}
    <hr class="rv-divider">

 {{-- ── FEEDBACK FORM ── --}}
<div class="feedback-block avoid-break">
  <div class="section-heading feedback-heading" style="margin-top:0">
    <div class="section-bar"></div>
    <div class="section-title">Principal's Feedback</div>
  </div>

  <div class="feedback-card">
  <div class="feedback-card-header">
    <div>
      <h3>Submit your assessment</h3>
      <p>Approve this plan or request revisions with written feedback</p>
    </div>
    
    {{-- Verification Details --}}
    <div class="feedback-meta" style="text-align: right; font-size: 12px; color: #666;">
      @if($plan->verifier_name)
        <div><strong>Verified by:</strong> {{ $plan->verifier_name }}</div>
        <div><strong>Date:</strong> {{ \Carbon\Carbon::parse($plan->date_verified)->format('j M Y, g:i a') }}</div>
      @else
        <div style="font-style: italic; color: #999;">Status: Pending Review</div>
      @endif
    </div>
  </div>

  <div class="feedback-card-body">
    <form action="{{ route('principal.status', $plan->plan_id) }}" method="POST">
      @csrf
      <textarea
        name="feedback"
        class="feedback-textarea"
        placeholder="Enter your feedback..."
          {{ $plan->plan_status === 'approved' ? 'readonly' : '' }}>{{ old('feedback', $plan->verifier_feedback) }}</textarea>

        <div class="btn-row">
          @php
            $actionDisabled = in_array($plan->plan_status, ['approved', 'needs_revision']);
          @endphp

          <button type="submit"
                  name="status"
                  value="approved"
                  class="btn-approve"
                  {{ $actionDisabled ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : '' }}>
            ✓ @if($plan->plan_status === 'approved') Plan Approved @elseif($plan->plan_status === 'needs_revision') Approve Plan @else Approve Plan @endif
          </button>

          <button type="submit"
                  name="status"
                  value="needs_revision"
                  class="btn-revise"
                  {{ $actionDisabled ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : '' }}>
            @if($plan->plan_status === 'needs_revision') Revision Requested @else ↺ Request Revision @endif
          </button>

          @if(in_array($plan->plan_status, ['approved', 'needs_revision']))
            <button type="button" class="btn-print" onclick="window.print()">Print</button>
            <button type="button" class="btn-pdf" onclick="generatePDF()">Save PDF</button>
          @endif
        </div>
    </form>
  </div>
  </div>
</div>

  </div>
</div>

  <script>
    (function(){
      function ensureHtml2pdf(callback){
        if (window.html2pdf) return callback();
        var sources = [
          "https://cdn.jsdelivr.net/npm/html2pdf.js@0.9.3/dist/html2pdf.bundle.min.js",
          "https://unpkg.com/html2pdf.js@0.9.3/dist/html2pdf.bundle.min.js",
          "https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js",
          "{{ asset('js/html2pdf.bundle.min.js') }}"
        ];
        var idx = 0;
        function tryLoad(){
          if (window.html2pdf) return callback();
          if (idx >= sources.length){
            var msg = 'Failed to load PDF library from CDNs and local fallback. Use Print as an alternative.';
            console.error(msg);
            alert(msg);
            return;
          }
          var s = document.createElement('script');
          s.src = sources[idx];
          s.async = true;
          s.onload = function(){
            console.log('Loaded html2pdf from', sources[idx]);
            // allow bundle to initialize
            setTimeout(function(){
              if (window.html2pdf) return callback();
              idx++;
              tryLoad();
            }, 60);
          };
          s.onerror = function(e){
            console.warn('Failed to load html2pdf from', sources[idx], e);
            idx++;
            setTimeout(tryLoad, 120);
          };
          document.head.appendChild(s);
        }
        tryLoad();
      }

      window.generatePDF = function(){
        ensureHtml2pdf(function(){
          var el = document.querySelector('.rv-body');
          if (!el){ alert('Export area not found.'); return; }
          document.body.classList.add('pdf-exporting');
          var filename = "lesson-plan-{{ $plan->plan_id ?? 'plan' }}.pdf";
          var opt = {
            margin: 10,
            filename: filename,
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2, useCORS: true, logging: false },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
          };
          setTimeout(function(){
            try{
              html2pdf().set(opt).from(el).save().then(function(){
                document.body.classList.remove('pdf-exporting');
              }).catch(function(err){
                document.body.classList.remove('pdf-exporting');
                console.error('html2pdf error:', err);
                alert('PDF generation failed. See console for details.');
              });
            }catch(err){
              document.body.classList.remove('pdf-exporting');
              console.error(err);
              alert('PDF generation failed. See console for details.');
            }
          }, 150);
        });
      };
    })();
  </script>

  @endsection