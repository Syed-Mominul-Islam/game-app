<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light">
           <tr>
                <th width="15%">Lead</th>
                <th width="10%">Assigned To</th>
                <th width="8%">Activity Type</th>
                <th width="6%">Stage</th>
                <th width="6%">Status</th>
                <th width="8%">Activity Date</th>
                <th width="15%">Instruction</th>
                <th width="18%">Note</th>
                <th width="8%">Created At</th>
          
               <th width="5%">Actions</th>
           
            </tr>
        </thead>
        <tbody>
            @forelse($activities as $activity)
                <tr>
                  

                  
                  <td>
                        <div class="d-flex gap-2">
                            @if($activity->lead)
                               {{$activity->lead->name}} ({{$activity->lead->phone_number}})
                            @endif
                       
                        </div>
                    </td>
                 
                    <td>
                        {{ $activity->assignBy?->employee_no ? '(' . $activity->assignBy->employee_no . ')' : '' }}
                        {{ $activity->assignBy->name ?? '-' }}
                    </td>

           
                    <td>
                        <span class="badge bg-secondary bg-opacity-10 text-dark">
                            {{ ucfirst($activity->activity_type) }}
                        </span>
                    </td>

                
                    <td>
                        @if($activity->status_id)
                            <span class="badge" style="background-color: {{ $activity->leadStatus->color ?? '#6c757d' }}20; color: {{ $activity->leadStatus->color ?? '#6c757d' }};">
                                <i class="fas fa-tag me-1"></i> {{ $activity->leadStatus->name }}
                            </span>
                        @else
                            <span class="badge bg-secondary bg-opacity-10 text-secondary">N/A</span>
                        @endif
                    </td>

                    <td class="text-capitalize">{{$activity->status ?? ''}}</td>

            
                    <td>
                        @if($activity->date)
                            <span class="badge bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($activity->date)->format('M d, Y') }}
                            </span>
                        @else
                            <span class="badge bg-secondary bg-opacity-10 text-secondary">Not set</span>
                        @endif
                    </td>

                   
                    <td>
                        {{ $activity->instruction ?? '' }}
                       
                    </td>

                    <td>
                        {{ $activity->note ?? '' }}
                       
                    </td>

                   
                    <td>{{ $activity->created_at->format('M d, Y') }}</td>

                    <td>  <a href="{{ route('leads.show', $activity->lead->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                    </td>

                
                 
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">No activity records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>


<!-- Pagination -->
<div class="d-flex justify-content-end mt-3">
    {{ $activities->links('pagination::bootstrap-5') }}
</div>
