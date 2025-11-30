@forelse($employees as $emp)
  <tr>
    <td><strong>{{ $emp->name }}</strong></td>
    <td>{{ $emp->email }}</td>
    <td>{{ $emp->position ?? '—' }}</td>
    <td>{{ $emp->department ?? '—' }}</td>
    <td>{{ $emp->date_hired ? $emp->date_hired->format('M d, Y') : '—' }}</td>
    <td>
      <div style="display:flex;gap:8px;align-items:center">
        <a href="{{ route('admin.employees.edit', $emp->id) }}" class="btn-edit">Edit</a>
        <form method="POST" action="{{ route('admin.employees.destroy', $emp->id) }}" onsubmit="return confirm('Delete this employee?');" style="display:inline">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn-delete">Delete</button>
        </form>
      </div>
    </td>
  </tr>
@empty
  <tr>
    <td colspan="6" style="text-align:center;padding:40px;color:var(--muted)">No employees found.</td>
  </tr>
@endforelse