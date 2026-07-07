@extends('layouts.admin')

@section('content')

<link rel="stylesheet" href="{{ asset('css/principal/index.css') }}">

<div class="dash-wrap">

  {{-- HEADER --}}
  <div class="dash-header">
    <div class="dash-header-left">
      <h1>Principal Dashboard</h1>
      <p>Lesson Plan Review &amp; Management</p>
    </div>
    <div class="dash-badge">Academic Year 2026</div>
  </div>

  {{-- STAT CARDS --}}
  <div class="stats-row">
    <div class="stat-card total">
      <div class="stat-label">Total Plans</div>
      <div class="stat-value">{{ $plans->total() }}</div>
      <div class="stat-sub">This term</div>
    </div>
    <div class="stat-card pending">
      <div class="stat-label">Pending Review</div>
      {{-- Updated to count both 'pending' and 'submitted' --}}
      <div class="stat-value">
        {{ \App\Models\LessonPlan::whereIn('plan_status', ['pending', 'submitted'])->count() }}
      </div>
      <div class="stat-sub">Awaiting action</div>
    </div>
    <div class="stat-card approved">
      <div class="stat-label">Approved</div>
      <div class="stat-value">{{ \App\Models\LessonPlan::where('plan_status', 'approved')->count() }}</div>
      <div class="stat-sub">Completed review</div>
    </div>
    <div class="stat-card today">
      <div class="stat-label">Submitted Today</div>
      <div class="stat-value">{{ \App\Models\LessonPlan::whereDate('created_at', today())->count() }}</div>
      <div class="stat-sub">New submissions</div>
    </div>
  </div>

  {{-- TABLE --}}
  <div class="table-section">
    <div class="table-toolbar">
      <div class="table-title">Submitted Lesson Plans</div>
      <div class="filter-group">
        <a href="{{ route('principal.dashboard') }}" class="filter-btn {{ !request('status') ? 'active' : '' }}">All</a>
        <a href="{{ route('principal.dashboard', ['status' => 'pending']) }}" class="filter-btn {{ request('status') == 'pending' ? 'active' : '' }}">Pending</a>
        <a href="{{ route('principal.dashboard', ['status' => 'approved']) }}" class="filter-btn {{ request('status') == 'approved' ? 'active' : '' }}">Approved</a>
      </div>
    </div>

    <table class="plan-table">
      <thead>
        <tr>
          <th>Teacher</th>
          <th>Subject</th>
          <th>Date</th>
          <th style="text-align: center;">Status</th>
          <th style="text-align: right;">Action</th>
        </tr>
      </thead>
      <tbody>
        @php
          $avatarColors = ['av-blue', 'av-teal', 'av-amber', 'av-purple', 'av-coral'];
        @endphp

        @forelse($plans as $index => $plan)
        @php
          $initials = collect(explode(' ', $plan->teacher_name_text))
                        ->map(fn($w) => strtoupper($w[0] ?? ''))
                        ->take(2)
                        ->join('');
          $avatarClass = $avatarColors[$index % count($avatarColors)];
        @endphp
        <tr>
          <td>
            <div class="teacher-cell">
              <div class="avatar {{ $avatarClass }}">{{ $initials }}</div>
              <div>
                <div class="teacher-name">{{ $plan->teacher_name_text }}</div>
                <div class="teacher-sub">{{ $plan->year_grade }} &middot; {{ $plan->class_group }}</div>
              </div>
            </div>
          </td>
          <td><span class="subject-pill">{{ $plan->subject }}</span></td>
          <td><span class="date-text">{{ \Carbon\Carbon::parse($plan->lesson_date)->format('j M Y') }}</span></td>
          <td style="text-align: center;">
            {{-- Using your new Model Accessor: display_status --}}
            <span class="status-badge status-{{ $plan->display_status }}">
              {{ strtoupper($plan->display_status) }}
            </span>
          </td>
          <td class="action-cell" style="text-align: right;">
            <a href="{{ route('principal.review', $plan->plan_id) }}" class="view-btn">View Details →</a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" style="text-align:center; padding: 40px; color: #888; font-size: 14px;">
            No lesson plans found.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>

    {{-- FOOTER WITH PAGINATION --}}
    <div class="table-footer">
      <div class="footer-count">
        Showing <span>{{ $plans->firstItem() ?? 0 }}</span> to <span>{{ $plans->lastItem() ?? 0 }}</span> of <span>{{ $plans->total() }}</span> plans
      </div>
      <div class="page-btns">
        @if(!$plans->onFirstPage())
            <a href="{{ $plans->previousPageUrl() }}" class="page-btn">‹</a>
        @endif
        
        @for($p = 1; $p <= $plans->lastPage(); $p++)
          <a href="{{ $plans->url($p) }}" class="page-btn {{ $plans->currentPage() == $p ? 'active' : '' }}">{{ $p }}</a>
        @endfor

        @if($plans->hasMorePages())
          <a href="{{ $plans->nextPageUrl() }}" class="page-btn">›</a>
        @endif
      </div>
    </div>

  </div>
</div>

@endsection