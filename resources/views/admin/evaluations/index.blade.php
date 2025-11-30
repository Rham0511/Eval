@extends('layouts.master')

@section('title','Evaluations')
@section('page-title','Evaluation Assignments')

@section('content')
  <style>
    .btn-assign{
      display:inline-block;
      padding:14px 24px;
      background:linear-gradient(135deg,var(--primary-1),var(--primary-2));
      color:#fff;
      border-radius:12px;
      font-weight:700;
      text-decoration:none;
      box-shadow:var(--shadow-md);
      transition:all 0.3s ease;
      letter-spacing:0.02em;
      font-size:14px;
    }
    .btn-assign:hover{
      transform:translateY(-3px);
      box-shadow:var(--shadow-lg);
    }
    .evaluations-table-wrapper{
      background:var(--surface);
      border-radius:16px;
      box-shadow:var(--shadow-md);
      border:1px solid rgba(11,107,58,0.08);
      overflow:hidden;
    }
    .evaluations-table{width:100%;border-collapse:collapse}
    .evaluations-table thead{background:linear-gradient(135deg,#f8fafc,#f3f7f9)}
    .evaluations-table th{
      padding:18px 24px;
      text-align:left;
      color:var(--muted);
      font-weight:700;
      font-size:12px;
      text-transform:uppercase;
      letter-spacing:0.08em;
      border-bottom:2px solid #e6e9ef;
    }
    .evaluations-table td{
      padding:20px 24px;
      border-top:1px solid #f1f5f9;
      font-size:14px;
    }
    .evaluations-table tbody tr{transition:all 0.2s ease}
    .evaluations-table tbody tr:hover{
      background:linear-gradient(135deg,#f8fafc,#fafbfc);
      transform:scale(1.005);
    }
    .evaluations-table strong{
      font-weight:700;
      color:var(--text);
      letter-spacing:0.01em;
    }
    .evaluations-table small{
      color:var(--muted);
      font-size:13px;
      font-weight:600;
      letter-spacing:0.02em;
    }
    .completed-badge{
      display:inline-flex;
      align-items:center;
      gap:6px;
      color:#10b981;
      font-weight:700;
      font-size:13px;
      letter-spacing:0.02em;
    }
  </style>
  <div>
    <div style="display:flex;justify-content:flex-end;margin-bottom:20px">
      <a href="{{ route('admin.evaluations.create') }}" class="btn-assign">
        <svg style="width:18px;height:18px;display:inline-block;vertical-align:middle;margin-right:6px" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
        </svg>
        Assign Evaluation
      </a>
    </div>

    <div class="evaluations-table-wrapper">
      <table class="evaluations-table">
        <thead>
          <tr>
            <th>Evaluator</th>
            <th>Employee</th>
            <th>Link</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($links as $l)
            <tr>
              <td>
                <strong>{{ $l->evaluator->name }}</strong><br>
                <small>{{ $l->evaluator->email }}</small>
              </td>
              <td>
                <strong>{{ $l->employee->name }}</strong><br>
                <small>{{ $l->employee->email }}</small>
              </td>
              <td>
                @if($l->status == 'pending')
                  <div class="link-row" style="align-items:center;gap:10px">
                    <a href="{{ url('/evaluate/'.$l->token) }}" target="_blank" class="link-box" title="Open evaluation link">{{ url('/evaluate/'.$l->token) }}</a>
                    <button type="button" class="copy-btn" data-link="{{ url('/evaluate/'.$l->token) }}">Copy</button>
                  </div>
                @else
                  <span class="completed-badge">
                    <svg style="width:16px;height:16px" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                    Completed
                  </span>
                  <div style="font-size:12px;color:var(--muted);margin-top:4px">{{ optional($l->completed_at)->format('M d, Y H:i') }}</div>
                @endif
              </td>
              <td>
                <form method="POST" action="{{ route('admin.evaluations.destroy', $l->id) }}" onsubmit="return confirm('Delete this evaluation assignment?');" style="display:inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-delete">Delete</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', function(){
      function copyText(text){
        if(navigator.clipboard && navigator.clipboard.writeText){
          return navigator.clipboard.writeText(text);
        }
        var ta = document.createElement('textarea');
        ta.value = text; document.body.appendChild(ta);
        ta.select(); try{ document.execCommand('copy'); }catch(e){}
        document.body.removeChild(ta);
        return Promise.resolve();
      }

      document.querySelectorAll('.copy-btn').forEach(function(btn){
        btn.addEventListener('click', function(e){
          var link = this.getAttribute('data-link');
          copyText(link).then(function(){
            var old = btn.innerText;
            btn.innerText = 'Copied';
            setTimeout(function(){ btn.innerText = old; }, 1500);
          });
        });
      });
    });
  </script>
@endsection
