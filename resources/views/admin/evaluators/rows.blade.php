@forelse($evaluators as $e)
  <tr>
    <td><strong>{{ $e->name }}</strong></td>
    <td>{{ $e->email }}</td>
    <td>{{ $e->position ?? '—' }}</td>
    <td>{{ $e->department ?? '—' }}</td>
    <td>{{ $e->date_hired ? $e->date_hired->format('M d, Y') : '—' }}</td>
    <td>{{ optional($e->created_at)->format('M d, Y') }}</td>
    <td>
      <div style="display:flex;gap:8px">
        <a href="{{ route('admin.evaluators.edit', $e->id) }}" class="btn-edit">Edit</a>
        <form method="POST" action="{{ route('admin.evaluators.destroy', $e->id) }}" onsubmit="return confirm('Delete this evaluator?');" style="display:inline">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn-delete">Delete</button>
        </form>
      </div>
    </td>
  </tr>
@empty
  <tr>
    <td colspan="7" style="text-align:center;padding:40px;color:var(--muted)">No evaluators found.</td>
  </tr>
@endforelse