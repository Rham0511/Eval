<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Evaluation Form</title>
  <link rel="icon" type="image/png" href="{{ asset('images/minsu-logo.png') }}">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
  <style>
    body{background:linear-gradient(180deg,#f8fafc,#fff);min-height:100vh;font-size:16px}
    .evaluate-wrap{max-width:1100px;margin:32px auto;padding:0 20px}
    .evaluate-card{background:#fff;border-radius:18px;box-shadow:0 25px 80px rgba(15,23,42,0.12);padding:32px;border:1px solid #e2e8f0}
    .evaluate-header{display:flex;justify-content:space-between;gap:24px;flex-wrap:wrap}
    .evaluate-title{font-size:28px;margin:0 0 6px;color:#0f172a}
    .evaluate-sub{font-size:16px;color:#475569;line-height:1.7}
    .small-note{background:#f8fafc;border-radius:14px;padding:16px;font-size:15px;color:#0f172a;border:1px solid #e2e8f0;min-width:220px}
    .criteria-section{margin-top:32px;padding-top:24px;border-top:3px solid var(--accent)}
    .criteria-item{background:#f9fafb;padding:22px;border-radius:14px;margin-bottom:20px;border:1px solid var(--border)}
    .criteria-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;gap:16px}
    .criteria-title{font-weight:800;color:var(--primary-1);font-size:20px;margin:0}
    .criteria-weight{background:var(--accent);color:#0b1a10;padding:6px 14px;border-radius:999px;font-size:13px;font-weight:800}
    .criteria-desc{color:#475569;font-size:16px;margin-bottom:16px;line-height:1.7}
    .likert-scale{display:flex;gap:12px;flex-wrap:wrap}
    .likert-option{flex:1;min-width:140px}
    .likert-option input[type="radio"]{display:none}
    .likert-label{display:block;padding:16px 12px;text-align:center;border:2px solid var(--border);border-radius:12px;cursor:pointer;transition:all .2s;font-size:15px;font-weight:700;color:#475569;background:#fff}
    .likert-option input[type="radio"]:checked + .likert-label{background:linear-gradient(90deg,var(--primary-1),var(--primary-2));color:#fff;border-color:var(--primary-1);transform:translateY(-2px);box-shadow:0 4px 12px rgba(11,107,58,0.3)}
    .likert-label:hover{border-color:var(--accent);background:#f8fafc}
    .likert-option input[type="radio"]:checked + .likert-label:hover{background:linear-gradient(90deg,var(--primary-1),var(--primary-2))}
    .feedback-section{margin-top:32px;padding:24px;background:rgba(11,107,58,0.05);border-radius:14px;border:2px solid var(--accent)}
    .section-title{font-size:20px;font-weight:800;color:var(--primary-1);margin:0 0 10px;display:flex;align-items:center;gap:10px}
    .section-desc{font-size:15px;color:#475569;margin-bottom:18px;line-height:1.7}
    .textarea-field{width:100%;padding:16px;border:2px solid var(--border);border-radius:12px;margin-bottom:14px;min-height:130px;font-family:inherit;font-size:15px;resize:vertical;background:#fff}
    .textarea-field:focus{outline:none;border-color:var(--accent)}
    .goals-section{margin-top:32px;padding:24px;background:#fff;border-radius:14px;border:2px solid var(--border)}
    .goal-item{display:flex;align-items:start;gap:14px;padding:14px;border-radius:12px;margin-bottom:12px;background:#f9fafb;border:1px solid var(--border)}
    .goal-checkbox{width:22px;height:22px;cursor:pointer;accent-color:var(--primary-1)}
    .goal-label{flex:1;color:#0f172a;font-size:15px;line-height:1.6;cursor:pointer;font-weight:600}
    .summary-card{background:rgba(200,162,0,0.12);padding:20px;border-radius:14px;margin-top:28px;border-left:5px solid var(--accent)}
    .summary-text{color:#0f172a;font-size:15px;line-height:1.7}
    .submit-row{margin-top:28px;text-align:right}
    .form-btn{padding:16px 36px;font-size:16px;font-weight:700;border-radius:999px}
    @media(max-width:900px){
      .evaluate-card{padding:24px}
      .evaluate-title{font-size:24px}
    }
    @media(max-width:640px){
      .evaluate-card{padding:20px}
      .evaluate-header{flex-direction:column}
      .likert-scale{flex-direction:column}
      .likert-option{min-width:100%}
      .section-title{font-size:18px}
      .criteria-title{font-size:18px}
    }
  </style>
</head>
<body>
  <div class="evaluate-wrap">
    <div class="evaluate-card">
      <div class="evaluate-header">
        <div>
          <h2 class="evaluate-title">Performance Evaluation: {{ $link->employee->name }}</h2>
          <div class="evaluate-sub">
            <strong>Evaluator:</strong> {{ $link->evaluator->name }}<br>
            <strong>Employee Position:</strong> {{ $link->employee->position ?? 'N/A' }}<br>
            <strong>Department:</strong> {{ $link->employee->department ?? 'N/A' }}
          </div>
        </div>
        <div class="small-note">
          <div>Assignment ID: <strong>{{ $link->id }}</strong></div>
          <div style="margin-top:6px">Status: <strong>{{ ucfirst($link->status) }}</strong></div>
        </div>
      </div>

      @if($errors->any())
        <div style="background:#fee2e2;padding:10px;border-radius:8px;margin-bottom:12px;color:#991b1b">
          <ul style="margin:0;padding-left:18px">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('evaluate.submit', $link->token) }}" onsubmit="return confirm('Submit evaluation?');">
        @csrf

        <!-- Criteria Evaluation Section -->
        <div class="criteria-section">
          <div class="section-title">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/><path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/></svg>
            Performance Criteria Assessment
          </div>
          <p class="section-desc">Rate the employee's performance on each criterion using the scale below. Each criterion contributes to the overall evaluation.</p>

          @php
            $criteria = \App\Models\Criteria::where('evaluation_type', 'likert')->orderBy('weight', 'desc')->get();
          @endphp

          @foreach($criteria as $c)
            <div class="criteria-item">
              <div class="criteria-header">
                <h4 class="criteria-title">{{ $c->name }}</h4>
                <span class="criteria-weight">{{ $c->weight }}%</span>
              </div>
              <p class="criteria-desc">{{ $c->description }}</p>
              <div class="likert-scale">
                @foreach($c->scale_options as $index => $option)
                  @php
                    // Support both simple string options and structured objects (label/value)
                    $label = is_array($option) ? ($option['label'] ?? $option['value'] ?? ('Option '.($index+1))) : $option;
                    $value = $label; // we use label as value so mapping works
                  @endphp
                  <div class="likert-option">
                    <input type="radio" 
                           name="criteria[{{ $c->id }}]" 
                           id="criteria_{{ $c->id }}_{{ $index }}" 
                           value="{{ $value }}"
                           required>
                    <label for="criteria_{{ $c->id }}_{{ $index }}" class="likert-label">{{ $label }}</label>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>

        <!-- Optional Encouragement Feedback -->
        <div class="feedback-section">
          <div class="section-title">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/><path d="M7.002 11a1 1 0 0 0 2 0v-3a1 1 0 0 0-2 0v3zm1-6a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/></svg>
            Encouragement & Development Feedback <span style="font-size:12px;color:#6b7280;font-weight:600">(Optional)</span>
          </div>
          <p class="section-desc">Share coaching notes, commendations, or improvement tips tailored to the employee's Mindoro State University job order duties.</p>
          <textarea name="overall_feedback" class="textarea-field" placeholder="Optional: Provide constructive feedback to encourage growth.">{{ old('overall_feedback') }}</textarea>
        </div>

        <!-- Goals Achievement -->
        <div class="goals-section">
          <div class="section-title">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/><path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/></svg>
            Goal Achievement Status
          </div>
          <p class="section-desc">Check the goals that the employee has successfully achieved during this evaluation period.</p>

          @php
            $goalsCriteria = \App\Models\Criteria::where('evaluation_type', 'checkbox')->first();
          @endphp

          @if($goalsCriteria && $goalsCriteria->scale_options)
            @foreach($goalsCriteria->scale_options as $index => $goal)
              <div class="goal-item">
                <input type="checkbox" 
                       name="goals[]" 
                       id="goal_{{ $index }}" 
                       value="{{ $goal }}"
                       class="goal-checkbox">
                <label for="goal_{{ $index }}" class="goal-label">{{ $goal }}</label>
              </div>
            @endforeach
          @endif
        </div>

        <!-- Overall Remarks removed: Only radio/checkboxes remain -->

        <div class="summary-card">
          <p class="summary-text">
            <strong>📝 Evaluation Summary:</strong> This evaluation gathers radio-button ratings across {{ $criteria->count() }} MSU job-order criteria, a checklist of key duties accomplished, and an optional encouragement note for the employee. Please review all sections carefully before submitting.
          </p>
        </div>

        <div class="submit-row">
          <button class="form-btn" type="submit">Submit Evaluation</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
