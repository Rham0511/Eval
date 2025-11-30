@extends('layouts.master')

@section('title', 'Pending Accounts')
@section('page-title', 'Pending Employee Accounts')

@section('content')
<style>
  .pending-table{width:100%;border-collapse:collapse}
  .pending-table thead{background:#f8fafc}
  .pending-table th{padding:14px 12px;text-align:left;font-weight:700;color:var(--primary-1);font-size:13px;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid var(--accent)}
  .pending-table td{padding:12px;border-bottom:1px solid #f3f4f6;font-size:14px}
  .pending-table tbody tr:hover{background:#f8fafc}
  .action-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px}
  .filter-bar{background:var(--surface);padding:16px;border-radius:12px;margin-bottom:18px;border:1px solid var(--border);box-shadow:0 4px 12px rgba(11,107,58,0.06)}
  .filter-label{font-weight:600;color:var(--primary-1);font-size:13px;margin-bottom:6px;display:block}
  .filter-input{padding:10px 12px;border:1px solid var(--border);border-radius:8px;font-size:14px;width:100%}
  .btn-view{background:#fff;color:var(--primary-1);border:1px solid var(--accent);padding:8px 12px;border-radius:8px;font-weight:600;text-decoration:none}
  .btn-approve{background:linear-gradient(90deg,var(--primary-1),var(--primary-2));color:#fff;padding:8px 14px;border:0;border-radius:8px;font-weight:600;cursor:pointer}
  .btn-reject{background:#fff;color:#b91c1c;border:1px solid #dc2626;padding:8px 14px;border-radius:8px;font-weight:600;cursor:pointer}
  .status-pending{display:inline-block;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:700;background:rgba(200,162,0,0.15);color:#92400e}
</style>

<div class="filter-bar">
  <form method="GET" action="{{ route('admin.pending') }}">
    <div style="display:flex;align-items:end;gap:12px">
      <div>
        <label class="filter-label">Search Pending</label>
        <div style="display:flex;gap:8px">
          <input type="text" name="search" class="filter-input" placeholder="Name or Email" value="{{ request('search') }}" style="width:380px">
          <a href="{{ route('admin.pending') }}" class="filter-input" style="display:inline-flex;align-items:center;justify-content:center;width:auto;padding:10px 16px;background:#fff;color:var(--muted);text-decoration:none;border:1px solid var(--border);border-radius:8px;font-weight:600">Clear</a>
        </div>
      </div>
    </div>
  </form>
</div>

<div class="action-bar">
  <div style="color:var(--muted);font-size:14px"><strong>{{ $employees->count() }}</strong> pending account(s)</div>
</div>

@if(session('success'))
  <div style="background:#ecfccb;padding:12px;border-radius:8px;margin-bottom:12px;color:#064e3b;border:1px solid var(--accent)">{{ session('success') }}</div>
@endif

<div style="background:#fff;padding:12px;border-radius:12px;box-shadow:0 10px 30px rgba(11,107,58,0.08);border:1px solid var(--border);overflow-x:auto">
  <table class="pending-table">
    <thead>
      <tr>
        <th>Employee</th>
        <th>Email</th>
        <th>Position</th>
        <th>Department</th>
        <th>Date Hired</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($employees as $emp)
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px">
              <div style="width:42px;height:42px;border-radius:50%;overflow:hidden;border:2px solid var(--accent);background:#f3f4f6;display:flex;align-items:center;justify-content:center;color:var(--primary-1);font-weight:800">
                @if($emp->profile_photo_url)
                  <img src="{{ $emp->profile_photo_url }}" alt="{{ $emp->name }}" style="width:100%;height:100%;object-fit:cover">
                @else
                  {{ strtoupper(substr($emp->name,0,1)) }}
                @endif
              </div>
              <div>
                <strong>{{ $emp->name }}</strong>
                <div style="color:var(--muted);font-size:12px">{{ $emp->department ?? '—' }}</div>
              </div>
            </div>
          </td>
          <td>{{ $emp->email }}</td>
          <td>{{ $emp->position ?? '—' }}</td>
          <td>{{ $emp->department ?? '—' }}</td>
          <td>{{ $emp->date_hired ? $emp->date_hired->format('M d, Y') : '—' }}</td>
          <td><span class="status-pending">Pending</span></td>
          <td>
            <div style="display:flex;gap:8px;align-items:center">
              <form method="POST" action="{{ route('admin.employees.approve', $emp->id) }}" onsubmit="return confirm('Approve this account?');" style="display:inline">
                @csrf
                <button type="submit" class="btn-approve">Approve</button>
              </form>
              <form method="POST" action="{{ route('admin.pending.reject', $emp->id) }}" onsubmit="return confirm('Reject (delete) this pending account?');" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-reject">Reject</button>
              </form>
                    <button type="button"
                      class="btn-view js-view-pending"
                      data-id="{{ $emp->id }}"
                      data-name="{{ $emp->name }}"
                      data-email="{{ $emp->email }}"
                      data-position="{{ $emp->position ?? '—' }}"
                      data-department="{{ $emp->department ?? '—' }}"
                      data-date="{{ $emp->date_hired ? $emp->date_hired->format('M d, Y') : '—' }}"
                      data-photo="{{ $emp->profile_photo_url ?? '' }}">
                View
              </button>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" style="text-align:center;padding:40px;color:var(--muted)">No pending employee accounts.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection

@section('scripts')
<script>
  (function(){
    const modal = document.createElement('div');
    modal.innerHTML = `
      <div id="pendingProfileModal" style="position:fixed;inset:0;display:none;align-items:center;justify-content:center;background:rgba(0,0,0,0.35);z-index:1000">
        <div style="background:#fff;border:1px solid var(--border);border-radius:12px;box-shadow:0 10px 30px rgba(11,107,58,0.1);padding:20px;max-width:720px;width:calc(100% - 40px)">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
            <div style="font-size:18px;font-weight:800;color:var(--primary-1)">Pending Account Profile</div>
            <button type="button" id="modalCloseBtn" style="background:#fff;border:1px solid var(--border);border-radius:8px;padding:6px 10px;cursor:pointer;color:var(--muted)">Close</button>
          </div>
          <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px">
            <div id="modalAvatar" style="width:56px;height:56px;border-radius:50%;background:#f3f4f6;border:2px solid #c8a200;display:flex;align-items:center;justify-content:center;font-weight:800;color:#0b6b3a"></div>
            <div>
              <div id="modalName" style="font-size:18px;font-weight:700;color:var(--primary-1)"></div>
              <div id="modalEmail" style="color:var(--muted)"></div>
            </div>
          </div>
          <div style="display:flex;flex-direction:column;gap:6px;margin-bottom:14px">
            <div style="display:flex"><label style="width:160px;color:var(--muted);font-weight:600">Position</label><div id="modalPosition" style="flex:1"></div></div>
            <div style="display:flex"><label style="width:160px;color:var(--muted);font-weight:600">Department</label><div id="modalDepartment" style="flex:1"></div></div>
            <div style="display:flex"><label style="width:160px;color:var(--muted);font-weight:600">Date Hired</label><div id="modalDate" style="flex:1"></div></div>
            <div style="display:flex"><label style="width:160px;color:var(--muted);font-weight:600">Status</label><div style="flex:1"><span class="status-pending">Pending</span></div></div>
          </div>
          <div style="display:flex;gap:10px">
            <form id="modalApproveForm" method="POST" style="display:inline">
              <input type="hidden" name="_token" value="{{ csrf_token() }}" />
              <button type="submit" class="btn-approve">Approve</button>
            </form>
            <form id="modalRejectForm" method="POST" style="display:inline">
              <input type="hidden" name="_token" value="{{ csrf_token() }}" />
              <input type="hidden" name="_method" value="DELETE" />
              <button type="submit" class="btn-reject">Reject</button>
            </form>
          </div>
        </div>
      </div>
    `;
    document.body.appendChild(modal);

    const backdrop = document.getElementById('pendingProfileModal');
    const closeBtn = document.getElementById('modalCloseBtn');
    function openModal(data){
      const avatarEl = document.getElementById('modalAvatar');
      avatarEl.innerHTML = '';
      if(data.photo){
        const img = document.createElement('img');
        img.src = data.photo;
        img.alt = data.name || '';
        img.style.width = '100%';
        img.style.height = '100%';
        img.style.objectFit = 'cover';
        avatarEl.appendChild(img);
      } else {
        avatarEl.textContent = (data.name || ' ').slice(0,1).toUpperCase();
      }
      document.getElementById('modalName').textContent = data.name || '';
      document.getElementById('modalEmail').textContent = data.email || '';
      document.getElementById('modalPosition').textContent = data.position || '—';
      document.getElementById('modalDepartment').textContent = data.department || '—';
      document.getElementById('modalDate').textContent = data.date || '—';
      document.getElementById('modalApproveForm').action = `{{ url('/admin/employees') }}/${data.id}/approve`;
      document.getElementById('modalRejectForm').action = `{{ url('/admin/pending-accounts') }}/${data.id}/reject`;
      backdrop.style.display = 'flex';
    }
    function closeModal(){ backdrop.style.display = 'none'; }
    closeBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', function(e){ if(e.target === backdrop) closeModal(); });

    document.querySelectorAll('.js-view-pending').forEach(btn => {
      btn.addEventListener('click', function(){
        openModal({
          id: this.dataset.id,
          name: this.dataset.name,
          email: this.dataset.email,
          position: this.dataset.position,
          department: this.dataset.department,
          date: this.dataset.date,
          photo: this.dataset.photo
        });
      });
    });
  })();
</script>
@endsection