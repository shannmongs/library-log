@if ($borrowing->status === 'returned')
    <span class="badge bg-success">Returned</span>
@elseif ($borrowing->status === 'overdue')
    <span class="badge bg-danger">Overdue</span>
@else
    <span class="badge bg-primary">Borrowed</span>
@endif
